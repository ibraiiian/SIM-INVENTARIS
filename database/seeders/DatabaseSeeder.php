<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin and Staff Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff Inventory',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 2. Create 5 Categories
        $categories = [
            'Elektronik',
            'Furnitur',
            'Alat Tulis Kantor',
            'Bahan Medis',
            'Peralatan Kebersihan'
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat, 
                'description' => 'Gudang penyimpanan ' . $cat
            ]);
        }

        // 3. Create 10 Items
        $itemsData = [
            ['nama' => 'Laptop Asus ROG', 'kat' => 'Elektronik', 'sku' => 'ELK-001', 'unit' => 'Unit', 'price' => 15000000],
            ['nama' => 'Proyektor BenQ', 'kat' => 'Elektronik', 'sku' => 'ELK-002', 'unit' => 'Unit', 'price' => 5000000],
            ['nama' => 'Meja Kerja Kayu', 'kat' => 'Furnitur', 'sku' => 'FUR-001', 'unit' => 'Buah', 'price' => 850000],
            ['nama' => 'Kursi Ergonomis', 'kat' => 'Furnitur', 'sku' => 'FUR-002', 'unit' => 'Buah', 'price' => 1200000],
            ['nama' => 'Kertas HVS A4', 'kat' => 'Alat Tulis Kantor', 'sku' => 'ATK-001', 'unit' => 'Rim', 'price' => 55000],
            ['nama' => 'Tinta Printer Epson', 'kat' => 'Alat Tulis Kantor', 'sku' => 'ATK-002', 'unit' => 'Botol', 'price' => 80000],
            ['nama' => 'Masker Bedah Medis', 'kat' => 'Bahan Medis', 'sku' => 'MED-001', 'unit' => 'Box', 'price' => 150000],
            ['nama' => 'Hand Sanitizer 5L', 'kat' => 'Bahan Medis', 'sku' => 'MED-002', 'unit' => 'Jerigen', 'price' => 245000],
            ['nama' => 'Cairan Pembersih Lantai', 'kat' => 'Peralatan Kebersihan', 'sku' => 'KBR-001', 'unit' => 'Jerigen', 'price' => 110000],
            ['nama' => 'Mesin Vacuum Cleaner', 'kat' => 'Peralatan Kebersihan', 'sku' => 'KBR-002', 'unit' => 'Mesin', 'price' => 3500000],
        ];

        foreach ($itemsData as $index => $data) {
            $categoryId = Category::where('name', $data['kat'])->first()->id;

            $item = Item::create([
                'name' => $data['nama'],
                'category_id' => $categoryId,
                'sku' => $data['sku'],
                'unit' => $data['unit'],
                'price' => $data['price'],
                'quantity' => 0, // This evaluates from 0 and will be filled via Observer logic
            ]);

            // Tambahkan stok dummy lewat transaksi IN (memantik StockObserver agar update ke items otomatis)
            $qtyIn = rand(8, 50); 
            
            Stock::create([
                'item_id' => $item->id,
                'type' => 'in',
                'quantity' => $qtyIn,
                'note' => 'Stok awal setup sistem',
            ]);

            // Untuk menguji fitur Low Stock Alert, kita buat beberapa item nyaris habis
            if ($index % 3 == 0) { 
                Stock::create([
                    'item_id' => $item->id,
                    'type' => 'out',
                    'quantity' => $qtyIn - rand(1, 4), // Sisakan 1-4 unit = memicu Low Stock Alert merah
                    'note' => 'Didistribusikan ke operasional',
                ]);
            }
        }
    }
}
