<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Product $product)
    {
        Cart::add(array(
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->sale_price == 0 ? $product->price : $product->sale_price,
            'quantity' => 1,
            'attributes' => array(),
            'associatedModel' => $product
        ));

        alert()->success('عملیات موفق', 'محصول به سبد خرید اضافه گردید');

        return redirect()->back();
    }

    public function cart()
    {
        return view('site.cart');
    }

    public function update(Request $request)
    {
        foreach ($request->quantity as $key => $value)
        {
            Cart::update($key, array(
                'quantity' => array(
                    'relative' => false,
                    'value' => $value
                )
            ));
        }

        alert()->success('عملیات موفق', 'سبد خرید ویرایش گردید');

        return redirect()->back();
    }

    public function remove($id)
    {
        Cart::remove($id);

        alert()->success('عملیات موفق', 'محصول از سبد خرید حذف گردید');

        return redirect()->back();
    }

    public function clear()
    {
        Cart::clear();

        alert()->success('عملیات موفق', 'سبد خرید خالی گردید');

        return redirect()->back();
    }
}
