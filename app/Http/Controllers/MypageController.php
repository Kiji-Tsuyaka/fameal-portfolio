<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MypageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('mypage.index', [
            'user' => $user,
            'spots' => $user->spots()->with('genre')->get(),
            'reviews' => $user->reviews()->with(['spot', 'images'])->latest()->get(),
            'favorites' => $user->favorites()->with('spot.genre')->get(),
        ]);
    }
}