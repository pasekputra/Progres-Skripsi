<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdministratorLoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class AuthController extends Controller
{


  public function register()
    {
        return view('administrator.auth.register');
    }

    // proses register
//     public function prosesRegister(AdministratorRegisterRequest $request)
//    {

//     // mengambil data yang sudah divalidasi
//     $data = $request->validates();

//     // membuat data ad



//    }

     public function login()
    {
        return view('administrator.auth.login');
    }


    public function prosesLogin(AdministratorLoginRequest $request)
    {
   $credentials = $request->only('username', 'password');

    if (Auth::guard('administrator')->attempt($credentials)) {

        $administrator = Auth::guard('administrator')->user();

        // buat token baru setiap login
        $administrator->token = Str::random(50);
        $administrator->save();

        return redirect()->route('administrator.dashboard');
    }

    return back()->withErrors([
        'username' => 'Username atau password salah'
    ]);
  
}

public function logout()
{
   $administrator = Auth::guard('administrator')->user();

    if ($administrator) {
        $administrator->token = null; // hapus token
        $administrator->save();
    }

    Auth::guard('administrator')->logout();

    return redirect()->route('administrator.login');
}

}

