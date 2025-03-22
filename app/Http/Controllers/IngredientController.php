<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IngredientModel;
use App\Models\MenuModel;
use App\Models\MenuIngredientModel;
use Illuminate\Support\Facades\Auth;

class IngredientController extends Controller
{
    /**
     * แสดงรายการวัตถุดิบทั้งหมด
     */
    public function index()
    {
        $ingredients = IngredientModel::getAll();
        return view('ingredient.index', compact('ingredients'));
    }

    /**
     * แสดงฟอร์มสร้างวัตถุดิบใหม่
     */
    public function create()
    {
        return view('ingredient.create');
    }

    /**
     * บันทึกวัตถุดิบใหม่
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
        ]);

        IngredientModel::insert([
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('ingredient.index')->with('success', 'เพิ่มวัตถุดิบเรียบร้อยแล้ว');
    }

    /**
     * แสดงรายละเอียดวัตถุดิบ
     */
    public function show($id)
    {
        $ingredient = IngredientModel::get($id);
        if (!$ingredient) {
            return redirect()->route('ingredient.index')->with('error', 'ไม่พบวัตถุดิบที่ระบุ');
        }
        
        return view('ingredient.show', compact('ingredient'));
    }

    /**
     * แสดงฟอร์มแก้ไขวัตถุดิบ
     */
    public function edit($id)
    {
        $ingredient = IngredientModel::get($id);
        if (!$ingredient) {
            return redirect()->route('ingredient.index')->with('error', 'ไม่พบวัตถุดิบที่ระบุ');
        }
        
        return view('ingredient.edit', compact('ingredient'));
    }

    /**
     * อัปเดตข้อมูลวัตถุดิบ
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
        ]);

        $ingredient = IngredientModel::get($id);
        if (!$ingredient) {
            return redirect()->route('ingredient.index')->with('error', 'ไม่พบวัตถุดิบที่ระบุ');
        }

        IngredientModel::updateIngredient($id, [
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('ingredient.index')->with('success', 'อัปเดตวัตถุดิบเรียบร้อยแล้ว');
    }

    /**
     * ลบวัตถุดิบ
     */
    public function destroy($id)
    {
        $ingredient = IngredientModel::get($id);
        if (!$ingredient) {
            return redirect()->route('ingredient.index')->with('error', 'ไม่พบวัตถุดิบที่ระบุ');
        }

        // ตรวจสอบว่าวัตถุดิบนี้ถูกใช้ในเมนูหรือไม่
        $usedInMenus = MenuIngredientModel::getMenusByIngredient($id);
        if ($usedInMenus->count() > 0) {
            return redirect()->route('ingredient.index')->with('error', 'ไม่สามารถลบวัตถุดิบนี้ได้เนื่องจากถูกใช้ในเมนู');
        }

        IngredientModel::remove($id);
        return redirect()->route('ingredient.index')->with('success', 'ลบวัตถุดิบเรียบร้อยแล้ว');
    }

    /**
     * แสดงรายการวัตถุดิบของเมนูที่ระบุ
     */
    public function showMenuIngredients($menuId)
    {
        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->route('chef.mymenu')->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        $ingredients = MenuIngredientModel::getIngredientsByMenu($menuId);
        $allIngredients = IngredientModel::getAll();
        
        return view('chef.menuIngredients', compact('menu', 'ingredients', 'allIngredients'));
    }

    /**
     * เพิ่มวัตถุดิบให้กับเมนู
     */
    public function addIngredientToMenu(Request $request, $menuId)
    {
        $request->validate([
            'idIngredeint' => 'required|exists:Ingredient,idIngredeint',
            'quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
        ]);

        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->route('chef.mymenu')->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        // ตรวจสอบว่าวัตถุดิบนี้ถูกเพิ่มในเมนูแล้วหรือไม่
        if (MenuIngredientModel::hasIngredient($menuId, $request->idIngredeint)) {
            return redirect()->route('ingredient.menu', $menuId)->with('error', 'วัตถุดิบนี้ถูกเพิ่มในเมนูแล้ว');
        }

        MenuIngredientModel::insert([
            'idMenu' => $menuId,
            'idIngredeint' => $request->idIngredeint,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
        ]);

        return redirect()->route('ingredient.menu', $menuId)->with('success', 'เพิ่มวัตถุดิบเรียบร้อยแล้ว');
    }

    /**
     * ลบวัตถุดิบออกจากเมนู
     */
    public function removeIngredientFromMenu($menuId, $relationId)
    {
        $menu = MenuModel::get($menuId);
        if (!$menu) {
            return redirect()->route('chef.mymenu')->with('error', 'ไม่พบเมนูที่ระบุ');
        }

        $relation = MenuIngredientModel::get($relationId);
        if (!$relation || $relation->idMenu != $menuId) {
            return redirect()->route('ingredient.menu', $menuId)->with('error', 'ไม่พบความสัมพันธ์ระหว่างเมนูและวัตถุดิบที่ระบุ');
        }

        MenuIngredientModel::remove($relationId);
        return redirect()->route('ingredient.menu', $menuId)->with('success', 'ลบวัตถุดิบออกจากเมนูเรียบร้อยแล้ว');
    }
}
