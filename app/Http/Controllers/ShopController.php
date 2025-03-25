<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ShopIngredientModel;
use App\Models\ShopModel;
use App\Models\IngredientModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function main()
    {
        $shops = ShopModel::with(['ingredients', 'accounts'])->get(); // ดึงร้านค้าพร้อมวัตถุดิบ
        return view('user.mainshop', compact('shops'));
    }

    public function myShops()
    {
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        $shop = ShopModel::searchShopByAccount($ownerId)->first();
        $ShopIngredients = $shop->ingredients()->paginate(5);
        //dd($ShopIngredients);
        return view('shop.manageshop', compact('shop', 'ShopIngredients'));
    }

    public function selectShopFirstPage($idShop){
        $shop = ShopModel::getShop($idShop);
        $ShopIngredients = $shop->ingredients()->paginate(6);
        return view('shop.shopfront', compact('shop', 'ShopIngredients'));
    }
    public function selectShopProduct($idShop){
        $shop = ShopModel::getShop($idShop);
        $ShopIngredients = $shop->ingredients()->paginate(15);
        return view('shop.shopfront', compact('shop', 'ShopIngredients'));
    }

    public function editProduct($idShop, $idProduct){
        $productDetail =  ShopModel::where('idShop', $idShop)
                                    ->whereHas('ingredients', function ($query) use ($idProduct) {
                                        $query->where('Shop_Ingredient.idShop_Ingredient', $idProduct); // อ้างอิงชื่อ pivot table ตรงๆ
                                    })
                                    ->with(['ingredients' => function ($query) use ($idProduct) {
                                        $query->where('Shop_Ingredient.idShop_Ingredient', $idProduct)
                                            ->select('Ingredient.*', 'Ingredient.name as ingredient_name'); // ตั้งชื่อ alias
                                    }])
                                    ->select('Shop.*', 'Shop.name as shop_name') // ตั้งชื่อ alias
                                    ->first();

        //dd($productDetail->ingredients);
        return view('shop.productdetail', compact('productDetail'));
    }

    //test function 
    public function testShopIngredient(){
        $id = 1;
        //$shop = ShopModel::getShop($id);
        $shop = ShopModel::searchShopByAccount($id)->first();

        $ingredients = $shop->ingredients;
        //dd($ingredients);
        foreach($ingredients as $ingredient){
            echo "ID = ".$ingredient->pivot->idShop_Ingredient." Type = ".$ingredient->type." Name = ".$ingredient->name." Count = ".$ingredient->pivot->count." / ";
        }
    }

    public function searchShopByIngredient(Request $request)
    {
        try {
            $keyword = $request->input('query');

            if ($keyword) {
                $shops = ShopModel::searchShopByIngredient($keyword);
            } else {
                // แก้ตรงนี้
                $shops = ShopModel::searchShopByIngredient('');
            }

            return response()->json($shops);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); // แสดง error จริง
        }
    }

    public function getAllShopsAjax()
{
    $shops = ShopModel::with(['ingredients', 'accounts'])->get();

    // แปลงข้อมูลให้ง่ายต่อการใช้ฝั่ง JS
    $result = [];

    foreach ($shops as $shop) {
        foreach ($shop->ingredients as $ingredient) {
            $result[] = [
                'idShop' => $shop->idShop,
                'shop_name' => $shop->name,
                'picture' => $ingredient->pivot->picture,
                'ingredient_name' => $ingredient->name,
                'priceperunit' => $ingredient->pivot->priceperunit,
                'weightperunit' => $ingredient->pivot->weightperunit,
                'unitname' => $ingredient->pivot->unitname,
                'count' => $ingredient->pivot->count,
                'phonenumber' => $shop->accounts->phonenumber,
            ];
        }
    }

    return response()->json($result);
}
}
