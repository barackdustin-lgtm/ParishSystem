<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\MpesaTransaction;

class MpesaController extends Controller
{
    /**
     * 🔐 Generate Access Token
     */
    private function getAccessToken()
    {
        $consumerKey = config('mpesa.consumer_key');
        $consumerSecret = config('mpesa.consumer_secret');

        $response = Http::withBasicAuth($consumerKey, $consumerSecret)
            ->get('https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');

        return $response->json()['access_token'] ?? null;
    }

    /**
     * 📲 STK PUSH REQUEST
     */
    public function stkPush(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'amount' => 'required|numeric|min:1',
            'fund_id' => 'nullable|integer',
        ]);

        $phone = $this->formatPhone($request->phone);
        $amount = $request->amount;

        $timestamp = now()->format('YmdHis');

        $shortcode = config('mpesa.shortcode');
        $passkey = config('mpesa.passkey');

        $password = base64_encode($shortcode . $passkey . $timestamp);

        $accessToken = $this->getAccessToken();

        if (!$accessToken) {
            return response()->json(['message' => 'Unable to generate access token'], 500);
        }

        // 💾 Save pending transaction FIRST
        $transaction = MpesaTransaction::create([
            'phone' => $phone,
            'amount' => $amount,
            'status' => 'pending',
            'fund_id' => $request->fund_id,
            'user_id' => auth()->id(),
        ]);

        $response = Http::withToken($accessToken)->post(
            'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest',
            [
                "BusinessShortCode" => $shortcode,
                "Password" => $password,
                "Timestamp" => $timestamp,
                "TransactionType" => "CustomerPayBillOnline",
                "Amount" => $amount,
                "PartyA" => $phone,
                "PartyB" => $shortcode,
                "PhoneNumber" => $phone,
                "CallBackURL" => env('MPESA_CALLBACK_URL'),
                "AccountReference" => "Parish Payment",
                "TransactionDesc" => "Parish Contribution"
            ]
        );

        return response()->json([
            'message' => 'STK Push sent. Check your phone.',
            'data' => $response->json(),
            'transaction_id' => $transaction->id
        ]);
    }

    /**
     * 🔁 CALLBACK FROM SAFARICOM
     */
    public function callback(Request $request)
    {
        $data = $request->all();

        $callback = $data['Body']['stkCallback'] ?? null;

        if (!$callback) {
            return response()->json(['message' => 'Invalid callback'], 400);
        }

        $resultCode = $callback['ResultCode'] ?? null;

        $metadata = $callback['CallbackMetadata']['Item'] ?? [];

        $amount = null;
        $receipt = null;
        $phone = null;

        foreach ($metadata as $item) {
            if (($item['Name'] ?? null) === 'Amount') {
                $amount = $item['Value'] ?? null;
            }

            if (($item['Name'] ?? null) === 'MpesaReceiptNumber') {
                $receipt = $item['Value'] ?? null;
            }

            if (($item['Name'] ?? null) === 'PhoneNumber') {
                $phone = $item['Value'] ?? null;
            }
        }

        // 🔍 Find latest pending transaction (SAFE MATCH)
        $transaction = MpesaTransaction::where('phone', $phone)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if ($resultCode == 0) {

            // ✅ SUCCESS PAYMENT
            $transaction->update([
                'status' => 'success',
                'mpesa_receipt' => $receipt,
                'transaction_id' => $callback['CheckoutRequestID'] ?? null,
                'amount' => $amount ?? $transaction->amount,
            ]);

            // 💰 FUND UPDATE (SAFE)
            if ($transaction->fund_id) {

                $fund = \App\Models\Fund::find($transaction->fund_id);

                if ($fund && method_exists($fund, 'addAmount')) {
                    $fund->addAmount($transaction->amount);
                }
            }

        } else {

            // ❌ FAILED PAYMENT
            $transaction->update([
                'status' => 'failed',
                'transaction_id' => $callback['CheckoutRequestID'] ?? null,
            ]);
        }

        return response()->json(['message' => 'Callback processed']);
    }

    /**
     * 📞 Format phone number (07 → 2547)
     */
    private function formatPhone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (substr($phone, 0, 1) == '0') {
            return '254' . substr($phone, 1);
        }

        if (substr($phone, 0, 3) == '254') {
            return $phone;
        }

        return $phone;
    }
}