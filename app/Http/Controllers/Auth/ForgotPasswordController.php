<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
class ForgotPasswordController extends Controller
{
    //Show Link Reqest Form
    public function showLinkRequestForm(){
        return view('backend.auth.forgot-password');
    }
    // Send Reset Link Email
    public function sendResetLinkEmail(Request $request){
     $request->validate([
        'email' => 'required|email|exists:users,email',
     ]);

     $status = Password::sendResetLink(
        $request->only('email')
     );
     
     return $status === Password::RESET_LINK_SENT ? back()->with('success', __($status)) : back()->withErrors(['email' => $status]);

     }
}
