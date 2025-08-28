<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategoryService
{

    public function getAll($perPage = 10){
        return category::orderBy('created_at')->paginate($perPage);
    }

    public function findById($id){
        return Category::findOrFail($id);
    }

    public function createCategory(array $data){
        return DB::transaction(function () use ($data) {
            return Category::create($data);
        });
    }

     public function updateCategory($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $category = Category::findOrFail($id);
            $category->update($data);
            return $category;
        });
    }

    public function deleteCategory($id)
    {
        return DB::transaction(function () use ($id) {
            $category = Category::findOrFail($id);
            $category->delete();
            return true;
        });
    }
}

?>
