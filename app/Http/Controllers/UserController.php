<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index', ['users' => User::all()]);
    }

    public function store(Request $request)
    {
        User::create($request->validate([
            'name'     => ['required', 'max:100'],
            'email'    => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
            'role'     => ['required', 'in:admin,staff,pimpinan'],
        ]));
        return back()->with('sukses', 'Akun dibuat.');
    }
}