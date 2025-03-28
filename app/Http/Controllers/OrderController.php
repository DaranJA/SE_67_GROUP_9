<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CartModel;
use App\Models\LocationModel;
use App\Models\OrderDetailModel;
use App\Models\OrderModel;
use App\Models\ShopIngredientModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ShopModel; 

class OrderController extends Controller
{
    //
    public function addTocart(Request $request) {
        
        $request->validate([
            'idShop_Ingredient' => 'required|integer|exists:Shop_Ingredient,idShop_Ingredient',
            'quantity' => 'required|integer|min:1' // จำนวนของที่ซื้อ
            
        ]);
        
        $userAccount = auth()->id(); // Id คนสั่ง หรือ คนที่กำลัง login อยู่
        
        // เรียกใช้ฟังก์ชันใน Model
        $cartItem = CartModel::addIngredientToCart($userAccount, $request->idShop_Ingredient, $request->quantity);

        if ($cartItem) {
            return back()->with('success', 'เพิ่มสินค้าลงตะกร้าสำเร็จ!');
        } 
        else {
            return back()->with('error', 'ไม่สามารถเพิ่มสินค้าลงตะกร้าได้!');
        }
    }

    public function checkCart(){
        $userAccount = auth()->id(); // Id คนสั่ง หรือ คนที่กำลัง login อยู่
        
        $cartData = CartModel::getCartWithShop($userAccount);
        return view('shop.cart', compact('cartData'));
    }

    public function viewCheckout()
    {
        $userId = Auth::id(); // หรือ Auth::user()->id;
        $locations = LocationModel::where('idAccount', $userId)->get();
    
        return view('checkout.view', compact('locations'));
    }

    public function store(Request $request)
    {
        $userId = auth()->id();
        $locationId = $request->input('idLocation');
        $cartItemsJson = $request->input('cart_items_json');

        if (!$cartItemsJson) {
            return redirect()->back()->with('error', 'ไม่พบรายการสินค้า');
        }

        $cartItems = json_decode($cartItemsJson, true);
        if (!$cartItems || !is_array($cartItems)) {
            return redirect()->back()->with('error', 'ข้อมูลสินค้าไม่ถูกต้อง');
        }

        $grouped = collect($cartItems)->groupBy('shop_id');

        foreach ($grouped as $shopId => $items) {
            $order = new OrderModel();
            $order->idAccount = $userId;
            $order->idLocation = $locationId;
            $order->idCourse = null;
            $order->idBook_Studio = null;
            $order->Date_Studio = null;
            $order->status = 'pending';
            $order->total = 0;
            $order->save();

            $totalPrice = 0;

            foreach ($items as $item) {
                $ingredient = ShopIngredientModel::find($item['ingredient_id']);
                if (!$ingredient) continue;

                $detail = new OrderDetailModel();
                $detail->idOrder_Ingredient = $order->idOrder_Ingredient;
                $detail->idShop_Ingredient = $ingredient->idShop_Ingredient;
                $detail->count = $item['quantity'];
                $detail->pricePerUnit = $ingredient->priceperunit;
                $detail->weightPerUnit = $ingredient->weightperunit;
                $detail->unit = $ingredient->unitname;
                $detail->totalPrice = $item['quantity'] * $ingredient->priceperunit;
                $detail->status = 'pending';
                $detail->description_status = null;
                $detail->tracking_number = 0;
                $detail->courier_name = '-';
                $detail->save();

                $totalPrice += $detail->totalPrice;
                if ($ingredient->count >= $item['quantity']) {
                    $ingredient->count -= $item['quantity'];
                    $ingredient->save();
                } else {
                    return redirect()->back()->with('error', 'จำนวนสินค้าไม่เพียงพอ');
                }
                
                CartModel::where('idAccount', $userId)
                        ->where('idShop_Ingredient', $item['ingredient_id'])
                        ->where('status', 'Added')
                        ->update(['status' => 'Ordered']);
            }

            $order->total = $totalPrice;
            $order->save();
        }

        return redirect()->back()->with('success', 'ชำระเงินเรียบร้อยแล้ว!');
    }
    public function destroy($id)
    {
        CartModel::removeFromCart($id);
        return redirect()->back()->with('success', 'ลบสินค้าออกจากตะกร้าแล้ว');
    }

    public function confirmReceived($id)
    {
        $order = OrderDetailModel::findOrFail($id);

        if ($order->status === 'shipping') {
            $order->status = 'complete';
            $order->save();
            return back()->with('success', 'ยืนยันการได้รับสินค้าเรียบร้อยแล้ว');
        }

        return back()->with('error', 'ไม่สามารถเปลี่ยนสถานะได้');
    }

    public function deleteByShop($idShop)
    {
        $userId = auth()->id();

        $deleted = CartModel::where('idAccount', $userId)
            ->whereHas('shopIngredient', function ($query) use ($idShop) {
                $query->where('idShop', $idShop);
            })
            ->delete();

        if ($deleted) {
            return back()->with('success', 'ลบสินค้าของร้านนี้ทั้งหมดออกเรียบร้อยแล้ว');
        } else {
            return back()->with('error', 'ไม่สามารถลบสินค้าได้');
        }
    }


}

