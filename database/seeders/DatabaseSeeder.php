<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Master data
            CategorySeeder::class,
            ProductSeeder::class,
            SupplierSeeder::class,
            CustomerSeeder::class,

            // 2. Transaksi (butuh master data)
            IncomingTransactionSeeder::class,
            OutgoingTransactionSeeder::class,
            ReceivablePaymentSeeder::class,

            // 3. Kas (butuh transaksi)
            CashInSeeder::class,
            CashOutSeeder::class,

            // 4. RBAC (paling akhir — butuh semua data di atas untuk backfill)
            RolePermissionSeeder::class,
        ]);
    }
}