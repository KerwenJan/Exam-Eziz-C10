<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;


class CategoryController extends Controller
{
    public function categoriesIndex() {
        $category=\App\Models\Category::get();

        return view('category.index', compact(['category']));
    }
}

