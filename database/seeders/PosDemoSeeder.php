<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\PosOrder;
use App\Models\PosOrderItem;
use App\Models\Service;
use Illuminate\Database\Seeder;

class PosDemoSeeder extends Seeder
{
    public function run(): void
    {
        $barber  = Barber::first();
        $service = Service::first();

        if (!$barber || !$service) {
            return; // nothing to seed
        }

        $order = PosOrder::create([
            'customer_name'  => 'Demo Walk-in',
            'customer_phone' => '09170000000',
            'barber_id'      => $barber->id,
            'source_type'    => 'walkin',
            'status'         => 'waiting',
        ]);

        PosOrderItem::create([
            'pos_order_id'   => $order->id,
            'service_id'     => $service->id,
            'service_name'   => $service->name,
            'price'          => $service->price,
            'duration_minutes' => 30,
        ]);

        $order->recalcTotals();
    }
}
