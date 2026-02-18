<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use App\Models\Transaction;

class PortfolioController
{
    public function index()
    {
        $transactions = Transaction::all();

        $cash = 0;
        $positions = [];

        foreach ($transactions as $transaction) {

            if ($transaction->type == 'deposit') {
                $cash += $transaction->value;
            }

            if ($transaction->type == 'withdraw') {
                $cash -= $transaction->value;
            }

            if ($transaction->type == 'buy') {
                $cash -= $transaction->value;
                if (! isset($positions[$transaction->instrument_id])) {
                    $positions[$transaction->instrument_id] = 0;
                }

                $positions[$transaction->instrument_id] += $transaction->quantity;
            }

            if ($transaction->type == 'sell') {
                $cash += $transaction->value;
                if (! isset($positions[$transaction->instrument_id])) {
                    $positions[$transaction->instrument_id] = 0;
                }
                $positions[$transaction->instrument_id] -= $transaction->quantity;
            }
        }

        $portfolioValue = 0;

        foreach ($positions as $instrumentId => $quantity) {
            $price = Instrument::where('id', $instrumentId)->first();

            if ($price) {
                $portfolioValue += $price->price * $quantity;
            }
        }


        return view('portfolio', compact('portfolioValue', 'transactions', 'cash', 'positions'));
    }
}
