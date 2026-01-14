<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class ResetPasswordController extends Controller
{
    //Show reset form
    // public function showResetForm(Request $request, $token){
    //     return view('backend.auth.reset-password', [
    //         'token' => $token,
    //         'email' => $request->query('email'),
    //     ]);
    // }

public function showResetForm(Request $request, $token)
{
    $email = $request->query('email');

    // Find token record by email only
    $record = DB::table('password_reset_tokens')
        ->where('email', $email)
        ->first();

    if (!$record || !Hash::check($token, $record->token) || Carbon::parse($record->created_at)->addMinutes(5)->isPast()) {
        return redirect()->route('password.request')
            ->withErrors(['email' => 'This password reset link has expired or has already been used.']);
    }

    return view('backend.auth.reset-password', [
        'token' => $token,
        'email' => $email,
    ]);
}

// Handle password reset
public function reset(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email|exists:users,email',
        'password' => ['required', 'confirmed', PasswordRule::min(8)],
    ]);

    $record = DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->first();

    if (!$record || !Hash::check($request->token, $record->token) || Carbon::parse($record->created_at)->addMinutes(5)->isPast()) {
        return back()->withErrors([
            'email' => 'This password reset link has expired or is invalid.'
        ]);
    }

    // Update password
    $user = User::where('email', $request->email)->first();
    $user->password = Hash::make($request->password);
    $user->setRememberToken(Str::random(60));
    $user->save();

    // Delete **all tokens** for this email
    DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->delete();

    return redirect()->route('user.login')->with('status', 'Your password has been reset successfully.');
}
}
    

