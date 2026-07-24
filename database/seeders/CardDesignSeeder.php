<?php

namespace Database\Seeders;

use App\Models\CardDesign;
use App\Models\CardType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class CardDesignSeeder extends Seeder
{
    public function run(): void
    {
        File::ensureDirectoryExists(public_path('designs'));

        $designs = [
            'Gift Card' => [
                'Congratulations.png' => 'Congratulations Card',
                'Father_s Day.png' => "Father's Day Card",
                'Graduation1.png' => 'Graduation Card',
                'Happy Anniversary.png' => 'Happy Anniversary Card',
                'Happy Birthday.png' => 'Happy Birthday Card',
                'Happy Married Life.png' => 'Happy Married Life Card',
                'Holiday.png' => 'Holiday Card',
                'Just for Her.png' => 'Just For Her Card',
                'Just for Him.png' => 'Just For Him Card',
                'Just for You.png' => 'Just For You Card',
                'Merry Christmas1.png' => 'Merry Christmas Card',
                'Mother_s Day.png' => "Mother's Day Card",
                'New Baby.png' => 'New Baby Card',
                'New Home.png' => 'New Home Card',
                'New Year1.png' => 'New Year Card',
                'Pocket Money.png' => 'Pocket Money Card',
                'Retirement.png' => 'Retirement Card',
                'Sallah1.png' => 'Sallah Card',
                'Thank you.png' => 'Thank You Card',
                'Travel Allowance.png' => 'Travel Allowance Card',
                'Valentine_s Day.png' => 'Valentine Card',
            ],
            'Payroll Card' => [
                'Payroll1.png' => 'Payroll Card - Classic',
                'Payroll2.png' => 'Payroll Card - Premium',
            ],
            'Office Expense Card' => [
                'Expense.png' => 'Office Expense Card',
            ],
            'Fuel Card' => [
                'Fuel1.png' => 'Fuel Card - Classic',
                'Fuel2.png' => 'Fuel Card - Premium',
            ],
            'Staff Incentive Card' => [
                'Staff Appreciation.png' => 'Staff Incentive Card',
            ],
            'Customer Appreciation Card' => [
                'Just for You.png' => 'Customer Appreciation Card',
            ],
        ];

        foreach ($designs as $typeName => $files) {
            $type = CardType::where('name', $typeName)->first();

            if (! $type) {
                continue;
            }

            $sourceDir = in_array($typeName, ['Gift Card'], true)
                ? public_path('frontend/images/c')
                : public_path('frontend/images/d');

            foreach ($files as $filename => $label) {
                $source = $sourceDir.'/'.$filename;

                if (! File::exists($source)) {
                    continue;
                }

                $storedFilename = \Illuminate\Support\Str::slug($label).'.png';
                $destination = public_path('designs/'.$storedFilename);

                if (! File::exists($destination)) {
                    File::copy($source, $destination);
                }

                CardDesign::updateOrCreate(['label' => $label], [
                    'design' => $storedFilename,
                    'card_type_id' => $type->id,
                    'status' => 'active',
                ]);
            }
        }
    }
}
