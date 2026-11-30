<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * International corridor: Southeast Asia -> Europe (with key maritime chokepoints & airports)
     */
    public function run(): void
    {
        $locations = [
            // Southeast Asia (Origin & Regional Hubs)
            [
                'name' => 'Port of Tanjung Priok',
                'code' => 'IDTPP',
                'city' => 'Jakarta',
                'country' => 'Indonesia',
                'latitude' => -6.1033000,
                'longitude' => 106.8827000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Tanjung Perak',
                'code' => 'IDSUB',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'latitude' => -7.1995000,
                'longitude' => 112.7303000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Belawan',
                'code' => 'IDBLW',
                'city' => 'Medan',
                'country' => 'Indonesia',
                'latitude' => 3.7842000,
                'longitude' => 98.6833000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Tanjung Emas',
                'code' => 'IDSRG',
                'city' => 'Semarang',
                'country' => 'Indonesia',
                'latitude' => -6.9536000,
                'longitude' => 110.4208000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Makassar',
                'code' => 'IDMAK',
                'city' => 'Makassar',
                'country' => 'Indonesia',
                'latitude' => -5.1213000,
                'longitude' => 119.4116000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Batu Ampar',
                'code' => 'IDBTM',
                'city' => 'Batam',
                'country' => 'Indonesia',
                'latitude' => 1.1578000,
                'longitude' => 103.9961000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Soekarno-Hatta Air Cargo Terminal',
                'code' => 'IDCGK',
                'city' => 'Tangerang',
                'country' => 'Indonesia',
                'latitude' => -6.1256000,
                'longitude' => 106.6559000,
                'type' => Location::TYPE_AIRPORT,
            ],
            [
                'name' => 'Port of Singapore (Pasir Panjang Terminal)',
                'code' => 'SGSIN',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2842000,
                'longitude' => 103.8010000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Singapore Changi Air Logistics Centre',
                'code' => 'SGSIN-AIR',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.3644000,
                'longitude' => 103.9915000,
                'type' => Location::TYPE_AIRPORT,
            ],
            [
                'name' => 'Port Klang Northport',
                'code' => 'MYPKG',
                'city' => 'Port Klang',
                'country' => 'Malaysia',
                'latitude' => 3.0031000,
                'longitude' => 101.3934000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Laem Chabang Port',
                'code' => 'THLCH',
                'city' => 'Chonburi',
                'country' => 'Thailand',
                'latitude' => 13.0827000,
                'longitude' => 100.8837000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Cat Lai Port (Saigon Port)',
                'code' => 'VNSGN',
                'city' => 'Ho Chi Minh City',
                'country' => 'Vietnam',
                'latitude' => 10.7578000,
                'longitude' => 106.7925000,
                'type' => Location::TYPE_PORT,
            ],

            // Strategic Transit / Intermediate Hubs
            [
                'name' => 'Port of Colombo Megahub',
                'code' => 'LKCMB',
                'city' => 'Colombo',
                'country' => 'Sri Lanka',
                'latitude' => 6.9531000,
                'longitude' => 79.8519000,
                'type' => Location::TYPE_HUB,
            ],
            [
                'name' => 'Suez Canal Transit Hub (Port Said)',
                'code' => 'EGPSD',
                'city' => 'Port Said',
                'country' => 'Egypt',
                'latitude' => 31.2653000,
                'longitude' => 32.3019000,
                'type' => Location::TYPE_HUB,
            ],

            // ASEAN Destination Countries (Malaysia, Filipina, Singapura, Thailand, Brunei, Vietnam, Laos, Myanmar, Kamboja, Timor Leste)
            [
                'name' => 'Port of Manila (South Harbor)',
                'code' => 'PHMNL',
                'city' => 'Manila',
                'country' => 'Philippines',
                'latitude' => 14.5833000,
                'longitude' => 120.9667000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Muara Port',
                'code' => 'BNMUA',
                'city' => 'Bandar Seri Begawan',
                'country' => 'Brunei Darussalam',
                'latitude' => 5.0250000,
                'longitude' => 115.0667000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Phnom Penh Autonomous Port',
                'code' => 'KHPNH',
                'city' => 'Phnom Penh',
                'country' => 'Cambodia',
                'latitude' => 11.5760000,
                'longitude' => 104.9280000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Yangon Port (Myanmar Port Authority)',
                'code' => 'MMRGN',
                'city' => 'Yangon',
                'country' => 'Myanmar',
                'latitude' => 16.7730000,
                'longitude' => 96.1600000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Dili',
                'code' => 'TLDIL',
                'city' => 'Dili',
                'country' => 'Timor Leste',
                'latitude' => -8.5530000,
                'longitude' => 125.5730000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Vientiane Logistics Park (Dry Port)',
                'code' => 'LAVTE',
                'city' => 'Vientiane',
                'country' => 'Laos',
                'latitude' => 17.8830000,
                'longitude' => 102.7330000,
                'type' => Location::TYPE_PORT,
            ],

            // Europe (Destinations & Gateways)
            [
                'name' => 'Port of Rotterdam (Maasvlakte)',
                'code' => 'NLRTM',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9547000,
                'longitude' => 4.1481000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Hamburg (Waltershof)',
                'code' => 'DEHAM',
                'city' => 'Hamburg',
                'country' => 'Germany',
                'latitude' => 53.5353000,
                'longitude' => 9.9872000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Antwerp-Bruges',
                'code' => 'BEANR',
                'city' => 'Antwerp',
                'country' => 'Belgium',
                'latitude' => 51.2687000,
                'longitude' => 4.3647000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Felixstowe',
                'code' => 'GBFXT',
                'city' => 'Felixstowe',
                'country' => 'United Kingdom',
                'latitude' => 51.9567000,
                'longitude' => 1.3090000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Port of Le Havre',
                'code' => 'FRLEH',
                'city' => 'Le Havre',
                'country' => 'France',
                'latitude' => 49.4833000,
                'longitude' => 0.1167000,
                'type' => Location::TYPE_PORT,
            ],
            [
                'name' => 'Frankfurt CargoCity (FRA)',
                'code' => 'DEFRA',
                'city' => 'Frankfurt',
                'country' => 'Germany',
                'latitude' => 50.0379000,
                'longitude' => 8.5622000,
                'type' => Location::TYPE_AIRPORT,
            ],
            [
                'name' => 'Rotterdam Distripark Warehouse Hub',
                'code' => 'NLRTM-WH',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9244000,
                'longitude' => 4.4777000,
                'type' => Location::TYPE_WAREHOUSE,
            ],
        ];

        foreach ($locations as $loc) {
            Location::firstOrCreate(['code' => $loc['code']], $loc);
        }
    }
}
