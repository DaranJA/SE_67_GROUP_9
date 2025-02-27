<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MenuModel extends Model
{
    protected $table = 'Menu';
    protected $primaryKey = 'idMenu';
    protected $allowedFields = ['name', 'description', 'picture', 'idChef'];

    public function getAllMenus() {
        return $this->findAll();
    }

    public function getMenu($id) {
        return $this->find($id);
    }

    public function createMenu($data) {
        return $this->insert($data);
    }

    public function updateMenu($id, $data) {
        return $this->update($id, $data);
    }

    public function deleteMenu($id) {
        return $this->delete($id);
    }

    public function searchMenus($keyword) {
        return $this->like('name', $keyword)
                    ->orLike('description', $keyword)
                    ->findAll();
    }

    public function getMenusByChef($chefId) {
        return $this->where('idChef', $chefId)->findAll();
    }

    public function getPopularMenus() {
        return $this->select('Menu.*, COUNT(Course_Menu.idMenu) as course_count')
                    ->join('Course_Menu', 'Course_Menu.idMenu = Menu.idMenu')
                    ->groupBy('Menu.idMenu')
                    ->orderBy('course_count', 'DESC')
                    ->findAll();
    }

    public function getMenuWithIngredients($menuId) {
        return $this->select('Menu.*, GROUP_CONCAT(Ingredient.name) as ingredients')
                    ->join('Menu_Ingredient', 'Menu_Ingredient.idMenu = Menu.idMenu')
                    ->join('Ingredient', 'Ingredient.idIngredeint = Menu_Ingredient.idIngredeint')
                    ->where('Menu.idMenu', $menuId)
                    ->groupBy('Menu.idMenu')
                    ->first();
    }
}
