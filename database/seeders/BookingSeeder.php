<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\User;
use App\Models\Destination;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run()
    {
        // بنجيب أول يوزر وأول وجهة عشان نربط بيهم (تأكد إن عندك داتا في الجداول دي)
        $user = User::first();
        $destination = Destination::first();

        if ($user && $destination) {
            Booking::create([
                'user_id' => $user->id,
                'destination_id' => $destination->id,
                'booking_date' => Carbon::now()->addDays(5), // حجز بعد 5 أيام
                'guests_count' => 2,
                'status' => 'pending',
                'notes' => 'محتاجين مرشد سياحي بيتكلم عربي'
            ]);

            Booking::create([
                'user_id' => $user->id,
                'destination_id' => $destination->id,
                'booking_date' => Carbon::now()->addDays(10),
                'guests_count' => 4,
                'status' => 'confirmed',
                'notes' => 'رحلة عائلية'
            ]);
        }
    }
}