<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function main()
    {
        $allrole = session('allrole', []);

        // if(session(['role' => "shop"])){
        //     return view('st udio.maincourse');
        // }
        // else
        // {
            return view('user.mainshop');
        // }

      
        
      
    }
}
