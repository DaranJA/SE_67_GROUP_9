<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderDetailModel;
use App\Models\OrderModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    //
    public function addTocart(Request $request) {
        
        $request->validate([
            'ingredient_id' => 'required|integer|exists:ingredients,idIngredeint',
            'ingredient_name' => 'required|string|max:255',
            'idShop_Ingredient' => 'required|integer|exists:Shop_Ingredient,idShop_Ingredient',
            'priceperunit' => 'required|numeric|min:0',
            'unitname' => 'required|string|max:50',
            'shop_id' => 'required|integer|exists:shops,idShop',
            'shop_name' => 'required|string|max:255',
            'weightperunit' => 'required|numeric|min:0',
            'descriptionIngredient' => 'nullable|string|max:500',
            'count' => 'required|integer|min:1', // จำนวนของในร้าน
            'quantity' => 'required|integer|min:1' // จำนวนของที่ซื้อ
        ]);
        $userAccount = auth()->id(); // Id คนสั่ง หรือ คนที่กำลัง login อยู่
        DB::beginTransaction();
        try {
            // ✅ 1. ค้นหา Order ปัจจุบันของผู้ใช้ (ที่ยังไม่ได้จ่ายเงิน)
            $order = OrderModel::where('idAccount ', $userAccount)
                          ->where('status', 'pending')
                          ->first();
    
            // ถ้ายังไม่มี Order ให้สร้างใหม่
            if (!$order) {
                $order = OrderModel::create([
                    'idAccount' => $userAccount,
                    'status' => 'pending',
                    'total_price' => 0
                ]);
            }
    
            // ✅ 2. ตรวจสอบว่าสินค้านี้มีในตะกร้าแล้วหรือยัง
            $orderIngredient = OrderDetailModel::where('idOrder_Ingredient', $order->idOrder_Ingredient)
                                              ->where('idShop_Ingredient', $request->idShop_Ingredient)
                                              ->first();
    
            // รอทำต่อโว้ยยยยยย วิชา หัว ***

            if ($orderIngredient) {
                // ถ้ามีสินค้าอยู่แล้ว ให้อัปเดตจำนวน
                $orderIngredient->count += $request->quantity;
                $orderIngredient->save();
            } else {
                // ถ้ายังไม่มี ให้เพิ่มใหม่
                $orderIngredient = OrderDetailModel::create([
                    'idOrder' => $order->idOrder,
                    'idShop_Ingredient' => $request->idShop_Ingredient,
                    'quantity' => $request->quantity
                ]);
            }
    
            // ✅ 3. อัปเดตราคาสินค้าทั้งหมดของตะกร้า
            $order->total_price += ($request->quantity * $request->price);
            $order->save();
    
            DB::commit();
            return redirect()->back()->with('success', 'เพิ่มสินค้าลงตะกร้าเรียบร้อย!');
        } 
        catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาด: ' . $e->getMessage());
        }
    }
}
