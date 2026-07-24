<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'category' => 'Gifting Tips',
                'subject' => '5 Occasions Where a Gift Card Beats a Traditional Present',
                'content' => "Choosing the right gift can be stressful, especially when you're not sure what the recipient truly wants. Gift cards remove the guesswork entirely, giving the receiver the freedom to pick exactly what they need. From birthdays and graduations to weddings and new babies, a prepaid gift card lets you show you care without the risk of a mismatched present. It's also a safer alternative to handing over cash, since spending is limited to the loaded balance and the card can be blocked if lost.",
            ],
            [
                'category' => 'Fintech News',
                'subject' => 'Why Nigeria\'s Cashless Policy Is Accelerating Prepaid Card Adoption',
                'content' => 'The Central Bank of Nigeria\'s continued push for a cashless economy has made prepaid cards more relevant than ever. Businesses and individuals alike are moving away from carrying physical cash toward safer, trackable electronic payment methods. Prepaid cards offer a practical bridge for the unbanked and underbanked, giving them access to POS, ATM, and online payment rails without needing a full current or savings account.',
            ],
            [
                'category' => 'Corporate Cards',
                'subject' => 'How Payroll Cards Simplify Salary Payments for Casual Staff',
                'content' => 'Organisations with a high turnover of casual or temporary workers often struggle with the administrative burden of opening bank accounts for every new hire. Payroll prepaid cards solve this by giving staff instant access to their wages the moment they are loaded, with 24-hour ATM withdrawal access nationwide. This reduces payroll processing time and gives workers a safer alternative to cash-in-hand payments.',
            ],
            [
                'category' => 'Corporate Cards',
                'subject' => 'Cutting Petty Cash Headaches With Office Expense Cards',
                'content' => 'Mismanaged petty cash is one of the most common sources of unaccounted expenses in growing businesses. Office expense cards let each department spend within a pre-set limit, with every transaction automatically reflected in a monthly statement. That means no more missing receipts, no more reconciliation guesswork, and far greater visibility into where operational spend is actually going.',
            ],
            [
                'category' => 'Gifting Tips',
                'subject' => 'Group Gifting 101: How to Pool Funds for a Bigger, Better Gift',
                'content' => 'Ever wanted to contribute to a gift that felt out of reach on your own? Group gifting lets multiple people pool smaller contributions into one meaningful present. It strengthens the sense of togetherness among a group of friends, family, or coworkers, and means the final gift can be far more generous than anyone could manage individually.',
            ],
            [
                'category' => 'Company Updates',
                'subject' => 'Wow Card Solutions Expands Nationwide Delivery Coverage',
                'content' => 'We are excited to announce expanded delivery coverage across more states in Nigeria, meaning faster turnaround times for both personalised and standard gift cards. Whether you are in Lagos, Abuja, Port Harcourt or beyond, our logistics network now reaches you with next-day delivery for non-personalised cards and a 3-day turnaround for cards with a custom name printed on them.',
            ],
        ];

        foreach ($posts as $post) {
            $category = Category::where('name', $post['category'])->first();

            if (! $category) {
                continue;
            }

            BlogPost::updateOrCreate(['subject' => $post['subject']], [
                'content' => $post['content'],
                'category_id' => $category->id,
                'image' => 'frontend/images/bg4.jpg',
                'status' => 'active',
            ]);
        }
    }
}
