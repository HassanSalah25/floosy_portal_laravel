<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدم تجريبي
        User::create([
            'name' => 'أحمد محمد',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'phone' => '+966501234567',
            'country' => 'المملكة العربية السعودية',
            'account_balance' => 10000.00,
            'is_active' => true,
        ]);

        // إنشاء مستخدمين إضافيين للتجربة
        User::create([
            'name' => 'فاطمة علي',
            'email' => 'user1@example.com',
            'password' => Hash::make('password'),
            'phone' => '+966507654321',
            'country' => 'المملكة العربية السعودية',
            'account_balance' => 5000.00,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'محمد عبدالله',
            'email' => 'user2@example.com',
            'password' => Hash::make('password'),
            'phone' => '+966509876543',
            'country' => 'الإمارات العربية المتحدة',
            'account_balance' => 7500.00,
            'is_active' => true,
        ]);
    }
}
