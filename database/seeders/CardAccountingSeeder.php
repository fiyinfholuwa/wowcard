<?php

namespace Database\Seeders;

use App\Models\CardAccounting;
use App\Models\User;
use Illuminate\Database\Seeder;

class CardAccountingSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('is_admin', false)->orderBy('id')->get();

        if ($customers->count() < 2) {
            return;
        }

        $records = [
            ['fu' => 0, 'rc' => 1, 'gifting_type' => 'Birthday Gift Card', 'paid' => true],
            ['fu' => 1, 'rc' => 2, 'gifting_type' => 'Anniversary Gift Card', 'paid' => true],
            ['fu' => 2, 'rc' => 0, 'gifting_type' => 'Corporate Staff Incentive Card', 'paid' => false],
        ];

        foreach ($records as $record) {
            if (! isset($customers[$record['fu']], $customers[$record['rc']])) {
                continue;
            }

            CardAccounting::updateOrCreate([
                'fu_user_id' => $customers[$record['fu']]->id,
                'rc_user_id' => $customers[$record['rc']]->id,
                'gifting_type' => $record['gifting_type'],
            ], [
                'paid' => $record['paid'],
            ]);
        }
    }
}
