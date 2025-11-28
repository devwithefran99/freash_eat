<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class Fresheat_Controller extends Controller
{
    function index(){
        return view('Home');
    }
    function about(){
        return view('About');
    }
    function menu(){
        return view('Menu');
    }
    function blog(){
        return view('Blog');
    }
    function contact(){
        return view('Contact');
    }

    function items(){
        return view('backend.Item');
    }

    function single(){
        
        return view('backend.Single_item');
    }
    function pasta(){
        return view('backend.Single_pasta');
    }
    function pizza(){
        return view('backend.Single_Chicken_pizza');
    }
     function noodles(){
        return view('backend.Single_noodles');
    }
}