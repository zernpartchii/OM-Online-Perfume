<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrdersSeeder extends Seeder
{
    // run this command php artisan db:seed --class=OrdersSeeder
    public function run()
    {
        // Add sample data for the years 2021 to 2023
        for ($year = 2021; $year <= 2023; $year++) {
            for ($month = 1; $month <= 12; $month++) {
                // Generate a random number of orders for each month
                $numOrders = rand(50, 100);

                // Generate random dates within the month and year
                $startDate = Carbon::create($year, $month, 1);
                $endDate = $startDate->copy()->endOfMonth();

                // Get existing user IDs from the users table
                $userIds = DB::table('users')->pluck('id')->toArray();

                for ($i = 0; $i < $numOrders; $i++) {
                    // Generate random values for the order
                    $userId = $userIds[array_rand($userIds)]; // Randomly select an existing user ID
                    $name = 'Customer ' . $userId;
                    $email = 'customer' . $userId . '@example.com';
                    $phone = '1234567890';
                    $address = 'Sample Address';
                    $totalItems = rand(1, 10);
                    $totalPrice = rand(100, 1000);
                    $paymentMethod = 'Cash';
                    $status = 'completed';

                    // Generate a random date within the month and year
                    $createdAt = Carbon::instance($startDate)->addDays(rand(0, $endDate->diffInDays($startDate)));

                    // Insert the order into the database
                    DB::table('orders')->insert([
                        'user_id' => $userId,
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'address' => $address,
                        'total_items' => $totalItems,
                        'total_price' => $totalPrice,
                        'payment_method' => $paymentMethod,
                        'status' => $status,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }
    }
}
