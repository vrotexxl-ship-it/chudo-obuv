<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'surname'    => ['required', 'string', 'max:255'],
            'name'       => ['required', 'string', 'max:255'],
            'patronymic' => ['nullable', 'string', 'max:255'],
        ]);
        auth()->user()->update($data);
        return back()->with('success', 'Данные обновлены');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        if (!Hash::check($data['current_password'], auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Текущий пароль неверен']);
        }
        auth()->user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('success', 'Пароль изменён');
    }
}