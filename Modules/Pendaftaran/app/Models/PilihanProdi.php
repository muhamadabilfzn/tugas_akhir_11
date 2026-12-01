<?php

namespace Modules\Pendaftaran\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PilihanProdi extends Model
{
    protected $table = 'pilihan_prodi';

    protected $fillable = ['nama_prodi', 'jenjang'];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<PengajuanPendaftaran, $this> */
    public function pengajuan(): HasMany
    {
        return $this->hasMany(PengajuanPendaftaran::class);
    }
}
