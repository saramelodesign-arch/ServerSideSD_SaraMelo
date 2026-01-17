<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class GiftController extends Controller
{
    // lista todas as prendas
    public function allGifts()
    {
        $gifts = DB::table('gifts')
            ->join('users', 'users.id', '=', 'gifts.user_id')
            ->select(
                'gifts.*',
                'users.name as username'
            )
            ->get();

        return view('gifts.all_gifts', compact('gifts'));
    }

    // ver detalhes de uma prenda
    public function viewGift($id)
    {
        $gift = DB::table('gifts')
            ->join('users', 'users.id', '=', 'gifts.user_id')
            ->select(
                'gifts.*',
                'users.name as username'
            )
            ->where('gifts.id', $id)
            ->first();

        return view('gifts.view_gift', compact('gift'));
    }

    // apagar prenda
    public function deleteGift($id)
    {
        DB::table('gifts')
            ->where('id', $id)
            ->delete();

        return back();
    }
}
