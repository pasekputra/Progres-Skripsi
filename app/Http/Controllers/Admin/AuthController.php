<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class AuthController extends Controller
{


  public function register()
    {
        return view('admin.auth.register');
    }

    // proses register
//     public function prosesRegister(AdminRegisterRequest $request)
//    {

//     // mengambil data yang sudah divalidasi
//     $data = $request->validates();

//     // membuat data ad



//    }

     public function login()
    {
        return view('admin.auth.login');
    }


    public function prosesLogin(AdminLoginRequest $request)
    {
   $credentials = $request->only('username', 'password');

    if (Auth::guard('admin')->attempt($credentials)) {

        $admin = Auth::guard('admin')->user();

        // buat token baru setiap login
        $admin->token = Str::random(50);
        $admin->save();

        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah'
    ]);
  
}

public function logout()
{
   $admin = Auth::guard('admin')->user();

    if ($admin) {
        $admin->token = null; // hapus token
        $admin->save();
    }

    Auth::guard('admin')->logout();

    return redirect()->route('admin.login');
}

}

