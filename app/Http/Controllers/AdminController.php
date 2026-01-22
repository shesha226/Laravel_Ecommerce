<?php

namespace App\Http\Controllers;

use App\Repositories\Interface\CategoryRepositoryInterface as InterfaceCategoryRepositoryInterface;
use Illuminate\Http\Request;
use App\Repositories\Interface\CategoryRepositoryInterface;
use App\Repositories\Interface\ProductRepositoryInterface;

class AdminController extends Controller
{
    protected $categoryRepo;
    protected $productRepo;

    // Dependency Injection
    public function __construct(
        CategoryRepositoryInterface $categoryRepo,
        ProductRepositoryInterface $productRepo
    ) {
        $this->categoryRepo = $categoryRepo;
        $this->productRepo  = $productRepo;
    }

    // Dashboard
    public function index()
    {
        return view('admin.dashboard');
    }

    /* ===================== CATEGORY ===================== */

    public function add_category()
    {
        return view('admin.add_category');
    }

    public function postAddCategory(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255',
        ]);

        $this->categoryRepo->store($request);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function view_category(Request $request)
    {
        $categories = $this->categoryRepo->search($request->search);
        return view('admin.view_category', compact('categories'));
    }

    public function edit_category($id)
    {
        $category = $this->categoryRepo->find($id);
        return view('admin.edit_category', compact('category'));
    }

    public function postUpdateCategory(Request $request, $id)
    {
        $request->validate([
            'category' => 'required|string|max:255',
        ]);

        $this->categoryRepo->update($request, $id);

        return redirect()->back()->with('success', 'Category updated successfully!');
    }

    public function delete_category($id)
    {
        $this->categoryRepo->delete($id);
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    /* ===================== PRODUCT ===================== */

    public function add_product()
    {
        $categories = $this->categoryRepo->all();
        return view('admin.add_product', compact('categories'));
    }

    public function postAddProduct(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'product_price' => 'required|numeric',
            'product_quantity' => 'required|integer',
            'category_section' => 'required',
            'product_image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $this->productRepo->store($request);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function view_product()
    {
        $products = $this->productRepo->all();
        return view('admin.view_product', compact('products'));
    }

    public function edit_product($id)
    {
        $product = $this->productRepo->find($id);
        return view('admin.edit_product', compact('product'));
    }

    public function update_Product(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'product_price' => 'required|numeric',
            'product_quantity' => 'required|integer',
        ]);

        $this->productRepo->update($request, $id);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    public function delete_product($id)
    {
        $this->productRepo->delete($id);
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }

    public function search_products(Request $request)
    {
        $products = $this->productRepo->search($request->search);
        return view('admin.view_product', compact('products'));
    }
}
