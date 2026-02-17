<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BackendController extends Controller
{
    public function dashboard()
    {
        return view('layouts.dashboard');
    }

    public function list()
    {
        $users = User::where('id', '!=', Auth::id())->get();

        return view('admin.users.users', [
            'users' => $users,
        ]);
    }
}
