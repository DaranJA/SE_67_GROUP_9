<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoruseController extends Controller
{
    public function main()
    {
        if(session([' role' => "chef"])){
            return view('chef.maincourse');
        }
        else
        {
            return view('user.maincourse');
        }
      
    }
}
