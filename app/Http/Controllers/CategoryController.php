<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        // Ambil semua kategori
        $categories = Category::all();
        return view('category.index', compact('categories'));
    }

    public function show($id)
    {
        // Ambil kategori dan semua course di dalamnya
        $category = Category::findOrFail($id);
        $courses = $category->courses ?? [];
        return view('category.show', compact('category', 'courses'));
    }
}
