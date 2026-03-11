<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'slug',
        'nama_jabatan',
        'tipe_user',
        'keterangan',
        'hak_akses',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected function casts(): array
    {
        return [
            'hak_akses' => 'array',
        ];
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_jabatan');
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->slug = \Illuminate\Support\Str::slug($model->nama_jabatan) . '-' . uniqid();
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });

        static::deleting(function ($model) {
            if (auth()->check()) {
                $model->deleted_by = auth()->id();
                $model->saveQuietly();
            }
        });
    }
}
