<?php

namespace App\Http\Controllers;

use App\Models\Reserve;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    function booking_store(Request $request){
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'guest' => 'required',
            'date' => 'nullable|after_or_equal:today',
            'time' => 'required',
            'detail' => 'required'
        ]);

        Reserve::create($request->all());
        return to_route('home')->with(['msg' => [
            'icon' => 'success',
            'res' => 'Table booking Confirm'
        ]]);
    }
}
