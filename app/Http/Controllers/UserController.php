<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'country']));

        return back()->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        $recentTransfers = $user->transfers()
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'account_balance' => $user->account_balance,
            'total_transfers' => $user->transfers()->count(),
            'active_transfers' => $user->active_transfers,
            'completed_transfers' => $user->completed_transfers,
            'total_sent' => $user->transfers()->where('status', 'completed')->sum('amount'),
        ];

        return view('users.dashboard', compact('user', 'recentTransfers', 'stats'));
    }
}
