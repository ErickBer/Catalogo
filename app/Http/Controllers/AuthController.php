<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
	public function showLogin()
	{
		return view('auth.login');
	}

	public function login(Request $request)
	{
		$request->validate([
            		'usuario' => 'required',
            		'password' => 'required'
        	]);
		
		 if ($request->usuario === 'admin' && $request->password === '1234') {
            		session(['usuario' => 'admin']);
            		return redirect('admin/productos');
       		 }
		return back()->withErrors(['error' => 'Credenciales incorrectas']);
	}

	public function logout()
	{
		session()->forget('usuario');
		return redirect('/');
	}
	
}