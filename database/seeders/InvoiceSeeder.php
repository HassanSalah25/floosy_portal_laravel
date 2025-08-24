<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // إنشاء فواتير معلقة (أقل من 50 ريال)
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(20, 40),
                'currency' => 'SAR',
                'status' => 'suspended',
                'due_date' => Carbon::now()->addDays(rand(1, 7)),
                'description' => 'فاتورة خدمات صغيرة',
                'recipient_name' => 'شركة ' . $user->name,
                'recipient_account' => 'SA' . rand(100000000, 999999999),
                'bank_name' => 'البنك الأهلي السعودي',
                'swift_code' => 'NCBJSARI',
                'iban' => 'SA' . rand(100000000, 999999999),
                'processing_fee' => rand(1, 8),
                'total_amount' => rand(21, 48),
            ]);

            // إنشاء فواتير معلقة أخرى
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(15, 35),
                'currency' => 'SAR',
                'status' => 'suspended',
                'due_date' => Carbon::now()->addDays(rand(1, 7)),
                'description' => 'فاتورة صيانة بسيطة',
                'recipient_name' => 'مركز صيانة ' . $user->name,
                'recipient_account' => 'SA' . rand(100000000, 999999999),
                'bank_name' => 'البنك السعودي الفرنسي',
                'swift_code' => 'BSFRRIAH',
                'processing_fee' => rand(1, 7),
                'total_amount' => rand(16, 42),
            ]);

            // إنشاء فواتير مجدولة (أكبر من 50 ريال)
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(500, 2000),
                'currency' => 'SAR',
                'status' => 'scheduled',
                'due_date' => Carbon::now()->addDays(rand(1, 7)),
                'scheduled_date' => Carbon::now()->addMinutes(rand(5, 15)),
                'description' => 'فاتورة خدمات شهرية',
                'recipient_name' => 'شركة ' . $user->name,
                'recipient_account' => 'SA' . rand(100000000, 999999999),
                'bank_name' => 'البنك الأهلي السعودي',
                'swift_code' => 'NCBJSARI',
                'iban' => 'SA' . rand(100000000, 999999999),
                'processing_fee' => rand(10, 40),
                'total_amount' => rand(510, 2040),
                'next_payment_attempt' => Carbon::now()->addMinutes(rand(15, 25)),
            ]);

            // إنشاء فواتير قيد المعالجة
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(300, 1500),
                'currency' => 'USD',
                'status' => 'processing',
                'due_date' => Carbon::now()->addDays(rand(2, 5)),
                'scheduled_date' => Carbon::now()->subMinutes(rand(5, 10)),
                'description' => 'فاتورة استيراد بضائع',
                'recipient_name' => 'مورد ' . ['أمريكي', 'أوروبي', 'آسيوي'][rand(0, 2)],
                'recipient_account' => 'US' . rand(100000000, 999999999),
                'bank_name' => 'Chase Bank',
                'swift_code' => 'CHASUS33',
                'processing_fee' => rand(6, 30),
                'total_amount' => rand(306, 1530),
                'payment_attempts' => 1,
                'last_payment_attempt' => Carbon::now()->subMinutes(rand(1, 5)),
                'next_payment_attempt' => Carbon::now()->addMinutes(rand(5, 15)),
            ]);

            // إنشاء فواتير متأخرة
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(800, 3000),
                'currency' => 'EUR',
                'status' => 'overdue',
                'due_date' => Carbon::now()->subDays(rand(1, 10)),
                'scheduled_date' => Carbon::now()->subDays(rand(2, 15)),
                'description' => 'فاتورة تأمين سنوي',
                'recipient_name' => 'شركة تأمين ' . ['أوروبية', 'عالمية'][rand(0, 1)],
                'recipient_account' => 'DE' . rand(100000000, 999999999),
                'bank_name' => 'Deutsche Bank',
                'swift_code' => 'DEUTDEFF',
                'processing_fee' => rand(16, 60),
                'total_amount' => rand(816, 3060),
                'payment_attempts' => rand(2, 5),
                'last_payment_attempt' => Carbon::now()->subDays(rand(1, 3)),
            ]);

            // إنشاء فواتير مكتملة
            Invoice::create([
                'user_id' => $user->id,
                'invoice_number' => 'INV' . strtoupper(uniqid()),
                'amount' => rand(200, 1000),
                'currency' => 'SAR',
                'status' => 'completed',
                'due_date' => Carbon::now()->subDays(rand(5, 20)),
                'scheduled_date' => Carbon::now()->subDays(rand(6, 25)),
                'description' => 'فاتورة صيانة دورية',
                'recipient_name' => 'مركز صيانة ' . $user->name,
                'recipient_account' => 'SA' . rand(100000000, 999999999),
                'bank_name' => 'البنك السعودي الفرنسي',
                'swift_code' => 'BSFRRIAH',
                'processing_fee' => rand(4, 20),
                'total_amount' => rand(204, 1020),
                'payment_attempts' => 1,
                'last_payment_attempt' => Carbon::now()->subDays(rand(5, 20)),
            ]);
        }
    }
}
