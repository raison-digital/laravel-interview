<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Instrument;
use Carbon\CarbonImmutable;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $startDate = CarbonImmutable::now()->subYear();
        $endDate = CarbonImmutable::now();

        $cash = 0;
        $positions = [];

        // Создаём несколько инструментов
        $instruments = Instrument::factory()->count(5)->create();

        $transactionCount = 15;

        for ($i = 0; $i < $transactionCount; $i++) {
            $date = $this->randomDate($startDate, $endDate);
            $type = $this->randomType();

            switch ($type) {
                case 'deposit':
                    $value = random_int(10_000, 100_000);
                    $cash += $value;
                    Transaction::create([
                        'type' => 'deposit',
                        'value' => $value,
                        'quantity' => null,
                        'instrument_id' => null,
                        'date' => $date,
                    ]);
                    break;

                case 'withdraw':
                    if ($cash <= 0) break;
                    $value = random_int(1_000, min($cash, 50_000));
                    $cash -= $value;
                    Transaction::create([
                        'type' => 'withdraw',
                        'value' => $value,
                        'quantity' => null,
                        'instrument_id' => null,
                        'date' => $date,
                    ]);
                    break;

                case 'buy':
                    if ($cash < 5_000) break;
                    $instrument = $instruments->random();
                    $quantity = random_int(1, 20);
                    $price = mt_rand(50_000, 500_000)/ 100;
                    $value = $price * $quantity;
                    if ($value > $cash) break;

                    $cash -= $value;
                    $positions[$instrument->id] = ($positions[$instrument->id] ?? 0) + $quantity;

                    Transaction::create([
                        'type' => 'buy',
                        'value' => $value,
                        'quantity' => $quantity,
                        'price' => $price,
                        'instrument_id' => $instrument->id,
                        'date' => $date,
                    ]);
                    break;

                case 'sell':
                    // Только если есть позиции
                    $available = array_filter($positions, fn($qty) => $qty > 0);
                    if (empty($available)) break;

                    $instrumentId = array_rand($available);
                    $availableQty = $positions[$instrumentId];
                    $quantity = random_int(1, $availableQty);
                    $price = mt_rand(50_000, 500_000)/ 100;
                    $value = $price * $quantity;

                    $positions[$instrumentId] -= $quantity;
                    $cash += $value;

                    Transaction::create([
                        'type' => 'sell',
                        'value' => $value,
                        'quantity' => $quantity,
                        'price' => $price,
                        'instrument_id' => $instrumentId,
                        'date' => $date,
                    ]);
                    break;
            }
        }
    }

    private function randomDate(CarbonImmutable $start, CarbonImmutable $end): CarbonImmutable
    {
        $diff = $start->diffInDays($end);
        return $start->addDays(random_int(0, $diff));
    }

    private function randomType(): string
    {
        $types = ['deposit', 'withdraw', 'buy', 'sell'];
        return $types[array_rand($types)];
    }
}
