<?php

namespace Database\Seeders;

use App\Models\CardType;
use Illuminate\Database\Seeder;

class CardTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Gift Card',
                'message' => 'A prepaid multi-store gift card giving recipients the freedom to choose their own gift.',
                'min_deposit' => 1000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Gift.png',
            ],
            [
                'name' => 'Payroll Card',
                'message' => 'A prepaid card for streamlining salary payments to casual and temporary staff.',
                'min_deposit' => 5000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Payroll1.png',
            ],
            [
                'name' => 'Office Expense Card',
                'message' => 'A prepaid card for office administrative spending such as stationery and supplies.',
                'min_deposit' => 5000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Expense.png',
            ],
            [
                'name' => 'Fuel Card',
                'message' => 'A prepaid card dedicated to fuel purchases for company vehicles.',
                'min_deposit' => 5000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Fuel1.png',
            ],
            [
                'name' => 'Staff Incentive Card',
                'message' => 'A reward card for recognising and incentivising high-performing staff.',
                'min_deposit' => 1000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Staff Appreciation.png',
            ],
            [
                'name' => 'Customer Appreciation Card',
                'message' => 'A co-branded gift card for thanking loyal customers and clients.',
                'min_deposit' => 1000,
                'max_deposit' => 500000,
                'card_cost' => 2000,
                'icon' => 'Thank you.png',
            ],
        ];

        foreach ($types as $type) {
            CardType::updateOrCreate(['name' => $type['name']], [
                'message' => $type['message'],
                'min_deposit' => $type['min_deposit'],
                'max_deposit' => $type['max_deposit'],
                'card_cost' => $type['card_cost'],
                'icon' => $type['icon'],
                'status' => 'active',
            ]);
        }
    }
}
