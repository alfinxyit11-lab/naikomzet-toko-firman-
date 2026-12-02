<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (Pemilik Toko) & Petugas Kasir
        User::updateOrCreate(
            ['email' => 'admin@tokofirman.id'],
            [
                'name' => 'Firman (Pemilik Toko)',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@tokofirman.id'],
            [
                'name' => 'Petugas Kasir 1',
                'role' => 'kasir',
                'is_active' => true,
                'password' => Hash::make('password'),
            ]
        );

        // Pengaturan Mitra Toko Firman (sesuai PPT NaikOmzet)
        $settings = [
            'app_name' => 'NaikOmzet',
            'store_name' => 'Toko Firman',
            'tagline' => 'Smart Cashier Berbasis Digital untuk Meningkatkan Efisiensi Pengelolaan Penjualan UMKM',
            'whatsapp' => '6282280666436',
            'address' => 'Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung (tepat di seberang Mie Goyang Palapa)',
            'open_hours' => 'Setiap Hari, 06.00 – 17.00 WIB',
            'hero_image' => '/images/hero-toko.jpg',
        ];

        foreach ($settings as $key => $value) {
            StoreSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Kategori & Produk
        $catalog = [
            [
                'category' => 'Beras',
                'cat_desc' => 'Beras pulen pilihan kemasan karung untuk warung dan rumah tangga.',
                'products' => [
                    [
                        'name' => 'Beras Premium Pulen 5 Kg',
                        'unit' => 'Karung (5 kg)',
                        'price' => 74000,
                        'wholesale_min_qty' => 5,
                        'wholesale_price' => 70000,
                        'stock' => 65,
                        'image' => '/images/produk/beras.png',
                        'description' => 'Beras pulen kemasan 5 kg bersih tanpa pemutih, cocok untuk dijual kembali di warung maupun kebutuhan rumah tangga.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Tepung',
                'cat_desc' => 'Aneka tepung terigu, tapioka, dan beras untuk usaha kue dan gorengan.',
                'products' => [
                    [
                        'name' => 'Tepung Terigu Serbaguna',
                        'unit' => 'Sak (25 kg) / Pak',
                        'price' => 13500,
                        'wholesale_min_qty' => 10,
                        'wholesale_price' => 12200,
                        'stock' => 80,
                        'image' => '/images/produk/tepung.png',
                        'description' => 'Tepung terigu serbaguna berkualitas tinggi untuk usaha kue, gorengan, dan kebutuhan dapur sehari-hari.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Minyak',
                'cat_desc' => 'Minyak goreng jernih kemasan pouch, botol, hingga jerigen.',
                'products' => [
                    [
                        'name' => 'Minyak Goreng Pouch 2 Liter',
                        'unit' => 'Dus (6 Pouch)',
                        'price' => 210000,
                        'wholesale_min_qty' => 3,
                        'wholesale_price' => 198000,
                        'stock' => 45,
                        'image' => '/images/produk/minyak-goreng.png',
                        'description' => 'Minyak goreng kelapa sawit jernih berbagai merek dan ukuran, dari pouch 2 liter hingga jerigen.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Mie',
                'cat_desc' => 'Mi instan goreng dan kuah berbagai rasa yang selalu laris di warung.',
                'products' => [
                    [
                        'name' => 'Mi Instan Goreng & Kuah',
                        'unit' => 'Dus (40 Bungkus)',
                        'price' => 118000,
                        'wholesale_min_qty' => 5,
                        'wholesale_price' => 112000,
                        'stock' => 120,
                        'image' => '/images/produk/mie.png',
                        'description' => 'Mi instan goreng dan kuah dalam banyak varian rasa favorit keluarga, stok selalu baru dan tanggal kedaluwarsa panjang.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Telur',
                'cat_desc' => 'Telur ayam negeri segar dengan perputaran stok harian.',
                'products' => [
                    [
                        'name' => 'Telur Ayam Negeri Segar',
                        'unit' => 'Tray (30 Butir)',
                        'price' => 54000,
                        'wholesale_min_qty' => 4,
                        'wholesale_price' => 51500,
                        'stock' => 38,
                        'image' => '/images/produk/telur.png',
                        'description' => 'Telur ayam segar pilihan dari peternak lokal, stok berputar cepat setiap hari agar barang yang Anda terima selalu segar.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Sabun & Perlengkapan Mandi',
                'cat_desc' => 'Sabun mandi, sampo, dan kebutuhan kebersihan harian.',
                'products' => [
                    [
                        'name' => 'Sabun & Perlengkapan Mandi',
                        'unit' => 'Pak / Dus',
                        'price' => 48000,
                        'wholesale_min_qty' => 6,
                        'wholesale_price' => 44500,
                        'stock' => 55,
                        'image' => '/images/produk/sabun.png',
                        'description' => 'Paket sabun mandi batang, cair, dan perlengkapan mandi harian untuk melengkapi rak warung Anda.',
                        'is_featured' => false,
                    ],
                ],
            ],
            [
                'category' => 'Minuman',
                'cat_desc' => 'Air mineral botol dan gelas kemasan dus untuk stok toko & acara.',
                'products' => [
                    [
                        'name' => 'Air Mineral Kemasan Dus',
                        'unit' => 'Dus (24 Botol / 48 Gelas)',
                        'price' => 36000,
                        'wholesale_min_qty' => 10,
                        'wholesale_price' => 33000,
                        'stock' => 95,
                        'image' => '/images/produk/air-mineral.png',
                        'description' => 'Air mineral kemasan botol 600ml dan gelas 240ml dalam dus, siap untuk stok warung, kantor, dan acara.',
                        'is_featured' => true,
                    ],
                ],
            ],
            [
                'category' => 'Gas & Galon',
                'cat_desc' => 'Tabung gas LPG 3kg/12kg dan air galon isi ulang.',
                'products' => [
                    [
                        'name' => 'Gas LPG & Air Galon Isi Ulang',
                        'unit' => 'Tabung / Galon',
                        'price' => 22000,
                        'wholesale_min_qty' => 5,
                        'wholesale_price' => 20500,
                        'stock' => 40,
                        'image' => '/images/produk/gas-galon.png',
                        'description' => 'Tabung gas LPG tersegel resmi dan galon air mineral isi ulang untuk kebutuhan rumah tangga dan usaha kuliner.',
                        'is_featured' => false,
                    ],
                ],
            ],
            [
                'category' => 'Jajanan & Snack',
                'cat_desc' => 'Keripik, biskuit, dan jajanan anak rentengan yang cepat terjual.',
                'products' => [
                    [
                        'name' => 'Jajanan & Snack Rentengan',
                        'unit' => 'Renteng / Dus',
                        'price' => 19500,
                        'wholesale_min_qty' => 10,
                        'wholesale_price' => 17800,
                        'stock' => 110,
                        'image' => '/images/produk/jajanan.png',
                        'description' => 'Aneka keripik, wafer, biskuit, dan jajanan anak populer kemasan rentengan yang cepat habis terjual di warung.',
                        'is_featured' => false,
                    ],
                ],
            ],
            [
                'category' => 'Permen',
                'cat_desc' => 'Permen aneka rasa kemasan bungkus dan toples untuk kasir warung.',
                'products' => [
                    [
                        'name' => 'Permen Aneka Rasa',
                        'unit' => 'Bungkus / Toples',
                        'price' => 16000,
                        'wholesale_min_qty' => 12,
                        'wholesale_price' => 14500,
                        'stock' => 90,
                        'image' => '/images/produk/permen.png',
                        'description' => 'Permen mint, buah, dan susu berbagai rasa, sangat cocok untuk display kasir warung dan stok camilan.',
                        'is_featured' => false,
                    ],
                ],
            ],
        ];

        $seededProducts = [];
        foreach ($catalog as $index => $entry) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($entry['category'])],
                [
                    'name' => $entry['category'],
                    'description' => $entry['cat_desc'],
                    'sort_order' => $index + 1,
                ]
            );

            foreach ($entry['products'] as $p) {
                $skuCode = 'TF-' . str_pad((string) (count($seededProducts) + 1), 3, '0', STR_PAD_LEFT);
                $barcode = '899100200' . str_pad((string) (count($seededProducts) + 1), 4, '0', STR_PAD_LEFT);
                $seededProducts[] = Product::updateOrCreate(
                    ['slug' => Str::slug($p['name'])],
                    [
                        'category_id' => $category->id,
                        'name' => $p['name'],
                        'sku' => $skuCode,
                        'barcode' => $barcode,
                        'unit' => $p['unit'],
                        'cost_price' => (int) round($p['price'] * 0.85),
                        'price' => $p['price'],
                        'wholesale_min_qty' => $p['wholesale_min_qty'],
                        'wholesale_price' => $p['wholesale_price'],
                        'stock' => $p['stock'],
                        'min_stock' => 15,
                        'image' => $p['image'],
                        'description' => $p['description'],
                        'is_featured' => $p['is_featured'],
                        'is_active' => true,
                    ]
                );
            }
        }

        // Sample Pesanan untuk demo Admin & Lacak Pesanan
        if (Order::count() === 0 && count($seededProducts) >= 3) {
            $order1 = Order::create([
                'order_code' => 'TF-20261202-001',
                'customer_name' => 'Warung Bu Siti',
                'customer_phone' => '081234567890',
                'customer_address' => 'Jl. Melati No. 12, Sukamaju',
                'delivery_method' => 'delivery',
                'notes' => 'Mohon diantar pagi sebelum jam 9.',
                'status' => 'confirmed',
                'total_amount' => 350000 + 560000,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $seededProducts[0]->id,
                'product_name' => $seededProducts[0]->name,
                'unit' => $seededProducts[0]->unit,
                'quantity' => 5,
                'unit_price' => $seededProducts[0]->wholesale_price,
                'subtotal' => 5 * $seededProducts[0]->wholesale_price,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $seededProducts[3]->id,
                'product_name' => $seededProducts[3]->name,
                'unit' => $seededProducts[3]->unit,
                'quantity' => 5,
                'unit_price' => $seededProducts[3]->wholesale_price,
                'subtotal' => 5 * $seededProducts[3]->wholesale_price,
            ]);

            $order2 = Order::create([
                'order_code' => 'TF-20261202-002',
                'customer_name' => 'Pak Hendra (Kantin Sekolah)',
                'customer_phone' => '085298765432',
                'customer_address' => 'Ambil langsung di toko',
                'delivery_method' => 'pickup',
                'notes' => 'Ambil jam 14.00',
                'status' => 'pending',
                'total_amount' => 330000,
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $seededProducts[6]->id,
                'product_name' => $seededProducts[6]->name,
                'unit' => $seededProducts[6]->unit,
                'quantity' => 10,
                'unit_price' => $seededProducts[6]->wholesale_price,
                'subtotal' => 10 * $seededProducts[6]->wholesale_price,
            ]);

            // Data historis transaksi agar grafik harian, mingguan, bulanan, dan tahunan langsung informatif
            $historicalSamples = [
                ['code' => 'POS-HIST-001', 'name' => 'Warung Berkah', 'days_ago' => 1, 'idx' => 2, 'qty' => 3],
                ['code' => 'POS-HIST-002', 'name' => 'Ibu Ratna', 'days_ago' => 2, 'idx' => 4, 'qty' => 4],
                ['code' => 'POS-HIST-003', 'name' => 'Toko Jaya', 'days_ago' => 4, 'idx' => 0, 'qty' => 6],
                ['code' => 'POS-HIST-004', 'name' => 'Warung Mbak Yuni', 'days_ago' => 10, 'idx' => 3, 'qty' => 8],
                ['code' => 'POS-HIST-005', 'name' => 'Kantin Harapan', 'days_ago' => 22, 'idx' => 1, 'qty' => 12],
                ['code' => 'POS-HIST-006', 'name' => 'Agen Sembako Timur', 'days_ago' => 45, 'idx' => 2, 'qty' => 5],
                ['code' => 'POS-HIST-007', 'name' => 'Warung Sederhana', 'days_ago' => 75, 'idx' => 0, 'qty' => 10],
            ];

            foreach ($historicalSamples as $sample) {
                $p = $seededProducts[$sample['idx']];
                $price = $sample['qty'] >= $p->wholesale_min_qty ? $p->wholesale_price : $p->price;
                $subtotal = $price * $sample['qty'];
                $dt = now()->subDays($sample['days_ago']);

                $histOrder = Order::create([
                    'order_code' => $sample['code'],
                    'customer_name' => $sample['name'],
                    'customer_phone' => '081200000000',
                    'customer_address' => 'Transaksi Kasir Toko Firman',
                    'delivery_method' => 'pickup',
                    'status' => 'completed',
                    'total_amount' => $subtotal,
                    'created_at' => $dt,
                    'updated_at' => $dt,
                ]);

                OrderItem::create([
                    'order_id' => $histOrder->id,
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'unit' => $p->unit,
                    'quantity' => $sample['qty'],
                    'unit_price' => $price,
                    'subtotal' => $subtotal,
                    'created_at' => $dt,
                    'updated_at' => $dt,
                ]);
            }
        }
        // Backfill cost_price & subtotal_amount pada data order yang sudah ada
        foreach (Order::with('items.product')->get() as $existingOrder) {
            foreach ($existingOrder->items as $item) {
                if ($item->cost_price == 0 && $item->product) {
                    $item->update(['cost_price' => $item->product->cost_price]);
                }
            }
            if ($existingOrder->subtotal_amount == 0) {
                $existingOrder->update([
                    'subtotal_amount' => $existingOrder->total_amount,
                    'payment_method' => $existingOrder->payment_method ?: 'cash',
                    'payment_received' => $existingOrder->payment_received ?: $existingOrder->total_amount,
                ]);
            }
        }

        // Sample Supplier & Pelanggan
        if (\App\Models\Supplier::count() === 0) {
            \App\Models\Supplier::create([
                'name' => 'CV Sumber Pangan Lampung',
                'company' => 'CV Sumber Pangan',
                'phone' => '08117234567',
                'address' => 'Jl. Soekarno Hatta, Bandar Lampung',
            ]);
            \App\Models\Supplier::create([
                'name' => 'UD Sembako Jaya',
                'company' => 'UD Sembako Jaya',
                'phone' => '081279881122',
                'address' => 'Pasar Tugu, Bandar Lampung',
            ]);
        }

        if (\App\Models\Customer::count() === 0) {
            \App\Models\Customer::create([
                'name' => 'Warung Bu Siti',
                'phone' => '081234567890',
                'address' => 'Labuhan Ratu, Kedaton',
            ]);
            \App\Models\Customer::create([
                'name' => 'Pak Hendra (Kantin)',
                'phone' => '085298765432',
                'address' => 'Kedaton, Bandar Lampung',
            ]);
        }
    }
}
