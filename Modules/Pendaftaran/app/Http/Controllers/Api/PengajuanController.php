<?php

namespace Modules\Pendaftaran\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Pendaftaran\Http\Requests\Api\PengajuanRequest;
use Modules\Pendaftaran\Models\PengajuanPendaftaran;
use Modules\Pendaftaran\Models\PilihanProdi;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PengajuanController
{
    public function index(Request $request): JsonResponse
    {
        $pengajuan = PengajuanPendaftaran::query()
            ->whereHas('pilihanProdi', fn ($query) => $query->whereBelongsTo($request->user()))
            ->latest('id')
            ->paginate(20);

        return response()->json($pengajuan);
    }

    public function store(PengajuanRequest $request): JsonResponse
    {
        return response()->json($this->save($request), 201);
    }

    public function show(Request $request, PengajuanPendaftaran $pengajuan): JsonResponse
    {
        $this->authorizeOwner($request, $pengajuan);

        return response()->json($pengajuan);
    }

    public function update(PengajuanRequest $request, PengajuanPendaftaran $pengajuan): JsonResponse
    {
        return response()->json($this->save($request, $pengajuan));
    }

    public function destroy(Request $request, PengajuanPendaftaran $pengajuan): JsonResponse
    {
        $this->authorizeOwner($request, $pengajuan);

        $path = DB::transaction(function () use ($pengajuan): ?string {
            $current = PengajuanPendaftaran::query()->lockForUpdate()->findOrFail($pengajuan->id);
            $current->delete();

            return $current->berkas;
        });

        if ($path !== null) {
            Storage::disk('local')->delete($path);
        }

        return response()->json(['message' => 'Pengajuan dihapus.']);
    }

    public function berkas(Request $request, PengajuanPendaftaran $pengajuan): StreamedResponse
    {
        $this->authorizeOwner($request, $pengajuan);
        $disk = Storage::disk('local');

        abort_unless($pengajuan->berkas && $disk->exists($pengajuan->berkas), 404, 'Berkas tidak ditemukan.');

        return $disk->download($pengajuan->berkas, $pengajuan->nama_berkas, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function save(PengajuanRequest $request, ?PengajuanPendaftaran $pengajuan = null): PengajuanPendaftaran
    {
        $file = $request->file('berkas');
        $path = null;
        $disk = Storage::disk('local');

        if ($file) {
            $path = $file->store('berkas_pengajuan_api', 'local');
            abort_if($path === false, 500, 'Berkas gagal disimpan.');
        }

        try {
            [$saved, $previousPath] = DB::transaction(function () use ($request, $pengajuan, $file, $path): array {
                $current = $pengajuan
                    ? PengajuanPendaftaran::query()->lockForUpdate()->findOrFail($pengajuan->id)
                    : new PengajuanPendaftaran;
                $previousPath = $path ? $current->berkas : null;
                $data = $request->safe()->except(['pilihan_prodi_id', 'berkas']);
                $current->fill($data);

                if ($request->has('pilihan_prodi_id')) {
                    $pilihan = PilihanProdi::query()
                        ->whereBelongsTo($request->user())
                        ->lockForUpdate()
                        ->findOrFail($request->integer('pilihan_prodi_id'));
                    $current->pilihanProdi()->associate($pilihan);
                }

                if ($path) {
                    $current->berkas = $path;
                    $current->nama_berkas = $file->getClientOriginalName();
                }

                $current->save();

                return [$current, $previousPath];
            });
        } catch (Throwable $exception) {
            if ($path) {
                $disk->delete($path);
            }

            throw $exception;
        }

        if ($previousPath) {
            $disk->delete($previousPath);
        }

        return $saved;
    }

    private function authorizeOwner(Request $request, PengajuanPendaftaran $pengajuan): void
    {
        abort_unless($pengajuan->pilihanProdi?->user_id === $request->user()?->id, 403, 'Pengajuan ini milik akun lain.');
    }
}
