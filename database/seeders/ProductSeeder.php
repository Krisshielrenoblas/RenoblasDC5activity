<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $techSource  = Supplier::where('name', 'TechSource Global')->first();
        $primeElec   = Supplier::where('name', 'Prime Electronics PH')->first();
        $novaTech    = Supplier::where('name', 'NovaTech Supplies')->first();

        $products = [
            // TechSource Products
            [
                'supplier_id' => $techSource->id,
                'name'        => 'Mechanical Keyboard Pro',
                'sku'         => 'KB-MEC-001',
                'description' => 'TKL mechanical keyboard with Cherry MX Blue switches and RGB backlight.',
                'price'       => 2999.00,
                'category'    => 'Peripherals',
                'is_active'   => true,
                'inventory'   => ['quantity' => 150, 'min_stock' => 20, 'max_stock' => 300, 'location' => 'Shelf A1'],
            ],
            [
                'supplier_id' => $techSource->id,
                'name'        => 'Wireless Mouse X500',
                'sku'         => 'MS-WLS-500',
                'description' => '2.4GHz wireless mouse with 6 programmable buttons and 3200 DPI.',
                'price'       => 1499.00,
                'category'    => 'Peripherals',
                'is_active'   => true,
                'inventory'   => ['quantity' => 200, 'min_stock' => 30, 'max_stock' => 400, 'location' => 'Shelf A2'],
            ],
            [
                'supplier_id' => $techSource->id,
                'name'        => '27" 4K Monitor',
                'sku'         => 'MON-4K-27',
                'description' => '27-inch 4K IPS monitor, 144Hz refresh rate, 1ms response time.',
                'price'       => 18999.00,
                'category'    => 'Monitors',
                'is_active'   => true,
                'inventory'   => ['quantity' => 50, 'min_stock' => 5, 'max_stock' => 100, 'location' => 'Shelf B1'],
            ],
            // Prime Electronics Products
            [
                'supplier_id' => $primeElec->id,
                'name'        => 'USB-C Hub 7-in-1',
                'sku'         => 'HUB-USB-C7',
                'description' => '7-in-1 USB-C hub: HDMI, USB 3.0 x3, SD card, MicroSD, PD charging.',
                'price'       => 1299.00,
                'category'    => 'Accessories',
                'is_active'   => true,
                'inventory'   => ['quantity' => 300, 'min_stock' => 50, 'max_stock' => 500, 'location' => 'Shelf C1'],
            ],
            [
                'supplier_id' => $primeElec->id,
                'name'        => 'Webcam 1080p HD',
                'sku'         => 'CAM-HD-1080',
                'description' => 'Full HD 1080p webcam with built-in microphone and auto-focus.',
                'price'       => 2199.00,
                'category'    => 'Peripherals',
                'is_active'   => true,
                'inventory'   => ['quantity' => 120, 'min_stock' => 15, 'max_stock' => 250, 'location' => 'Shelf C2'],
            ],
            [
                'supplier_id' => $primeElec->id,
                'name'        => 'Noise-Cancelling Headset',
                'sku'         => 'HS-NC-PRO',
                'description' => 'Over-ear headset with active noise cancellation and 30hr battery life.',
                'price'       => 4999.00,
                'category'    => 'Audio',
                'is_active'   => true,
                'inventory'   => ['quantity' => 80, 'min_stock' => 10, 'max_stock' => 150, 'location' => 'Shelf D1'],
            ],
            // NovaTech Products
            [
                'supplier_id' => $novaTech->id,
                'name'        => 'SSD 1TB NVMe',
                'sku'         => 'SSD-NVM-1TB',
                'description' => '1TB NVMe PCIe Gen 4 SSD, 7000MB/s read speed.',
                'price'       => 4499.00,
                'category'    => 'Storage',
                'is_active'   => true,
                'inventory'   => ['quantity' => 200, 'min_stock' => 25, 'max_stock' => 400, 'location' => 'Shelf E1'],
            ],
            [
                'supplier_id' => $novaTech->id,
                'name'        => 'RAM 16GB DDR5',
                'sku'         => 'RAM-D5-16G',
                'description' => '16GB DDR5 5600MHz desktop RAM, single stick.',
                'price'       => 3299.00,
                'category'    => 'Memory',
                'is_active'   => true,
                'inventory'   => ['quantity' => 175, 'min_stock' => 20, 'max_stock' => 350, 'location' => 'Shelf E2'],
            ],
            [
                'supplier_id' => $novaTech->id,
                'name'        => 'Gaming Chair Pro',
                'sku'         => 'CHR-GMG-PRO',
                'description' => 'Ergonomic gaming chair with lumbar support, headrest pillow, and adjustable armrests.',
                'price'       => 8999.00,
                'category'    => 'Furniture',
                'is_active'   => true,
                'inventory'   => ['quantity' => 30, 'min_stock' => 5, 'max_stock' => 60, 'location' => 'Warehouse Floor'],
            ],
            [
                'supplier_id' => $novaTech->id,
                'name'        => 'Cable Management Kit',
                'sku'         => 'CBL-KIT-001',
                'description' => 'Cable management kit with velcro straps, clips, and cable box.',
                'price'       => 299.00,
                'category'    => 'Accessories',
                'is_active'   => false, // Discontinued
                'inventory'   => ['quantity' => 5, 'min_stock' => 10, 'max_stock' => 200, 'location' => 'Shelf F1'],
            ],
        ];

        foreach ($products as $productData) {
            $inventoryData = $productData['inventory'];
            unset($productData['inventory']);

            $product = Product::create($productData);
            $product->inventory()->create($inventoryData);
        }
    }
}
