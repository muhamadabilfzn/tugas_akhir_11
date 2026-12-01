<?php

namespace Modules\Pendaftaran\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanPendaftaran extends Model
{
    protected $table = 'pengajuan_pendaftaran';

    protected $fillable = ['nama', 'asal_sekolah', 'email', 'no_hp'];

    protected $hidden = ['berkas'];

    protected $appends = ['berkas_url'];

    /** @return BelongsTo<PilihanProdi, $this> */
    public function pilihanProdi(): BelongsTo
    {
        return $this->belongsTo(PilihanProdi::class);
    }

    /** @return Attribute<?string, never> */
    protected function berkasUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->berkas
            ? route('api.pendaftaran.pengajuan.berkas', $this)
            : null);
    }
}
