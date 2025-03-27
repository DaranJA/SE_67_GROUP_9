<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetailModel extends Model
{
    use HasFactory;
    protected $table = 'Order_Detail'; // เชื่อมกับตาราง Order_Ingredient
    protected $primaryKey = 'idOrder_Detail';


    protected $fillable = ['idShop_Ingredient','count','totalPrice','idOrder_Ingredient','pricePerUnit','weightPerUnit','unit','status','description_status','tracking_number','courier_name']; // ระบุคอลัมน์ที่แก้ไขได้

    public $timestamps = false; 

    // M-1: OrderDetail สังกัดอยู่ใน OrderIngredient
    public function orderIngredient()
    {
        return $this->belongsTo(OrderModel::class, 'idOrder_Ingredient', 'idOrder_Ingredient');
    }

    // M-1: OrderDetail เชื่อมกับ ShopIngredient ผ่าน idShop_Ingredient
    public function shopIngredient()
    {
        return $this->belongsTo(ShopIngredientModel::class, 'idShop_Ingredient', 'idShop_Ingredient');
    }
}
