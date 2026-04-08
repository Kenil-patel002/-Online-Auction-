<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();

    // 🔎 Search by name
    if($request->name){
        $query->where('name', 'like', '%'.$request->name.'%');
    }

    // 🏙 Filter by city
    if($request->city){
        $query->where('city', $request->city);
    }

    // 📅 Filter by model year
    if($request->model_year){
        $query->where('model_year', $request->model_year);
    }

    $products = $query->paginate(5)->withQueryString();

    return view('admin.product.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

  public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name'        => 'required',
        'sku'         => 'required|unique:products,sku',
        'price'       => 'required|numeric',
        'category_id' => 'required',
        'model_year'  => 'nullable|numeric',
        'condition'   => 'nullable',
     // 'city'        => 'nullable',
       'city' => 'required|in:Ahmedabad,Surat,Vadodara,Rajkot,Gandhinagar,Bhavnagar,Jamnagar,Junagadh,Anand,Navsari',
        'image' => 'nullable|file|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('admin.product.create')
            ->withErrors($validator)
            ->withInput();
    }

    $product = new Product();
    $product->name        = $request->name;
    $product->sku         = $request->sku;
    $product->price       = $request->price;
    $product->category_id = $request->category_id;

    // 🔥 NEW FIELDS
    $product->model_year   = $request->model_year;
    $product->condition    = $request->condition;
   $product->city         = $request->city;
    //$product->buy_now_price = $request->buy_now_price;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('uploads/products'), $imageName);
        $product->image = $imageName;
    }

    $product->save();

    return redirect()
        ->route('admin.product.index')
        ->with('success', 'Product created successfully');
}


    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();   // ✅ MUST

        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product  = Product::findOrFail($id);
        $oldImage = $product->image;

        $validator = Validator::make($request->all(), [
            'name'        => 'required',
            'sku'         => 'required|unique:products,sku,' . $product->id,
            'price'       => 'required|numeric',
            'category_id' => 'required',
            'city' => 'required|in:Ahmedabad,Surat,Vadodara,Rajkot,Gandhinagar,Bhavnagar,Jamnagar,Junagadh,Anand,Navsari',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.product.edit', $product->id)
                ->withErrors($validator)
                ->withInput();
        }

        $product->name        = $request->name;
        $product->sku         = $request->sku;  
        $product->price       = $request->price;
        $product->category_id = $request->category_id;
        
        $product->model_year   = $request->model_year;
        $product->condition    = $request->condition;
        $product->city         = $request->city;
//$product->buy_now_price = $request->buy_now_price;
 // ✅ IMPORTANT

        if ($request->hasFile('image')) {

            if ($oldImage && File::exists(public_path('uploads/products/'.$oldImage))) {
                File::delete(public_path('uploads/products/'.$oldImage));
            }

            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->image = $imageName;
        }
//d($request->condition);
        $product->save();

        return redirect()
            ->route('admin.product.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && File::exists(public_path('uploads/products/'.$product->image))) {
            File::delete(public_path('uploads/products/'.$product->image));
        }

        $product->delete();

        return redirect()
            ->route('admin.product.index')
            ->with('success', 'Product deleted successfully');
    }
}
