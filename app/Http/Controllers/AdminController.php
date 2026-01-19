<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }



    public function add_category()
    {
        return view('admin.add_category');
    }

    public function postAddCategory(Request $request)
    {
        // Validate the request data
        $category = new Category();
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function view_category()
    {
        $categories = Category::all();
        return view('admin.view_category', compact('categories'));
    }

    public function delete_category($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function postUpdateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->category = $request->category;
        $category->save();
        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    public function edit_category($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit_category', compact('category'));
    }

    public function add_product()
    {
        $categories = Category::all();
        return view('admin.add_product', compact('categories'));
    }

    public function postAddProduct(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'product_price' => 'required|numeric',
            'product_quantity' => 'required|integer',
            'category_section' => 'required|exists:categories,id',
            'product_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->product_name;
        $product->description = $request->product_description;
        $product->price = $request->product_price;
        $product->quantity = $request->product_quantity;
        $product->product_category = $request->category_section;

        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('productimage'), $imageName);
            $product->image = $imageName;
        }

        $product->save();

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function view_product()
    {
        $products = Product::all();
        return view('admin.view_product', compact('products'));
    }

    public function delete_product($id)
    {
        $product = Product::findOrFail(($id));
        $imagePath = public_path('productimage/' . $product->image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }

    public function edit_product($id)
    {
        $product = Product::findOrFail($id);

        return view('admin.edit_product', compact('product'));
    }

    public function update_Product(Request $request, $id)
    {
        $product = Product::findOrFail(($id));
        $product->name = $request->product_name;
        $product->description = $request->product_description;
        $product->price = $request->product_price;
        $product->quantity = $request->product_quantity;
        $product->product_category = $request->category_section;
        if ($request->hasFile('image')) {
            $image = time() . '.' . $request->image->extension();
            $request->image->move(public_path('productimage'), $image);
            $product->image = $image;
        }
        $product->save();
        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function viewProducts()
    {
        // paginate 10 products per page
        $products = Product::paginate(10);

        // send to view
        return view('admin.view_product', compact('products'));
    }

    public function search_products(Request $request)
    {
        $searchTerm = $request->input('search');
        $products = Product::where('name', 'LIKE', '%' . $searchTerm . '%')
            ->orWhere('description', 'LIKE', '%' . $searchTerm . '%')
            ->get();

        return view('admin.view_product', compact('products'));
    }

    public function viewCategory(Request $request)
    {
        $search = $request->search;

        $categories = Category::where(function ($query) use ($search) {
            if ($search) {
                $query->where('category', 'LIKE', '%' . $search . '%');
            }
        })->get();

        return view('admin.view_category', compact('categories'));
    }
}
