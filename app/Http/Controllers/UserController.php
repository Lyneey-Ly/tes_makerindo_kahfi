<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User;
use App\Models\Buku;

class UserController extends Controller
{


public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate(); 
    $request->session()->regenerateToken(); 

    return redirect('/'); 
}

public function home()
{
   $books = Buku::all(); 
    
    return view('home', compact('books'));
}

public function register()
{
    return view ('register');
}




public function postregister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $path = null;
       if ($request->hasFile('profile_foto')) {
        $file = $request->file('profile_foto');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('profiles', $fileName, 'public'); 
        $data['profile_foto'] = $fileName; 
    }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'profile_foto' => $path, 
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Silakan login.');
    }








      public function login()
    {
      
        return view('login');
    }
   
    public function postlogin(Request $request)
{
    $cek = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($cek)) {
        $request->session()->regenerate();
        
        $user = Auth::user();

      
        return redirect()->route('home')->with('status', 'Selamat datang, ' . $user->name);
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email'); 

    
}
    
}
