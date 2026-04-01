<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'           => 'TechSource Global',
                'contact_person' => 'Maria Santos',
                'email'          => 'maria@techsource.com',
                'phone'          => '+63-912-345-6789',
                'address'        => '123 Ayala Ave, Makati City, Metro Manila',
                'is_active'      => true,
            ],
            [
                'name'           => 'Prime Electronics PH',
                'contact_person' => 'Juan Dela Cruz',
                'email'          => 'juan@primeelectronics.ph',
                'phone'          => '+63-917-888-9999',
                'address'        => '456 EDSA, Quezon City, Metro Manila',
                'is_active'      => true,
            ],
            [
                'name'           => 'NovaTech Supplies',
                'contact_person' => 'Ana Reyes',
                'email'          => 'ana@novatech.com',
                'phone'          => '+63-908-111-2222',
                'address'        => '789 Bonifacio High Street, BGC, Taguig',
                'is_active'      => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
