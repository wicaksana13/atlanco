<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtlanProductPricesSeeder extends Seeder
{
    /**
     * Mengisi harga jual katalog Atlan.co pada produk yang SUDAH ADA.
     * Seeder ini tidak membuat/menghapus produk dan tidak menyentuh tabel pesanan.
     */
    public function run(): void
    {
        $catalog = [
            'sablon' => [
                'DTF SEMI KATUN' => 55000,
                'DTF COMBAD 30S' => 65000,
                'DTF COMBAD 24S' => 75000,
                'PLASTISOL 30S' => 80000,
                'PLASTISOL 24S' => 90000,
                'EKONOMIS TC' => 45000,
                'EKONOMIS PE' => 50000,
                'TOTEBAG' => 25000,
                'POLO KATUN' => 85000,
            ],
            'bordir' => [
                'PDH UNIONE' => 125000,
                'PDH AMERICAN' => 145000,
                'PDH NAGATA' => 155000,
                'PDH RIBSTOP' => 165000,
                'JACKET AMERICAN' => 160000,
                'JACKET NAGATA' => 180000,
                'VEST UNIONE' => 110000,
                'VEST AMERICAN' => 130000,
                'VEST NAGATA' => 140000,
                'VEST RIBSTOP' => 120000,
                'SLEMPANG' => 70000,
                'BAD' => 10000,
                'KEMEJA UNISEX' => 135000,
                'POLO LACOST' => 85000,
                'JAS UNIONE' => 135000,
                'JAS AMERICAN' => 145000,
                'JAS NAGATA' => 155000,
            ],
            'printing' => [
                'JERSEY EKONOMIS' => 120000,
                'JERSEY PREMIUM' => 140000,
                'LANYARD REGULER' => 10000,
                'LANYARD STOPER' => 12000,
                'FLAG SATIN' => 90000,
                'FLAG DRILL' => 135000,
            ],
        ];

        $updatedRows = 0;
        $missing = [];

        DB::transaction(function () use ($catalog, &$updatedRows, &$missing) {
            foreach ($catalog as $division => $products) {
                foreach ($products as $name => $price) {
                    $query = DB::table('products')
                        ->whereRaw('LOWER(TRIM(division)) = ?', [$division])
                        ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($name))]);

                    $count = $query->count();

                    if ($count === 0) {
                        $missing[] = strtoupper($division) . ' — ' . $name;
                        continue;
                    }

                    // Update semua baris duplikat dengan nama+divisi sama,
                    // agar pilihan produk yang kembar tetap menampilkan harga konsisten.
                    $updatedRows += $query->update(['selling_price' => $price]);
                }
            }
        });

        $this->command?->info("Harga katalog Atlan.co berhasil diperbarui pada {$updatedRows} baris produk.");
        if ($missing !== []) {
            $this->command?->warn('Produk berikut tidak ditemukan dan tidak dibuat otomatis:');
            foreach ($missing as $item) {
                $this->command?->line(' - ' . $item);
            }
        }
        $this->command?->info('Tabel pesanan tidak diubah. Produk yang tidak ada tidak dibuat otomatis.');
    }
}
