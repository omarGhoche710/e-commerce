<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function users() {
        $users = User::role('user')->latest()->paginate(10);
        return view('backend.users.index', ['users' => $users]);
    }
}
