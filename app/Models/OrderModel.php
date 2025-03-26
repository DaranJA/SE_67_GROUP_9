<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{
    use HasFactory;
    protected $table = 'Order_Ingredient'; // เชื่อมกับตาราง Order_Ingredient
    protected $primaryKey = 'idOrder_Ingredient';
    protected $fillable = ['idAccount','idLocation','idCourse','idBook_Studio','Date_Studio','status' , 'description_status', 'Order_Ingredientcol', 'total']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false; 

    // 1-M: OrderIngredient มีหลาย OrderDetail
    public function orderDetails()
    {
        return $this->hasMany(OrderDetailModel::class, 'idOrder_Ingredient', 'idOrder_Ingredient');
    }
}
