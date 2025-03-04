<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    
    public function index()
    {
        // if(session(['role' => "chef"])){
        //     return view('chef.profile');
        // }
        // else
        // {
            return view('user.profile');
        // }
      
    }
    public function formchef()
    {
        // if(session(['role' => "chef"])){
        //     return view('chef.profile');
        // }
        // else
        // {
            return view('user.formchef');
        // }
      
    }

    public function formshop()
    {
        // if(session(['role' => "chef"])){
        //     return view('chef.profile');
        // }
        // else
        // {
            return view('user.formshop');
        // }
      
    }
}
