<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\IngredientModel;
use App\Models\OrderDetailModel;
use App\Models\ShopIngredientModel;
use App\Models\ShopModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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
        $ShopIngredients = $shop->ingredients()->inRandomOrder()->paginate(6);
        return view('shop.shopfront', compact('shop', 'ShopIngredients'));
    }
    public function selectShopProduct($idShop){
        $shop = ShopModel::getShop($idShop);
        $ShopIngredients = $shop->ingredients()->paginate(9);
        return view('shop.shopfront', compact('shop', 'ShopIngredients'));
    }

    public function addProduct(){
        $ingredients  = IngredientModel::getAll();
        return view('shop.addproduct', compact('ingredients'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'ingredient_name' => 'required|string|max:255',
            'type' => 'required|string',
            'priceperunit' => 'required|numeric',
            'weightperunit' => 'required|numeric',
            'unitname' => 'required|string',
            'count' => 'required|numeric',
            'picture' => 'nullable|mimetypes:image/*|max:2048',
            'description' => 'nullable|string|max:255',
        ]);
    
        // ค้นหาหรือสร้างวัตถุดิบใหม่
        $ingredient = IngredientModel::firstOrCreate(
            ['name' => $request->ingredient_name],
            ['type' => $request->type] // ใช้ประเภทสินค้าจาก select
        );
    
        // ดึงร้านค้า
        $ownerId = auth()->id(); // ดึง ID เจ้าของ (ถ้าใช้ Authentication)
        $shop = ShopModel::searchShopByAccount($ownerId)->first();

        // ถ้ามีการอัปโหลดรูปภาพ
        $imagePath = null;
        if ($request->hasFile('picture')) {
            // รับไฟล์จากฟอร์ม
            $file = $request->file('picture');
            
            // ตั้งชื่อไฟล์ใหม่ด้วยเวลา (หรือใช้ชื่อที่ต้องการ)
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // เก็บไฟล์ใน storage/uploads/pic_ingr/{filename}
            $imagePath = $file->storeAs('uploads/pic_ingr', $filename, 'public');
        }
        // เพิ่มข้อมูลลงใน Pivot Table (Shop_Ingredient)
        $shop->ingredients()->attach($ingredient->idIngredeint, [
            'weightperunit' => $request->weightperunit,
            'unitname' => $request->unitname,
            'priceperunit' => $request->priceperunit,
            'count' => $request->count,
            'picture' => $imagePath,
            'descriptionIngredient' => $request->description,
        ]);
    
        return redirect()->route('shop.manageshop')->with('success', 'เพิ่มสินค้าเรียบร้อยแล้ว!');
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

    public function updateProduct(Request $request) {
        $request->validate([
            'idShop' => 'required|integer|exists:Shop,idShop',
            'idShop_Ingredient' => 'required|integer|exists:Shop_Ingredient,idShop_Ingredient',
            'priceperunit' => 'required|numeric',
            'weightperunit' => 'required|numeric',
            'unitname' => 'required|string',
            'count' => 'required|numeric',
            'picture' => 'nullable|mimetypes:image/*|max:2048',
            'description' => 'nullable|string|max:255',
        ]);
    
        $ingredient = ShopIngredientModel::findOrFail($request->idShop_Ingredient);
    
        // 1. ลบรูปเก่าออกจาก storage ถ้ามี
        if ($request->hasFile('picture')) {
            // ลบของเก่า
            if ($ingredient->picture && Storage::disk('public')->exists($ingredient->picture)) {
                Storage::disk('public')->delete($ingredient->picture);
            }
        }
        // 2. อัปโหลดรูปใหม่ (ถ้ามี)
        $imagePath = $ingredient->picture; // เก็บ path เดิมไว้ก่อน
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $filename = time() . '' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/pic_ingr', $filename, 'public'); // => storage/app/public/uploads/pic_ingr/...
            $imagePath = $path; // บันทึก path ใหม่
        }
    
        // 3. อัปเดตข้อมูลในตาราง shop_ingredient
        $ingredient->update([
            'priceperunit' => $request->priceperunit,
            'weightperunit' => $request->weightperunit,
            'unitname' => $request->unitname,
            'count' => $request->count,
            'descriptionIngredient' => $request->description,
            'picture' => $imagePath,
        ]);
    
        return redirect()->route('shop.manageshop')->with('success', 'แก้ไขสินค้าเรียบร้อยแล้ว!');
    }

    public function destroyProduct($idProduct)
    {
        try {
            $ingredient = ShopIngredientModel::findOrFail($idProduct);
    
            // ลบรูปเก่าถ้ามี
            if ($ingredient->picture && Storage::disk('public')->exists($ingredient->picture)) {
                Storage::disk('public')->delete($ingredient->picture);
            }
    
            $ingredient->delete();
    
            return redirect()->route('shop.manageshop')->with('success', 'ลบสินค้าสำเร็จแล้ว');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('shop.manageshop')->with('error', 'ไม่พบสินค้าที่ต้องการลบ');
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
                    'idShop_Ingredient' => $ingredient->pivot->idShop_Ingredient,
                    'picture' => $ingredient->pivot->picture,
                    'ingredient_name' => $ingredient->name,
                    'priceperunit' => $ingredient->pivot->priceperunit,
                    'weightperunit' => $ingredient->pivot->weightperunit,
                    'unitname' => $ingredient->pivot->unitname,
                    'count' => $ingredient->pivot->count,
                    'description' => $ingredient->pivot->descriptionIngredient,
                ];
            }
        }
        
        return response()->json($result);
    }

    public function shopOrderHistory() {
        $user = Auth::user();

        $orderHistory = DB::table('Order_Detail') // หรือใช้ OrderDetailModel::query()
            ->join('Order_Ingredient', 'Order_Ingredient.idOrder_Ingredient', '=', 'Order_Detail.idOrder_Ingredient')
            ->join('Shop_Ingredient', 'Shop_Ingredient.idShop_Ingredient', '=', 'Order_Detail.idShop_Ingredient')
            ->join('Ingredient', 'Ingredient.idIngredeint', '=', 'Shop_Ingredient.idIngredeint')
            ->join('Shop', 'Shop.idShop', '=', 'Shop_Ingredient.idShop')
            ->join('Account', 'Account.idAccount', '=', 'Order_Ingredient.idAccount')
            ->where('Account.idAccount', $user->idAccount)
            ->select(
                'Order_Detail.*',
                'Shop_Ingredient.*',
                'Ingredient.name as ingredient_name',
                'Shop.name as shop_name',
                'Order_Detail.status as order_status',
                'Order_Detail.count as order_count',
                'Order_Detail.courier_name as order_courier_name',
                'Order_Detail.idOrder_Detail as idOrder_Detail',
            )
            ->get();
        
        return view('shop.orderhistory', compact('orderHistory'));
        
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

    public function order()
    {
        $accountId = Auth::id();

        // 1. ดึงร้านค้าที่ผ่านการยืนยันแล้ว
        $shop = ShopModel::where('idAccount', $accountId)
                    ->where('status', 'complete')
                    ->first();

        if (!$shop) {
            return back()->with('error', 'บัญชีนี้ยังไม่มีร้านค้าที่ผ่านการยืนยัน');
        }

        // 2. ดึง idShop_Ingredient ที่เป็นของร้านนี้
        $shopIngredientIds = ShopIngredientModel::where('idShop', $shop->idShop)
                            ->pluck('idShop_Ingredient');
                            

        // 3. ดึงข้อมูลคำสั่งซื้อที่เกี่ยวกับวัตถุดิบของร้านเรา
        $orderDetails = DB::table('Order_Detail')
        ->join('Order_Ingredient', 'Order_Detail.idOrder_Ingredient', '=', 'Order_Ingredient.idOrder_Ingredient')
        ->join('Account', 'Order_Ingredient.idAccount', '=', 'Account.idAccount')
        ->join('Shop_Ingredient', 'Order_Detail.idShop_Ingredient', '=', 'Shop_Ingredient.idShop_Ingredient')
        ->join('Ingredient', 'Shop_Ingredient.idIngredeint', '=', 'Ingredient.idIngredeint')
        ->where('Shop_Ingredient.idShop', '=', $shop->idShop)
        ->select(
            'Order_Detail.*',
            'Ingredient.name as ingredient_name',
            'Shop_Ingredient.unitname',
            'Account.username as acc_name'
        )
        ->get();
    
        

       
        return view('shop.ckeckoder', compact('orderDetails'));
    }

    public function updateStatus(Request $request)
    {
        $order = OrderDetailModel::find($request->idOrder_Detail);

        if (!$order) {
            return back()->with('error', 'ไม่พบคำสั่งซื้อ');
        }

        $actionType = $request->action_type;

        switch ($actionType) {
            case 'confirm':
                $order->status = 'confirm';
                $order->description_status = null;
                break;

            case 'decline':
                $order->status = 'decline';
                $order->description_status = $request->description ?? null;
                break;

            case 'complete':
                $order->status = 'complete';
                $order->description_status = null;
                break;

            default:
                return back()->with('error', 'การกระทำไม่ถูกต้อง');
        }

        $order->save();

        return back()->with('success', 'อัปเดตสถานะเรียบร้อยแล้ว');
    }


public function updateShipping(Request $request)
{
   
    $order = OrderDetailModel::find($request->idOrder_Detail);

    // "idOrder_Detail" => "2"
    // "tracking_number" => "1234213"
    // "courier_name" => "adsfsadf"

    if (!$order) {
        return back()->with('error', 'ไม่พบคำสั่งซื้อที่ต้องการอัปเดต');
    }
  
    // กรณีปฏิเสธ
   
        $order->status = 'shipping';
        $order->tracking_number = $request->tracking_number;
        $order->courier_name = $request->courier_name;
        
    
  
    $order->save();

    return back()->with('success', 'อัปเดตคำสั่งซื้อเรียบร้อยแล้ว');
}

public function updateComplete(Request $request) {
    $orderDetail = OrderDetailModel::findOrFail($request->idOrder_Detail);
    $orderDetail->status = 'complete';
    $orderDetail->description_status = null;
    $orderDetail->save();

    return back()->with('success', 'อัปเดตสถานะเป็นเสร็จสมบูรณ์แล้ว');
}



}
