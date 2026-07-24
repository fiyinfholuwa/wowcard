<?php

namespace Database\Seeders;

use App\Models\CardAccounting;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $accountings = CardAccounting::orderBy('id')->get();

        foreach ($accountings as $accounting) {
            Transaction::updateOrCreate([
                'card_accounting_id' => $accounting->id,
            ], [
                'label' => $accounting->gifting_type,
                'design' => null,
                'amount' => 2000,
                'status' => $accounting->paid ? 'paid' : 'pending',
            ]);
        }
    }
}
