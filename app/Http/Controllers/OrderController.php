<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    function order(){
       return view('auth.order.Order');
    }
    function order_store(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'date' => 'nullable|after_or_equal:today',
            'select' => 'required',
            'qty' => 'required',
            'address' => 'required' 
        ]);

        Order::create($request->all());
        return to_route('home')->with(['msg' => [
            'icon' => 'success',
            'res' => 'Your Order has been placed successfully'
        ]]);
    }
}
