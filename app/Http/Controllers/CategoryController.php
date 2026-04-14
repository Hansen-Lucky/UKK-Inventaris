<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('items')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $name = strtolower($request->name);
        $division = strtolower($request->division);


        $check = Category::where('name', $name)
            ->where('division', $division)
            ->first();

        if ($check) {
            return redirect('/admin/categories')
                ->with('error', 'Category dengan nama dan division tersebut sudah ada!');
        }

        Category::create([
            'name' => $name,
            'division' => $division
        ]);

        return redirect('/admin/categories')
            ->with('success', 'Category successfully added');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $name = strtolower($request->name);
        $division = strtolower($request->division);

        $category = Category::findOrFail($id);

        $check = Category::where('name', $name)
            ->where('division', $division)
            ->where('id', '!=', $id)
            ->first();

        if ($check) {
            return redirect('/admin/categories')
                ->with('error', 'A category with that name and division already exists!');
        }

        $category->update([
            'name' => $name,
            'division' => $division
        ]);

        return redirect('/admin/categories')
            ->with('success', 'Category successfully updated');
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();

        return redirect('/admin/categories')
            ->with('success', 'Category successfully deleted');
    }
}