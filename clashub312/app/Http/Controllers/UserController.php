<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{ 
    // display register page
    public function viewRegister()
    {
       return view("auth.register");
    }

     // display login page
    public function viewLogin()
    {
       return view("auth.login");
    }

    // display verify account page
    public function viewVerifyAccount()
    {
       return view("auth.verify-account");
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        // Validate the request
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        // Get the remember me value
        $remember = $request->has('remember');

        // Attempt to authenticate the user
        if (auth()->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Check if email is verified
            if (!auth()->user()->hasVerifiedEmail()) {
                // Keep user logged in but redirect to verification page
                return redirect()->route('verification.notice')->with('message', 'Please verify your email address to continue.');
            }

            // Redirect based on role
            if (auth()->user()->role === 'cr') {
                return redirect()->intended(route('cr.dashboard'));
            } else {
                return redirect()->intended(route('student.dashboard'));
            }
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage of register page
     */
    public function store(Request $request)
    {
        // validate the request
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);
        $role = $request->has('is_cr') ? 'cr' : 'student';

        // store data
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $role;
        $user->save();
        $user->sendEmailVerificationNotification();
        return redirect()->route('verifyAccount')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
