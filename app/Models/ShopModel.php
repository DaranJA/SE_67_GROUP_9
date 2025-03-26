<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class ShopModel extends Model
{
    use HasFactory;
    protected $table = 'Shop'; // เชื่อมกับตาราง Shop
    protected $primaryKey = 'idShop';
    protected $fillable = ['name','logo','pic_idcard','pic_dbd','status','description_status' , 'idAccount', 'idAdmin', 'timeRequest']; // ระบุคอลัมน์ที่แก้ไขได้
    public $timestamps = false; 

    public static function getAllShop() {
        return DB::table('Shop')->get();
    }

    public static function getShop($id){
        return self::find($id);
    }

    
    public static function storeShop($data){
        return self::create($data);
    }

    public static function searchShop($keyword) {
        return DB::select("SELECT * FROM Shop WHERE name like '$keyword' or status like '$keyword'");
    }
    
    public static function searchShopByAccount($keyword) {
        return self::where('status', 'LIKE', 'complete')
                ->Where('idAccount', 'LIKE', "%$keyword%")->get();
    }

    public static function AdminSearchShop($keyword) {
        return self::where('name', 'LIKE', "%$keyword%")
                ->where('status', 'LIKE', "complete")
                ->get();
    }

    public static function searchShopByIngredient($keyword)
    {
        return self::join('Shop_Ingredient', 'Shop.idShop', '=', 'Shop_Ingredient.idShop')
            ->join('Ingredient', 'Ingredient.idIngredeint', '=', 'Shop_Ingredient.idIngredeint')
            ->join('Account', 'Shop.idAccount', '=', 'Account.idAccount')
            ->where('Ingredient.name', 'LIKE', "%{$keyword}%")
            ->select(
                'Shop.*',
                'Ingredient.name as ingredient_name',
                'Shop_Ingredient.picture',
                'Shop_Ingredient.priceperunit',
                'Shop_Ingredient.weightperunit',
                'Shop_Ingredient.unitname',
                'Shop_Ingredient.count',
                'Account.phonenumber'
            )
            ->get();
    }



    public static function updateShop($id, $data)
    {
        $shop = self::find($id);
        if ($shop) {
            $shop->update($data);
            return $shop;
        }
        return null;
    }

    public static function deleteShop($id)
    {
        $shop = self::find($id);
        if ($shop) {
            return $shop->delete();
        }
        return false;    
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(IngredientModel::class, 'Shop_Ingredient', 'idShop', 'idIngredeint')
                    ->withPivot('idShop_Ingredient', 'picture','weightperunit','unitname','priceperunit','count','descriptionIngredient');
    }

    public function accounts()
    {
        return $this->belongsTo(Account::class, 'idAccount', 'idAccount');
    }

}
