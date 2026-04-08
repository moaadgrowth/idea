<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionsController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'email' => ['required', 'email', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        if (! Auth::attempt($attributes)) {

            return back()
                ->withErrors(['password' => 'We were unable to authenticate with those credentials'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->intended (route('ideas.index'))->with('success', 'You are now logged in');
    }

    public function destroy()
    {
        Auth::logout();

        return to_route('ideas.index')->with('success', 'You are now logged out');
    }
}
