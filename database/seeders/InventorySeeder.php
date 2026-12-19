<?php

namespace Database\Seeders;

use App\Models\Inventory;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Mikroskop Binokuler Olympus CX23',
                'condition' => 'Baik',
                'quantity' => 12,
            ],
            [
                'name' => 'Osiloskop Digital Rigol DS1054Z',
                'condition' => 'Baik',
                'quantity' => 6,
            ],
            [
                'name' => 'Multimeter Digital Fluke 117',
                'condition' => 'Rusak Ringan',
                'quantity' => 4,
            ],
            [
                'name' => 'DC Power Supply 30V 5A',
                'condition' => 'Baik',
                'quantity' => 8,
            ],
            [
                'name' => 'Sentrifus Laboratorium 8 Lubang',
                'condition' => 'Rusak Berat',
                'quantity' => 2,
            ],
        ];

        foreach ($items as $item) {
            Inventory::create($item);
        }
    }
}