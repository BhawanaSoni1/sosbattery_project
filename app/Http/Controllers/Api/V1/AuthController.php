<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller
{
    //Check Mobile Number
    // public function checkMobile(Request $request){

    //     $request->validate([
    //         'mobile_no' => 'required|digits:10',
    //     ]);
    //     $user = User::where('mobile_no', $request->mobile_no)->first();
    //     return response()->json([
    //         'status' => $user ? 'exists' : 'new',
    //         'message' => $user ? 'User exists. Please login.' : 'User not found. Please register.'

    //     ]);

    // }
    // // Login
       public function login(Request $request){
        $request->validate([
            'mobile_no' => 'required|digits:10'
        ]);

        $user = User::firstOrCreate([
            'mobile_no' => $request->mobile_no,
        ]);

        $otp = rand(1000, 9999);
        $user->otp = $otp;
        $user->otp_expires_at = Carbon::now()->addMinutes(1);
        $user->save();

        if($user->mobile_no == $request->mobile_no &&  $user->otp == $request->otp){
            return response()->json([
                'success' => true,
            ]);
        }
        
        $otp = null;
        $user->otp_expires_at = null;
        $user->save();

       }

    // Login - Otp Send
    public function sendLoginOtp(Request $request){
        $request->validate([
            'mobile_no' => 'required|digits:10',
        ]);
        $user = User::where('mobile_no', $request->mobile_no)->first();
        if(!$user){
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }
            //Generate Otp
            $otp = rand(1000, 9999);
            $user->otp = $otp;
            $user->otp_expires_at = now()->addMinutes(1);
            $user->save();
            return response()->json([
                'message' => 'Otp sent successfully'
            ]);
    }
    // Login - Verigy Login Otp
    public function verifyLoginOtp(Request $request){
            $request->validate([
                'mobile_no' => 'required|digits:10',
                'otp' => 'required|digits:4',
            ]);
            $user = User::where('mobile_no', $request->mobile_no)
                        ->where('otp', $request->otp) 
                        ->where('otp_expires_at', '>=', now())
                        ->first();
            if(!$user){
                return response()->json([
                    'message' => 'Invalid or expired otp'
                ], 401);
            }
            //Clear Otp
            $user->otp = null;
            $user->otp_expires_at = null;
            $user->save();

            // JWT token generate
            $token = JWTAuth::fromUser($user);
            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => $user
            ]);

    }  

}
