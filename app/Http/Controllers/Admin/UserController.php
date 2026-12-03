<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->orderBy('id')->get();

        $inquiryCounts = Inquiry::query()
            ->selectRaw('email, count(*) as total')
            ->groupBy('email')
            ->pluck('total', 'email');

        return view('admin.users.index', compact('users', 'inquiryCounts'));
    }
}
