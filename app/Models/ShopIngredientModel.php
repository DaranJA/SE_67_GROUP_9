<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopIngredientModel extends Model
{
    use HasFactory;
    protected $table = 'Shop_Ingredient'; // เชื่อมกับตาราง Shop
    protected $primaryKey = 'idShop_Ingredient';
    protected $fillable = ['idIngredeint','idShop','picture','weightperunit','unitname','priceperunit' , 'count','descriptionIngredient']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false; 
    

    // 1-M: ShopIngredient มีหลาย OrderDetail ที่ใช้สินค้านี้
    public function orderDetails()
    {
        return $this->hasMany(OrderDetailModel::class, 'idShop_Ingredient', 'idShop_Ingredient');
    }



public function ingredient()
{
    return $this->belongsTo(IngredientModel::class, 'idIngredient', 'idIngredient');
}


}
