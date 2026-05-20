<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        $promotions = [
            [
                'title'         => 'Buy 1 Get 1 Free Latte',
                'description'   => 'Order any Latte and get a second one absolutely free! Valid at all Beanbelt stores.',
                'image'         => null,
                'store_name'    => null,
                'store_address' => null,
                'start_date'    => $today->toDateString(),
                'end_date'      => $today->copy()->addDays(30)->toDateString(),
                'is_active'     => true,
            ],
            [
                'title'         => 'Loyalty Double Beans Weekend',
                'description'   => 'Earn double beans on every order placed this weekend. Level up your loyalty card faster!',
                'image'         => null,
                'store_name'    => null,
                'store_address' => null,
                'start_date'    => $today->toDateString(),
                'end_date'      => $today->copy()->addDays(7)->toDateString(),
                'is_active'     => true,
            ],
            [
                'title'         => 'New Store Opening - Bang Yai',
                'description'   => 'Celebrate the grand opening of our Bang Yai store! Enjoy 20% off your first order at this location.',
                'image'         => null,
                'store_name'    => 'Beanbelt Bang Yai Store',
                'store_address' => '54/2 Bang Yai, Nonthaburi 11140',
                'start_date'    => $today->toDateString(),
                'end_date'      => $today->copy()->addDays(14)->toDateString(),
                'is_active'     => true,
            ],
        ];

        foreach ($promotions as $promotionData) {
            Promotion::firstOrCreate(
                ['title' => $promotionData['title']],
                $promotionData
            );
        }
    }
}
