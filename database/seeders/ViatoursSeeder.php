<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TourCategory;
use App\Models\Tour;
use App\Models\TourDate;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ViatoursSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
            'role' => 'admin',
            'is_active' => true,
            'phone' => '+1234567890',
        ]);

        // Create Sample Users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '+1234567891',
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '+1234567892',
        ]);

        // Create Tour Categories
        $categories = [
            ['name' => 'Adventure', 'slug' => 'adventure', 'description' => 'Thrilling adventure tours', 'icon' => '🏔️'],
            ['name' => 'Beach', 'slug' => 'beach', 'description' => 'Relaxing beach destinations', 'icon' => '🏖️'],
            ['name' => 'Cultural', 'slug' => 'cultural', 'description' => 'Explore rich cultures', 'icon' => '🏛️'],
            ['name' => 'Wildlife', 'slug' => 'wildlife', 'description' => 'Safari and wildlife tours', 'icon' => '🦁'],
            ['name' => 'Honeymoon', 'slug' => 'honeymoon', 'description' => 'Romantic getaways', 'icon' => '💑'],
            ['name' => 'Family', 'slug' => 'family', 'description' => 'Family-friendly tours', 'icon' => '👨‍👩‍👧‍👦'],
        ];

        foreach ($categories as $category) {
            TourCategory::create($category);
        }

        // Create Sample Tours
        $tours = [
            [
                'category_id' => 1,
                'title' => 'Himalayan Trek Adventure',
                'slug' => 'himalayan-trek-adventure',
                'description' => 'Experience the breathtaking beauty of the Himalayas with our expert guides. This 7-day trek takes you through stunning mountain landscapes, traditional villages, and offers spectacular views of snow-capped peaks.',
                'itinerary' => "Day 1: Arrival and orientation\nDay 2-3: Trek to base camp\nDay 4-5: Summit attempt\nDay 6: Descent\nDay 7: Departure",
                'inclusions' => "Professional guide\nAccommodation\nMeals (breakfast, lunch, dinner)\nTrekking permits\nTransportation",
                'exclusions' => "International flights\nPersonal expenses\nTravel insurance\nTips for guides",
                'location' => 'Nepal',
                'duration_days' => 7,
                'price_per_person' => 1299.00,
                'max_people' => 12,
                'difficulty_level' => 'Challenging',
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.8,
                'total_reviews' => 45,
            ],
            [
                'category_id' => 2,
                'title' => 'Maldives Paradise Escape',
                'slug' => 'maldives-paradise-escape',
                'description' => 'Relax in luxury at pristine beaches with crystal-clear waters. Enjoy water sports, spa treatments, and world-class dining in this tropical paradise.',
                'itinerary' => "Day 1: Arrival and resort check-in\nDay 2-4: Beach activities and water sports\nDay 5: Island hopping\nDay 6: Spa day\nDay 7: Departure",
                'inclusions' => "5-star resort accommodation\nAll meals and drinks\nWater sports equipment\nAirport transfers\nSpa treatment",
                'exclusions' => "International flights\nAlcoholic beverages\nPersonal expenses",
                'location' => 'Maldives',
                'duration_days' => 7,
                'price_per_person' => 2499.00,
                'max_people' => 2,
                'difficulty_level' => 'Easy',
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.9,
                'total_reviews' => 78,
            ],
            [
                'category_id' => 3,
                'title' => 'Ancient Rome Discovery',
                'slug' => 'ancient-rome-discovery',
                'description' => 'Walk through history in the Eternal City. Visit the Colosseum, Vatican City, and countless other historical landmarks with expert historians.',
                'itinerary' => "Day 1: Colosseum and Roman Forum\nDay 2: Vatican Museums and Sistine Chapel\nDay 3: Trevi Fountain and Spanish Steps\nDay 4: Day trip to Pompeii\nDay 5: Free day for exploration",
                'inclusions' => "Hotel accommodation\nBreakfast daily\nGuided tours\nEntrance fees\nTransportation",
                'exclusions' => "Lunch and dinner\nPersonal expenses\nTravel insurance",
                'location' => 'Rome, Italy',
                'duration_days' => 5,
                'price_per_person' => 1599.00,
                'max_people' => 20,
                'difficulty_level' => 'Easy',
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.7,
                'total_reviews' => 92,
            ],
            [
                'category_id' => 4,
                'title' => 'African Safari Experience',
                'slug' => 'african-safari-experience',
                'description' => 'Witness the Big Five in their natural habitat. This unforgettable safari takes you through the best wildlife reserves in Kenya and Tanzania.',
                'itinerary' => "Day 1-2: Masai Mara National Reserve\nDay 3-4: Serengeti National Park\nDay 5-6: Ngorongoro Crater\nDay 7: Return journey",
                'inclusions' => "Safari lodge accommodation\nAll meals\n4x4 safari vehicle\nProfessional guide\nPark fees",
                'exclusions' => "International flights\nVisa fees\nOptional activities\nTips",
                'location' => 'Kenya & Tanzania',
                'duration_days' => 7,
                'price_per_person' => 3299.00,
                'max_people' => 8,
                'difficulty_level' => 'Moderate',
                'is_featured' => true,
                'is_active' => true,
                'rating' => 4.9,
                'total_reviews' => 67,
            ],
            [
                'category_id' => 5,
                'title' => 'Santorini Romantic Getaway',
                'slug' => 'santorini-romantic-getaway',
                'description' => 'Perfect for couples seeking romance. Enjoy stunning sunsets, private dinners, and luxurious accommodations in beautiful Santorini.',
                'itinerary' => "Day 1: Arrival and sunset dinner\nDay 2: Private yacht cruise\nDay 3: Wine tasting tour\nDay 4: Couples spa day\nDay 5: Departure",
                'inclusions' => "Luxury hotel with caldera view\nBreakfast and dinners\nPrivate yacht cruise\nWine tasting\nCouples massage",
                'exclusions' => "Flights\nLunches\nPersonal expenses",
                'location' => 'Santorini, Greece',
                'duration_days' => 5,
                'price_per_person' => 1899.00,
                'max_people' => 2,
                'difficulty_level' => 'Easy',
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.8,
                'total_reviews' => 54,
            ],
            [
                'category_id' => 6,
                'title' => 'Disney World Family Fun',
                'slug' => 'disney-world-family-fun',
                'description' => 'Create magical memories with your family at Walt Disney World. Includes park tickets, character dining, and more!',
                'itinerary' => "Day 1: Magic Kingdom\nDay 2: Epcot\nDay 3: Hollywood Studios\nDay 4: Animal Kingdom\nDay 5: Water parks and shopping",
                'inclusions' => "Hotel near Disney\n5-day park hopper tickets\nCharacter breakfast\nAirport transfers",
                'exclusions' => "Flights\nMeals (except breakfast)\nSouvenirs",
                'location' => 'Orlando, Florida',
                'duration_days' => 5,
                'price_per_person' => 1499.00,
                'max_people' => 6,
                'difficulty_level' => 'Easy',
                'is_featured' => false,
                'is_active' => true,
                'rating' => 4.6,
                'total_reviews' => 123,
            ],
        ];

        foreach ($tours as $tourData) {
            $tour = Tour::create($tourData);

            // Create tour dates
            for ($i = 0; $i < 6; $i++) {
                TourDate::create([
                    'tour_id' => $tour->id,
                    'start_date' => Carbon::now()->addDays(30 + ($i * 14)),
                    'end_date' => Carbon::now()->addDays(30 + ($i * 14) + $tour->duration_days),
                    'available_slots' => $tour->max_people,
                    'booked_slots' => 0,
                    'is_available' => true,
                ]);
            }
        }

        // Create Coupons
        Coupon::create([
            'code' => 'WELCOME10',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 500,
            'max_discount' => 100,
            'usage_limit' => 100,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonths(3),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'SUMMER50',
            'type' => 'flat',
            'value' => 50,
            'min_purchase' => 1000,
            'usage_limit' => 50,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonths(2),
            'is_active' => true,
        ]);

        // Create FAQs
        $faqs = [
            ['question' => 'How do I book a tour?', 'answer' => 'Simply browse our tours, select your preferred date, and complete the booking process with payment.', 'category' => 'Booking', 'order' => 1],
            ['question' => 'What payment methods do you accept?', 'answer' => 'We accept credit cards, debit cards, PayPal, and other major payment methods.', 'category' => 'Payment', 'order' => 2],
            ['question' => 'Can I cancel my booking?', 'answer' => 'Yes, you can cancel your booking. Refund policies vary by tour. Please check the specific tour details.', 'category' => 'Cancellation', 'order' => 3],
            ['question' => 'Do I need travel insurance?', 'answer' => 'While not mandatory, we highly recommend travel insurance for all international trips.', 'category' => 'Travel Info', 'order' => 4],
            ['question' => 'Are meals included?', 'answer' => 'Meal inclusions vary by tour. Please check the specific tour details for what is included.', 'category' => 'Travel Info', 'order' => 5],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }

        // Create Site Settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Viatours', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Explore the World', 'type' => 'text', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@viatours.com', 'type' => 'email', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+1 (555) 123-4567', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'tax_rate', 'value' => '18', 'type' => 'number', 'group' => 'payment'],
            ['key' => 'currency', 'value' => 'USD', 'type' => 'text', 'group' => 'payment'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::create($setting);
        }
    }
}
