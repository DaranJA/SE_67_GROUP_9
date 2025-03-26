<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartModel extends Model
{
    use HasFactory;
    protected $table = 'Cart'; // เชื่อมกับตาราง Cart
    protected $primaryKey = 'idCart';
    protected $fillable = ['idAccount','idShop_Ingredient','quantity','status']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false;

    // 🔹 เชื่อมกับ Shop_Ingredient (สินค้าในร้าน)
    public function shopIngredient()
    {
        return $this->belongsTo(ShopIngredientModel::class, 'idShop_Ingredient', 'idShop_Ingredient');
    }
    // 🔹 เชื่อมกับ Shop ผ่าน Shop_Ingredient
    public function shop()
    {
        return $this->hasOneThrough(
            ShopModel::class,        // ปลายทาง (ตาราง shop)
            ShopIngredientModel::class, // ตารางกลาง (shop_ingredient)
            'idShop_Ingredient', // FK ใน shop_ingredient ที่ชี้ไปที่ cart
            'idShop',          // FK ใน shop ที่ชี้ไปที่ shop_ingredient
            'idShop_Ingredient', // FK ใน cart ที่ชี้ไปที่ shop_ingredient
            'idShop'           // Primary key ของ shop
        );
    }


    // 🔹 ความสัมพันธ์กับ Ingredient ผ่าน Shop_Ingredient
    public function ingredient()
    {
        return $this->hasOneThrough(
            IngredientModel::class, // ปลายทาง (ตาราง Ingredient)
            ShopIngredientModel::class, // ตารางกลาง (shop_ingredient)
            'idShop_Ingredient', // FK ใน ShopIngredient ที่ชี้ไปที่ Cart
            'idIngredeint',      // FK ใน Ingredient ที่ชี้ไปที่ ShopIngredient
            'idShop_Ingredient', // FK ใน Cart ที่ชี้ไปที่ ShopIngredient
            'idIngredeint'       // PK ของ Ingredient
        );
    }




    // 📌 ดึงข้อมูลตะกร้าของผู้ใช้
    public static function getCartByUser($idAccount)
    {
        return self::where('idAccount', $idAccount)->get();
    }

    // 📌 เพิ่มสินค้าลงตะกร้า
    public static function addIngredientToCart($idAccount, $idShopIngredient, $quantity)
    {

        // ตรวจสอบว่า `idAccount` และ `idShop_Ingredient` มีอยู่ในตะกร้าหรือไม่
        $cartItem = self::where('idAccount', $idAccount)
                        ->where('idShop_Ingredient', $idShopIngredient)
                        ->first();  // หาแค่รายการเดียว

        // ถ้ามีรายการในตะกร้าแล้ว
        if ($cartItem) {
            // ถ้าสถานะเป็น "Added" ให้เพิ่ม quantity
            if ($cartItem->status === 'Added') {
                $cartItem->quantity += $quantity; // เพิ่มจำนวนสินค้า
                $cartItem->save(); // บันทึกการเปลี่ยนแปลง
                return $cartItem;
            }

            // ถ้าสถานะเป็น "Ordered" ให้สร้างรายการใหม่
            if ($cartItem->status === 'Ordered') {
                return self::create([
                    'idAccount' => $idAccount,
                    'idShop_Ingredient' => $idShopIngredient,
                    'quantity' => $quantity,
                    'status' => 'Added',  // สถานะเป็น "Added" ตอนเพิ่มใหม่
                ]);
            }
        } else {
            // ถ้ายังไม่มีรายการในตะกร้า, ทำการสร้างรายการใหม่
            return self::create([
                'idAccount' => $idAccount,
                'idShop_Ingredient' => $idShopIngredient,
                'quantity' => $quantity,
                'status' => 'Added', // สถานะเป็น "Added"
            ]);
        }
    }

    // 📌 อัปเดตจำนวนสินค้าในตะกร้า
    public static function updateCart($idCart, $quantity, $status)
    {
        $cart = self::find($idCart);
        if ($cart) {
            $cart->quantity = $quantity;
            $cart->status = $status;
            $cart->save();
            return $cart;
        }
        return null;
    }

    // 📌 ลบสินค้าจากตะกร้า
    public static function removeFromCart($idCart)
    {
        return self::destroy($idCart);
    }

    // 📌 ล้างตะกร้าของผู้ใช้ทั้งหมด
    public static function clearCart($idAccount)
    {
        return self::where('idAccount', $idAccount)->delete();
    }

    // ✅ ฟังก์ชันดึงข้อมูลตะกร้าพร้อมร้านค้า
    public static function getCartWithShop($idAccount)
    {
        return self::with(['shopIngredient', 'shop', 'ingredient'])
            ->where('idAccount', $idAccount)
            ->where('status', 'Added')
            ->get();
    }
}
