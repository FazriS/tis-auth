<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->input('user');

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'gagal mengambil data user'
            ], 401);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'selamat datang ' . $user->name,
            'data'    => [
                'name'  => $user->name,
                'email' => $user->email
            ]
        ], 200);
    }
}