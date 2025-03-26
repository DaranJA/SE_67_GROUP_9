<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class IngredientModel extends Model
{
    protected $table = 'Ingredient';
    protected $primaryKey = 'idIngredeint';
    public $timestamps = false;

    protected $fillable = ['name', 'type'];

    public static function getAll() {
        return DB::table('Ingredient')->get();
    }

    public static function get($id) {
        return DB::table('Ingredient')->where('idIngredeint', $id)->first();
    }

    public static function insert($data) {
        return DB::table('Ingredient')->insertGetId($data);
    }

    public static function updateIngredient($id, $data) {
        return DB::table('Ingredient')->where('idIngredeint', $id)->update($data);
    }

    public static function search($keyword) {
        return DB::table('Ingredient')
            ->where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('type', 'LIKE', "%{$keyword}%")
            ->get();
    }

    public static function remove($id) {
        return DB::table('Ingredient')->where('idIngredeint', $id)->delete();
    }

    public static function getByType($type) {
        return DB::table('Ingredient')->where('type', $type)->get();
    }

    public function shops(): BelongsToMany
    {
        return $this->belongsToMany(ShopModel::class, 'Shop_Ingredient', 'idShop', 'idIngredeint')
                    ->withPivot('idShop_Ingredient', 'picture','weightperunit','unitname','priceperunit','count','descriptionIngredient');
    }
}
