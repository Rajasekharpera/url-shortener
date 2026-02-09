<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\ShortUrl;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user(); // ✅ Intelephense happy

        if ($user->isRole('SuperAdmin')) {
            return view('dashboard.superadmin', [
                'companies' => Company::with(['users', 'shortUrls'])->get(),
                'urls' => collect(), // SuperAdmin must NOT see all short urls
            ]);
        }

        if ($user->isRole('Admin')) {
            return view('dashboard.admin', [
                'urls' => ShortUrl::where('company_id', '!=', $user->company_id)->get(),
                'users' => User::where('company_id', $user->company_id)->get()
            ]);
        }

        if ($user->isRole('Member')) {
            return view('dashboard.member', [
                'urls' => ShortUrl::where('user_id', '!=', $user->id)->get()
            ]);
        }

        return view('dashboard.sales', [
            'urls' => ShortUrl::where('company_id', $user->company_id)->get()
        ]);
    }
}