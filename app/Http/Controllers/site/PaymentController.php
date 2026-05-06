<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Cart;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function payment(Request $request)
    {
        $request->validate([
            'payment' => 'required'
        ]);
        $api = 'test';
        $amount = Cart::getTotal() - session()->get('coupon.amount') + 10000;
        $redirect = route('site.payment.verify');
        $result = $this->send($api, $amount, $redirect);
        $result = json_decode($result);
        if ($result->status) {
            $go = "https://pay.ir/pg/$result->token";
            return redirect()->to($go);
        } else {
            alert()->error('هشدار', $result->errorMessage);
            return redirect()->back();
        }
    }

    public function paymentVerify()
    {
        $api = 'test';
        $token = $_GET['token'];
        $result = json_decode($this->verify($api, $token));
        if (isset($result->status)) {
            if ($result->status == 1) {
                alert()->success('عملیات موفق', 'تراکنش با موفقیت انجام شد');
            } else {
                alert()->error('هشدار', 'تراکنش با خطا مواجه شد');
            }
        } else {
            if ($_GET['status'] == 0) {
                alert()->error('هشدار', 'تراکنش با خطا مواجه شد');
            }
        }
    }

    public function send($api, $amount, $redirect, $mobile = null, $factorNumber = null, $description = null)
    {
        return $this->curl_post('https://pay.ir/pg/send', [
            'api' => $api,
            'amount' => $amount,
            'redirect' => $redirect,
            'mobile' => $mobile,
            'factorNumber' => $factorNumber,
            'description' => $description,
        ]);
    }

    public function verify($api, $token)
    {
        return $this->curl_post('https://pay.ir/pg/verify', [
            'api' => $api,
            'token' => $token,
        ]);
    }

    public function curl_post($url, $params)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
        ]);
        $res = curl_exec($ch);
        curl_close($ch);

        return $res;
    }
}
