<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            [
                'name'       => 'Beanbelt Bang Yai Store',
                'address'    => '54/2 Bang Yai, Nonthaburi 11140',
                'city'       => 'Nonthaburi',
                'latitude'   => 13.8621,
                'longitude'  => 100.4200,
                'open_time'  => '06:30',
                'close_time' => '20:00',
                'is_active'  => true,
                'phone'      => null,
                'image'      => null,
            ],
            [
                'name'       => 'Beanbelt JAS Bang Bua Thong',
                'address'    => '99/1 Bang Bua Thong, Nonthaburi 11110',
                'city'       => 'Nonthaburi',
                'latitude'   => 13.9021,
                'longitude'  => 100.4280,
                'open_time'  => '06:30',
                'close_time' => '20:00',
                'is_active'  => true,
                'phone'      => null,
                'image'      => null,
            ],
            [
                'name'       => 'Beanbelt Coffee Store at Siam',
                'address'    => '991 Rama 1 Road, Pathumwan, Bangkok 10330',
                'city'       => 'Bangkok',
                'latitude'   => 13.7466,
                'longitude'  => 100.5347,
                'open_time'  => '07:00',
                'close_time' => '21:00',
                'is_active'  => true,
                'phone'      => null,
                'image'      => null,
            ],
        ];

        foreach ($stores as $storeData) {
            Store::firstOrCreate(
                ['name' => $storeData['name']],
                $storeData
            );
        }
    }
}
