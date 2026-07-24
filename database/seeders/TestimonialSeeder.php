<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        File::ensureDirectoryExists(public_path('uploads/testimonials'));

        $placeholder = public_path('frontend/images/resource/author-thumb-1.jpg');
        $destination = public_path('uploads/testimonials/author-thumb-1.jpg');

        if (File::exists($placeholder) && ! File::exists($destination)) {
            File::copy($placeholder, $destination);
        }

        $image = File::exists($destination) ? 'uploads/testimonials/author-thumb-1.jpg' : '';

        $testimonials = [
            [
                'name' => 'Adaeze Okafor',
                'title' => 'HR Manager, Coscharis Group',
                'content' => 'Switching our staff incentive program to Wow Card gift cards has been a game changer. Our team actually looks forward to the reward now because they get to choose exactly what they want.',
            ],
            [
                'name' => 'Emeka Nwosu',
                'title' => 'Operations Lead, Swift Networks',
                'content' => 'The office expense cards cut our petty cash reconciliation time in half. Every transaction shows up on the monthly statement, so there is no more chasing down missing receipts.',
            ],
            [
                'name' => 'Funmilayo Adeyemi',
                'title' => 'Customer',
                'content' => "I ordered a personalised gift card for my sister's birthday and it arrived beautifully packaged in three days, exactly as promised. She loved being able to pick her own gift.",
            ],
            [
                'name' => 'Tunde Bakare',
                'title' => 'Fleet Manager, Coscharis Group',
                'content' => 'Our drivers no longer handle cash for fuel purchases. The fuel card gives us full visibility into fleet spend and has virtually eliminated petty theft.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(['name' => $testimonial['name']], [
                'title' => $testimonial['title'],
                'content' => $testimonial['content'],
                'image' => $image,
                'status' => 'active',
            ]);
        }
    }
}
