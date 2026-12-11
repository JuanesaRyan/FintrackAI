<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'icon', 'color', 'is_default'];

    protected $casts = ['is_default' => 'boolean'];

    /**
     * Kategori bawaan yang dipakai bersama oleh semua pengguna.
     */
    public static function defaults(): array
    {
        return [
            ['name' => 'Makanan & Minuman', 'type' => 'expense'],
            ['name' => 'Transportasi', 'type' => 'expense'],
            ['name' => 'Gaji', 'type' => 'income'],
            ['name' => 'Freelance', 'type' => 'income'],
            ['name' => 'Pendidikan', 'type' => 'expense'],
            ['name' => 'Hiburan', 'type' => 'expense'],
            ['name' => 'Belanja', 'type' => 'expense'],
            ['name' => 'Tagihan', 'type' => 'expense'],
        ];
    }

    /**
     * Pastikan kategori bawaan ada tepat satu untuk setiap nama dan tipe.
     */
    public static function ensureDefaults(): void
    {
        foreach (static::defaults() as $category) {
            static::firstOrCreate(
                ['user_id' => null, 'name' => $category['name'], 'type' => $category['type']],
                ['is_default' => true]
            );
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
