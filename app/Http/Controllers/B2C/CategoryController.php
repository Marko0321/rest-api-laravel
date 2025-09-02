<?php

namespace App\Http\Controllers\B2C;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function tree()
    {
        return Category::with('children')->whereNull('parent_id')->get();
    }


    public function products($id)
    {
        $category = Category::findOrFail($id);
        return $category->products;
    }

    public function children($id)
    {
        $category = Category::with('children')->find($id);

        if (!$category) {
            return response()->json(['error' => 'Kategorija nije pronađena'], 404);
        }

        return $category->children;
    }
}

