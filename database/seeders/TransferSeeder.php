<?php

namespace Database\Seeders;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransferSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // إنشاء تحويلات مكتملة
            Transfer::create([
                'user_id' => $user->id,
                'amount' => rand(100, 1000),
                'currency' => 'SAR',
                'status' => 'completed',
                'transfer_date' => now()->subDays(rand(1, 30)),
                'reference_number' => 'TRX' . strtoupper(uniqid()),
                'description' => 'تحويل شهري للعائلة',
                'recipient_name' => 'عائلة ' . $user->name,
                'recipient_account' => 'SA' . rand(100000000, 999999999),
                'bank_name' => 'البنك الأهلي السعودي',
                'swift_code' => 'NCBJSARI',
                'iban' => 'SA' . rand(100000000, 999999999),
                'processing_fee' => rand(5, 20),
                'total_amount' => rand(105, 1020),
                'notes' => 'تم إتمام التحويل بنجاح',
            ]);

            // إنشاء تحويلات قيد المعالجة
            Transfer::create([
                'user_id' => $user->id,
                'amount' => rand(200, 1500),
                'currency' => 'USD',
                'status' => 'processing',
                'transfer_date' => now()->addDays(rand(1, 3)),
                'reference_number' => 'TRX' . strtoupper(uniqid()),
                'description' => 'تحويل للدراسة',
                'recipient_name' => 'جامعة ' . ['هارفارد', 'ستانفورد', 'MIT'][rand(0, 2)],
                'recipient_account' => 'US' . rand(100000000, 999999999),
                'bank_name' => 'Chase Bank',
                'swift_code' => 'CHASUS33',
                'processing_fee' => rand(10, 30),
                'total_amount' => rand(210, 1530),
                'notes' => 'تحويل للرسوم الدراسية',
            ]);

            // إنشاء تحويلات قيد الانتظار
            Transfer::create([
                'user_id' => $user->id,
                'amount' => rand(300, 2000),
                'currency' => 'EUR',
                'status' => 'pending',
                'transfer_date' => now()->addDays(rand(2, 5)),
                'reference_number' => 'TRX' . strtoupper(uniqid()),
                'description' => 'تحويل للاستثمار',
                'recipient_name' => 'شركة ' . ['أبل', 'مايكروسوفت', 'جوجل'][rand(0, 2)],
                'recipient_account' => 'DE' . rand(100000000, 999999999),
                'bank_name' => 'Deutsche Bank',
                'swift_code' => 'DEUTDEFF',
                'processing_fee' => rand(15, 40),
                'total_amount' => rand(315, 2040),
                'notes' => 'استثمار في الأسهم',
            ]);
        }
    }
}
