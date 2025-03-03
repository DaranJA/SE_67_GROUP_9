<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    
    public function main()
    {
        $allrole = session('allrole', []);

        // if(session([' role' => "Studio"])){
            return view('studio.main');
        // }
       

       
        
      
    }
}
