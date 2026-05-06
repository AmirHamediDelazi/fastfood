<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function add(Product $product)
    {
        if (auth()->check())
        {
            // This works too
            // $wishlist = Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->count();
            if ($product->checkUserWishlist(auth()->id()))
            {
                alert()->error('هشدار','شما این محصول را قبلاً به لیست علاقه مندی هایتان اضافه کرده اید');
            }

            else
            {
                Wishlist::create([
                    'user_id' => auth()->id(),
                    'product_id' => $product->id,
                ]);

                alert()->success('عملیات موفق', 'محصول شما با موفقیت به لیست علاقه مندی ها اضافه گردید');
            }
        }

        else
        {
            alert()->error('هشدار','شما برای اضافه به لیست علاقه مندی باید عضو سایت شوید');
        }

        return redirect()->back();
    }

    public function remove(Product $product)
    {
        if (auth()->check())
        {
            if (Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->delete())
            {
                alert()->success('عملیات موفق','محصول مورد نظر از لیست علاقه مندی ها حذف گردید');
            }
        }

        else
        {
            alert()->error('هشدار','شما برای حذف از لیست علاقه مندی باید عضو سایت شوید');
        }

        return redirect()->back();
    }
}
