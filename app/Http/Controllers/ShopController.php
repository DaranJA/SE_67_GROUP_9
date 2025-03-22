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
        $shop = ShopModel::searchShopByAccount($ownerId)->first();
        $ShopIngredients = $shop->ingredients;
        //dd($ShopIngredients);
        return view('shop.manageshop', compact('shop', 'ShopIngredients'));
    }

    

    //test function 
    public function testShopIngredient(){
        $id = 1;
        //$shop = ShopModel::getShop($id);
        $shop = ShopModel::searchShopByAccount($id)->first();

        $ingredients = $shop->ingredients;
        
        foreach($ingredients as $ingredient){
            echo "Type = ".$ingredient->type." Name = ".$ingredient->name." Count = ".$ingredient->pivot->count." / ";
        }
    }

    
}
