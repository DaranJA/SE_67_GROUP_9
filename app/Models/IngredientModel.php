<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientModel extends Model
{
    protected $table = 'Ingredient';
    protected $primaryKey = 'idIngredeint';
    protected $allowedFields = [
        'name',
        'type'
    ];

    protected $returnType = 'array';
    protected $useAutoIncrement = true;

    public function getAllIngredients()
    {
        return $this->findAll();
    }

    public function getIngredientById($id)
    {
        return $this->find($id);
    }

    public function createIngredient($data)
    {
        return $this->insert($data);
    }

    public function updateIngredient($id, $data)
    {
        return $this->update($id, $data);
    }

    public function deleteIngredient($id)
    {
        return $this->delete($id);
    }

    public function searchIngredients($keyword)
    {
        return $this->like('name', $keyword)->findAll();
    }

    public function getIngredientsByType($type)
    {
        return $this->where('type', $type)->findAll();
    }

    public function getIngredientTypes()
    {
        return [
            'Meat',
            'Fruit/Vegetable',
            'Seasoning', 
            'Seafood',
            'Dairy',
            'Egg',
            'Grain/Flour',
            'Oils/Fats',
            'Processed Foods'
        ];
    }
}
