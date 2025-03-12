<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ShopModel;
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

    public function myShops()
    {
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        
        $shop = ShopModel::getShop($ownerId);
        return view('', compact('shop'));
    }

    public function getShopIngredient($id){
        $shop = ShopModel::getShop($id);
        $ingredients = $shop->ingredients;

        return view('', compact('sjop'));
    }

    //test function 
    public function testShopIngredient(){
        $id = 1;
        $shop = ShopModel::getShop($id);
        $ingredients = $shop->ingredients;
        
        foreach($ingredients as $ingredient){
            echo "Type = ".$ingredient->type." Name = ".$ingredient->name." Count = ".$ingredient->pivot->count." / ";
        }
    }

    
}
