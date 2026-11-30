<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrier;

class CarrierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'A.P. Moller - Maersk',
                'code' => 'MSK',
                'contact_email' => 'support@maersk.com',
                'phone' => '+45 33 63 33 63',
                'is_active' => true,
            ],
            [
                'name' => 'CMA CGM Group',
                'code' => 'CMA',
                'contact_email' => 'cargo.asia@cma-cgm.com',
                'phone' => '+33 4 88 91 90 00',
                'is_active' => true,
            ],
            [
                'name' => 'Hapag-Lloyd AG',
                'code' => 'HAPAG',
                'contact_email' => 'booking@hlag.com',
                'phone' => '+49 40 3001 0',
                'is_active' => true,
            ],
            [
                'name' => 'Ocean Network Express',
                'code' => 'ONE',
                'contact_email' => 'service.sea@one-line.com',
                'phone' => '+65 6890 1800',
                'is_active' => true,
            ],
            [
                'name' => 'Samudera Shipping Line',
                'code' => 'SAMUDERA',
                'contact_email' => 'ops.feeder@samudera.id',
                'phone' => '+62 21 5694 7000',
                'is_active' => true,
            ],
            [
                'name' => 'Singapore Airlines Cargo',
                'code' => 'SQ-CARGO',
                'contact_email' => 'cargo_ops@singaporeair.com.sg',
                'phone' => '+65 6542 5588',
                'is_active' => true,
            ],
            [
                'name' => 'Lufthansa Cargo AG',
                'code' => 'LH-CARGO',
                'contact_email' => 'fra.handling@lufthansa-cargo.com',
                'phone' => '+49 69 696 0',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::firstOrCreate(['code' => $carrier['code']], $carrier);
        }
    }
}
