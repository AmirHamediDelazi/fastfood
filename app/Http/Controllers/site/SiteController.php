<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Coupon;
use App\Models\Post;
use App\Models\Product;
use Carbon\Carbon;
use Cart;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function menu(Category $category)
    {
        if ($category->id != null)
            $products = Product::where('category_id', $category->id)->get();
        else
            $products = Product::all();
        return view('site.menu',compact('products'));
    }
    public function shop(Category $category)
    {
        if ($category->id != null) {
            $products = Product::where('category_id', $category->id)->get();
        } else {
            $products = Product::all();
        }

        $categories = Category::all();
        /* this works too */
        /*$products = $category->id ? Product::where('category_id', $category->id)->get() : Product::all();*/
        return view('site.shop', compact('categories', 'products'));
    }

    public function showProduct(Product $product)
    {
        $comments = Comment::where('product_id', $product->id)->where('is_active', 1)->get();
        $similarProducts = Product::where('category_id', $product->category_id)->get();
        return view('site.show-product', compact('product', 'similarProducts', 'comments'));
    }

    public function blog()
    {
        $posts = Post::all();
        return view('site.blog', compact('posts'));
    }

    public function blogDetails(Post $post)
    {
        $categories = Category::all();
        $news = Post::latest()->take(3)->get();
        return view('site.blog-details', compact('post', 'categories', 'news'));
    }

    public function commentStore(Request $request)
    {
        if (auth()->check())
        {
            $request->validate([
                'body' => 'required'
            ]);

            Comment::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'body' => $request->body
            ]);

            alert()->success('عملیات موفق', 'نظر شما با موفقیت ثبت گردید');

        }
        else
        {
            alert()->error('هشدار','شما برای ارسال نظر باید عضو سایت شوید');
        }
        return redirect()->back();
    }

    public function couponCheck(Request $request)
    {
        if (auth()->check())
        {
            $coupon = Coupon::where('code', trim($request->code))->where('expired_at','>',Carbon::now())->first();

            if ($coupon == null)
            {
                alert()->error('هشدار','کد تخفیف وجود ندارد');
                return redirect()->back();
            }
            else if ($coupon->type == 'amount')
            {
                session()->put('coupon', ['code' => $coupon->code, 'amount' => $coupon->amount]);
            }
            else
            {
                $totalPrice = Cart::getTotal();
                $discountAmount = ($totalPrice * $coupon->percentage) / 100;
                $amount = min($discountAmount, $coupon->max_amount);

                session()->put('coupon', ['code' => $coupon->code, 'amount' => $amount]);
            }
            alert()->success('عملیات موفق', 'کد تخفیف شما با موفقیت ثبت گردید');
        }
        else
        {
            alert()->error('هشدار','شما ابتدا باید وارد سایت شوید');
        }
        return redirect()->back();
    }

    public function checkout()
    {
        return view('site.checkout');
    }
}
