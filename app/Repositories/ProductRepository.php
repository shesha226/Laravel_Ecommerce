<?php


namespace App\Repositories;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Repositories\Interface\ProductRepositoryInterface;


class ProductRepository implements ProductRepositoryInterface
{
    public function all()
    {
        return Product::all();
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;
        $product->save();

        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('productimage'), $imageName);
            $product->image = $imageName;
        }
        $product->save();
        return $product;
    }

    public function find($id)
    {
        return Product::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->category_id = $request->category_id;

        if ($request->hasFile('product_image')) {
            $image = $request->file('product_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('productimage'), $imageName);
            $product->image = $imageName;
        }
        $product->save();
        return $product;
    }

 public function delete($id)
 {
    $product = Product::findOrFail($id);

        if ($product->image) {
            $imagePath = public_path('productimage/' . $product->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

    $product->delete();
    return $product;
 }

 public function search($search = null)
 {
    return Product::where('name', 'like', '%' . $search . '%')->get();
 }
}