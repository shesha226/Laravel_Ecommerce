<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Repositories\Interface\CategoryRepositoryInterface;



class CategoryRepository implements CategoryRepositoryInterface
{


    public function all()
    {
        return Category::all();
    }

    public function store(Request $request)
    {
        return Category::create([
            'category' => $request->category,
        ]);
    }
    public function find($id)
    {
        return Category::findOrFail($id);
    }
    public function addCategory(Request $request)
    {
        // Backwards-compatible alias for store to satisfy the interface
        return $this->store($request);
    }

    public function viewCategories() {}

    public function editCategory($id)
    {
        // TODO: Implement editCategory method
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->category = $request->category;
        $category->save();
        return $category;
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return $category;
    }

    public function search($search = null)
    {
        return Category::when($search, function ($query) use ($search) {
            $query->where('category', 'LIKE', "%{$search}%");
        })->get();
    }
}
