<?php

namespace Database\Seeders;

use App\Infrastructure\Eloquent\CurrencyModel;
use Illuminate\Database\Seeder;

class CurrenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CurrencyModel::upsert([
            ['code' => 'RUB', 'name' => 'Российский рубль', 'symbol' => '₽', 'decimal_places' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'decimal_places' => 2],
            ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'decimal_places' => 2],
        ], ['code']);
    }
}
