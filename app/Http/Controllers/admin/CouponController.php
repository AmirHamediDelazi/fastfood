<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use Hekmatinasser\Verta\Verta;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::all();

        confirmDelete('حذف کوپن!','آیا از حذف کوپن زیر اطمینان دارید؟');
        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CouponRequest $request)
    {
        Coupon::create([
            'name' => $request->name,
            'code' => $request->code,
            'type' => $request->type,
            'amount' => $request->amount,
            'percentage' => $request->percentage,
            'max_amount' => $request->max_amount,
            'expired_at' => Verta::parse($request->expired_at)->datetime() ,
            'body' => $request->body,
        ]);

        alert()->success('عملیات موفق', 'کوپن تخفیف شما با موفقیت ثبت گردید');

        return redirect()->route('admin.coupons.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Coupon $coupon)
    {
        return view('admin.coupons.show', compact('coupon'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CouponRequest $request, Coupon $coupon)
    {
        $input = $request->all();

        if ($request->has('type'))
        {
            if ($request->type == 'amount')
            {
                $input['percentage'] = null;
                $input['max_amount'] = null;
            }
            else
            {
                $input['amount'] = null;
            }
        }

        if ($request->has('expired_at'))
        {
            $input['expired_at'] =  Verta::parse($request->expired_at)->datetime();
        }

        $coupon->fill($input)->save();

        alert()->success('عملیات موفق', 'کوپن تخفیف شما با موفقیت ویرایش گردید');

        return redirect()->route('admin.coupons.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        alert()->success('عملیات موفق', 'کوپن با موفقیت حذف گردید');

        return redirect()->back();
    }
}
