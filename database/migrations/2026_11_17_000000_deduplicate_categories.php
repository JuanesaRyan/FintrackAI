<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Kategori bawaan sempat dibuat ulang setiap kali pengguna mendaftar sehingga
     * muncul sebagai duplikat. Migrasi ini menggabungkan duplikat yang sudah ada
     * (termasuk memindahkan transaksi & anggaran ke kategori yang dipertahankan),
     * lalu menambahkan batasan unik untuk kategori milik pengguna.
     */
    public function up(): void
    {
        $duplicates = DB::table('categories')
            ->select('name', 'type', 'user_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('name', 'type', 'user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $duplicate) {
            $duplicateIds = DB::table('categories')
                ->where('name', $duplicate->name)
                ->where('type', $duplicate->type)
                ->when(
                    is_null($duplicate->user_id),
                    fn ($query) => $query->whereNull('user_id'),
                    fn ($query) => $query->where('user_id', $duplicate->user_id)
                )
                ->where('id', '!=', $duplicate->keep_id)
                ->pluck('id');

            if ($duplicateIds->isEmpty()) {
                continue;
            }

            DB::table('transactions')->whereIn('category_id', $duplicateIds)->update(['category_id' => $duplicate->keep_id]);
            DB::table('budgets')->whereIn('category_id', $duplicateIds)->update(['category_id' => $duplicate->keep_id]);
            DB::table('categories')->whereIn('id', $duplicateIds)->delete();
        }

        $defaults = [
            ['Makanan & Minuman', 'expense'],
            ['Transportasi', 'expense'],
            ['Gaji', 'income'],
            ['Freelance', 'income'],
            ['Pendidikan', 'expense'],
            ['Hiburan', 'expense'],
            ['Belanja', 'expense'],
            ['Tagihan', 'expense'],
        ];

        foreach ($defaults as [$name, $type]) {
            $exists = DB::table('categories')
                ->whereNull('user_id')
                ->where('name', $name)
                ->where('type', $type)
                ->exists();

            if ($exists) {
                DB::table('categories')
                    ->whereNull('user_id')
                    ->where('name', $name)
                    ->where('type', $type)
                    ->update(['is_default' => true]);
                continue;
            }

            DB::table('categories')->insert([
                'user_id' => null,
                'name' => $name,
                'type' => $type,
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->unique(['user_id', 'name', 'type'], 'categories_user_name_type_unique');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique('categories_user_name_type_unique');
        });
    }
};
