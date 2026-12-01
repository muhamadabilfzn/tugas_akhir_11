<?php

namespace Modules\Pendaftaran\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Pendaftaran\Http\Requests\Api\PilihanProdiRequest;
use Modules\Pendaftaran\Models\PilihanProdi;

class PilihanProdiController
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            PilihanProdi::query()->whereBelongsTo($request->user())->latest('id')->paginate(20)
        );
    }

    public function store(PilihanProdiRequest $request): JsonResponse
    {
        $pilihan = new PilihanProdi($request->validated());
        $pilihan->user()->associate($request->user());
        $pilihan->save();

        return response()->json($pilihan, 201);
    }

    public function show(Request $request, PilihanProdi $pilihan): JsonResponse
    {
        $this->authorizeOwner($request, $pilihan);

        return response()->json($pilihan);
    }

    public function update(PilihanProdiRequest $request, PilihanProdi $pilihan): JsonResponse
    {
        $this->authorizeOwner($request, $pilihan);
        $pilihan->update($request->validated());

        return response()->json($pilihan);
    }

    public function destroy(Request $request, PilihanProdi $pilihan): JsonResponse
    {
        $this->authorizeOwner($request, $pilihan);

        DB::transaction(function () use ($pilihan): void {
            $current = PilihanProdi::query()->lockForUpdate()->findOrFail($pilihan->id);
            abort_if($current->pengajuan()->exists(), 409, 'Pilihan prodi masih dipakai dalam pengajuan.');
            $current->delete();
        });

        return response()->json(['message' => 'Pilihan prodi dihapus.']);
    }

    private function authorizeOwner(Request $request, PilihanProdi $pilihan): void
    {
        abort_unless($pilihan->user_id === $request->user()?->id, 403, 'Pilihan prodi ini milik akun lain.');
    }
}
