<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //Show Register Form
    public function showRegisterForm(){
        return view('backend.auth.register');
    }
    // Registration
    public function register(Request $request){
         $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'mobile_no' => 'required',
         ]);
         
         $user = User::create([
            'name' => $request->name ?? null,
            'email' => $request->email ?? null,
            'password' => Hash::make($request->password) ?? null,
            'dob' => $request->dob ?? null,
            'mobile_no' => $request->mobile_no,
         ]);

      //   Auth::login($user);
        return redirect()->route('dashboard');
    }
    // Show login form
    public function showLoginForm(){
        return view('backend.auth.login');
    }
    //Handle login
    public function login(Request $request){
         $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
         ]); 
         $remember = $request->has('remember');
         if(Auth::attempt($credentials, $remember)){
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
         }
         return back()->withErrors([
            'email' => 'Invalid email or password',
         ]);   
    } 
   //  Logout
   public function logout(Request $request){
      Auth::logout();
      $request->session()->regenerateToken();
      return redirect()->route('user.login');
   }
   // Profile
   public function profile(){
      $user = Auth::user();
      return view('backend.profile', compact('user'));
   }
    
}
