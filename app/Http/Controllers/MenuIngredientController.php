<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuIngredientModel;
use App\Models\MenuModel;
use App\Models\IngredientModel;

class MenuIngredientController extends Controller
{
    /**
     * แสดงรายการวัตถุดิบของเมนูที่ระบุ
     */
    public function showMenuIngredients($menuId)
    {
        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->back()->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        $ingredients = MenuIngredientModel::getIngredientsByMenu($menuId);
        
        return view('menu.ingredients', compact('menu', 'ingredients'));
    }

    /**
     * แสดงฟอร์มเพิ่มวัตถุดิบให้กับเมนู
     */
    public function createMenuIngredient($menuId)
    {
        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->back()->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        // ดึงวัตถุดิบทั้งหมดที่ยังไม่ได้เพิ่มในเมนูนี้
        $currentIngredients = MenuIngredientModel::getIngredientsByMenu($menuId)->pluck('idIngredeint')->toArray();
        $availableIngredients = IngredientModel::whereNotIn('idIngredeint', $currentIngredients)->get();

        return view('menu.add_ingredient', compact('menu', 'availableIngredients'));
    }

    /**
     * บันทึกการเพิ่มวัตถุดิบให้กับเมนู
     */
    public function storeMenuIngredient(Request $request, $menuId)
    {
        $request->validate([
            'ingredient_id' => 'required|exists:Ingredient,idIngredeint',
        ]);

        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->back()->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        // ตรวจสอบว่าวัตถุดิบนี้ยังไม่ได้เพิ่มในเมนู
        if (MenuIngredientModel::hasIngredient($menuId, $request->ingredient_id)) {
            return redirect()->back()->with('error', 'วัตถุดิบนี้ถูกเพิ่มในเมนูแล้ว');
        }

        MenuIngredientModel::insert([
            'idMenu' => $menuId,
            'idIngredeint' => $request->ingredient_id,
        ]);

        return redirect()->route('menu.ingredients', $menuId)->with('success', 'เพิ่มวัตถุดิบเรียบร้อยแล้ว');
    }

    /**
     * ลบวัตถุดิบออกจากเมนู
     */
    public function deleteMenuIngredient($menuId, $ingredientRelationId)
    {
        $menuIngredient = MenuIngredientModel::get($ingredientRelationId);
        if (!$menuIngredient || $menuIngredient->idMenu != $menuId) {
            return redirect()->back()->with('error', 'ไม่พบข้อมูลความสัมพันธ์ที่ระบุ');
        }

        MenuIngredientModel::remove($ingredientRelationId);

        return redirect()->route('menu.ingredients', $menuId)->with('success', 'ลบวัตถุดิบออกจากเมนูเรียบร้อยแล้ว');
    }
}
