<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blood;
use Carbon\Carbon;

class BloodSeeder extends Seeder
{
    public function run()
    {
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $statuses = ['available', 'used', 'expired'];
        
        $donors = [
            'Ahmad Rizki', 'Siti Nurhaliza', 'Budi Santoso', 'Maya Sari',
            'Doni Pratama', 'Rina Wati', 'Eko Susanto', 'Dewi Kartika',
            'Rudi Hartono', 'Lina Marlina', 'Arief Rahman', 'Tuti Herawati'
        ];

        for ($i = 0; $i < 50; $i++) {
            $donationDate = Carbon::now()->subDays(rand(1, 60));
            $expiryDate = $donationDate->copy()->addDays(35);
            
            // Tentukan status berdasarkan tanggal
            $status = 'available';
            if ($expiryDate->isPast()) {
                $status = 'expired';
            } elseif (rand(1, 10) <= 2) { // 20% chance used
                $status = 'used';
            }

            Blood::create([
                'donor_name' => $donors[array_rand($donors)],
                'blood_type' => $bloodTypes[array_rand($bloodTypes)],
                'quantity' => rand(20, 50) * 10, // 200-500ml
                'donation_date' => $donationDate,
                'expiry_date' => $expiryDate,
                'status' => $status,
                'created_at' => $donationDate,
                'updated_at' => $donationDate
            ]);
        }
    }
}