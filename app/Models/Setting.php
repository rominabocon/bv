<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Setting extends Model
{
    use HasFactory;
    protected $table = 'settings';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id',
        'key',
        'value',
        'updated_at',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $setting): void {
            if (!$setting->getKey()) {
                $setting->{$setting->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
