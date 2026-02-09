<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isRole('SuperAdmin')) {
            return [];
        }

        if ($user->isRole('Admin')) {
            return ShortUrl::where('company_id', '!=', $user->company_id)->get();
        }

        if ($user->isRole('Member')) {
            return ShortUrl::where('user_id', '!=', $user->id)->get();
        }

        return ShortUrl::all();
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['Sales', 'Manager'], true)) {
            abort(403, 'You are not allowed to create short URLs.');
        }

        $request->validate([
            'url' => 'required|url'
        ]);

        ShortUrl::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'original_url' => $request->url,
            'short_code' => Str::random(6),
        ]);

        return back();
    }

    public function resolve($code)
    {
        $url = ShortUrl::where('short_code', $code)->firstOrFail();
        return redirect()->away($url->original_url);
    }
}