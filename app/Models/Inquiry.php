<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const STATUS_BARU = 'baru';

    public const STATUS_DIHUBUNGI = 'dihubungi';

    public const STATUS_SELESAI = 'selesai';

    public static function statuses(): array
    {
        return [self::STATUS_BARU, self::STATUS_DIHUBUNGI, self::STATUS_SELESAI];
    }

    protected $fillable = [
        'name',
        'email',
        'phone',
        'package_id',
        'message',
        'status',
        'reply_message',
        'replied_at',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
