<?php

namespace App\Http\Controllers\Customers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    //Show customer list
    public function showCustomersList(){
        $customers = User::where('id','!=', 1)->get();
        return view('backend.customers.customer', compact('customers'));
    }
    // Customer status update(is_approve)
    public function customerStatusUpdate(Request $request){
        $user = User::find($request->id);
        $user->is_approve = $request->is_approve;
        $user->save();
        return response()->json([
        'message' => 'Status updated successfully'
    ]);
    }
    
}
