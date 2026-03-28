<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Services\SpringApiService;

class AuthController extends Controller
{
    protected $api;

    public function __construct(SpringApiService $api)
    {
        $this->api = $api;
    }
    // API CALLING LOGIN FUNCTION ------------

    public function showlogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
        
        $response = $this->api->post('/login', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        $data = $response->json();


        if ($response->successful()) {

            $expiry = \Carbon\Carbon::createFromTimestamp($data['expiresAt'] / 1000);
            session([
                'jwt' => $data['token'],
                'user' => $data['username'],
                'jwt_expiry' => $expiry,
            ]);
            return redirect()->route('work.index');
        }

        return back()->withErrors([
            'login' => 'Invalid credentials'
        ]);
    }
    //----------------------------------------

    public function showregister()
    {
        return view('auth.register');
    }


    public function register(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'username' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);


        $response = Http::post(env('SPRING_API_URL') . '/register', [
            'email' => $request->email,
            'username' => $request->username,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            return redirect('/login');
        }

        return redirect('/register')->withErrors([
            'register' => $response->json()['message'] ?? 'Registration failed 
             Email or username may already exist'
        ])->withInput();
    }


    public function logout()
    {
        session()->forget(['jwt', 'jwt_expiry', 'user', 'isAdmin']);
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    }
}
