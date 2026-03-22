<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\validation\ValidationException;

class LoginController extends Controller
{
public function create()
    {
        return view('auth.login');
    }
    public function store(request $request){
        $credentials = $request->validate(
            [
            'email' => 'required|email',
            'password' => 'required|string',
        ]
        );
        if (!auth()->attempt($credentials)) 
            {
            throw ValidationException::withMessages([
                'email' => 'credentials are incorrect',
            ]);
        }
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
    public function destroy(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
 