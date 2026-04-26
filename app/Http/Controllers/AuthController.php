<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Exception;

class AuthController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        try {
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Using bcrypt
                'role' => 'admin', // Default role as requested
            ];

            $this->firebase->registerUser($data);

            return redirect()->route('login')->with('success', 'Usajili umekamilika. Unaweza kuingia sasa.');
        } catch (Exception $e) {
            return back()->with('error', 'Imeshindikana kusajili: ' . $e->getMessage())->withInput();
        }
    }

    public function showLoginForm()
    {
        if (Session::has('firebase_uid')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $user = $this->firebase->authenticateUser($request->email, $request->password);

            // Store in session
            Session::put('firebase_uid', $user['id']);
            Session::put('firebase_name', $user['name']);
            Session::put('firebase_email', $user['email']);
            Session::put('firebase_role', $user['role']);

            return redirect()->route('dashboard');
        } catch (Exception $e) {
            return back()->withErrors(['email' => 'Barua pepe au Nenosiri sio sahihi.'])->withInput();
        }
    }

    public function dashboard()
    {
        if (!Session::has('firebase_uid')) {
            return redirect()->route('login');
        }

        $role = Session::get('firebase_role');
        return view('dashboard', compact('role'));
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
