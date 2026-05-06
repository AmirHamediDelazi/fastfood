<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        confirmDelete('حذف محصول!','آیا از حذف محصول زیر اطمینان دارید؟');
        return view('admin.products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $fileName = Carbon::now()->microsecond . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path(env('UPLOAD_IMAGE_PATH')), $fileName);

        Product::create([
            'category_id' => $request->input('category_id'),
            'name' => $request->input('name'),
            'body' => $request->input('body'),
            'price' => $request->input('price'),
            'sale_price' => $request->input('sale_price'),
            'is_active' => $request->input('is_active'),
            'image' => $fileName
        ]);

        alert()->success('عملیات موفق','ثبت محصول با موفقیت انجام شد');

        return redirect()->route('admin.products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $input = $request->all();
        if ($request->has('image'))
        {
            unlink(public_path(env('UPLOAD_IMAGE_PATH') . $product->image));
            $fileName = Carbon::now()->microsecond . $request->image->getClientOriginalName();
            $request->image->move(public_path(env('UPLOAD_IMAGE_PATH')), $fileName);
            $input['image'] = $fileName;
        }

        $product->fill($input)->save();

        alert()->success('عمیلات موفق', 'ویرایش محصول با موفقیت انجام شد');

        return redirect()->route('admin.products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        alert()->success('عملیات موفق', 'حذف محصول با موفقیت انجام شد');

        return redirect()->back();
    }
}
