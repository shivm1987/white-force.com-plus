<?php

namespace App\Http\Controllers;

use App\Models\PartnerPayment;
use App\Models\PartnerRecharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Illuminate\Support\Facades\DB;

class PartnerPaymentController extends Controller
{
    public function packagePage()
    {
        $partner_recharges = PartnerRecharge::where('user_id', Auth::user()->id)->get();

        return view('partner.payment.package_modal');
    }
    public function createOrder(Request $request)
    {
        $request->validate([
            'plan_name' => 'required|string|in:starter,professional,enterprise',
        ]);

        $authUser = Auth::user();
        $name  = $authUser->name;
        $email = $authUser->email;
        $phone = $authUser->contact;
        $plan  = $request->plan_name;
        $currency = 'INR';

        $packPrices = [
            'starter'      => 1999,
            'professional' => 4999,
            'enterprise'   => 1,
        ];

        $amountInRupees = $packPrices[$plan];
        $amountInPaise  = $amountInRupees * 100;

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $razorpayOrder = $api->order->create([
            'receipt'         => 'partner_' . $plan . '_' . $authUser->id . '_' . time(),
            'amount'          => $amountInPaise,
            'currency'        => $currency,
            'payment_capture' => 1,
        ]);

        PartnerPayment::create([
            'user_id'   => $authUser->id,
            'pack_name' => $plan,
            'order_id'  => $razorpayOrder['id'],
            'amount'    => $amountInPaise / 100,
            'currency'  => $currency,
            'status'    => 'created',
            'name'      => $name,
            'email'     => $email,
            'mobile'    => $phone,
        ]);

        return response()->json([
            'order_id' => $razorpayOrder['id'],
            'amount'   => $amountInPaise,
            'currency' => $currency,
            'key'      => config('services.razorpay.key'),
        ]);
    }

    public function paymentStore(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id'   => 'required',
            'razorpay_signature'  => 'required',
        ]);

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Exception $e) {
            PartnerPayment::where('order_id', $request->razorpay_order_id)->update(['status' => 'failed']);

            session()->flash('error', 'Payment verification failed. Please try again or contact support.');

            return response()->json([
                'status'       => 'failed',
                'message'      => 'Payment verification failed',
                'redirect_url' => route('partner.dashboard'),
            ], 422);
        }

        $payment = PartnerPayment::where('order_id', $request->razorpay_order_id)->first();

        if (! $payment) {
            session()->flash('error', 'Payment record not found. Please contact support if amount was deducted.');

            return response()->json([
                'status'       => 'failed',
                'message'      => 'Payment record not found',
                'redirect_url' => route('partner.dashboard'),
            ], 404);
        }

        if ($payment->status === 'success') {
            session()->flash('info', 'This payment has already been processed.');

            return response()->json([
                'status'       => 'success',
                'redirect_url' => route('partner.dashboard'),
            ]);
        }

        $payment->update([
            'transaction_id' => $request->razorpay_payment_id,
            'status'         => 'success',
        ]);

        $amountInRupees = $payment->amount;

        if (is_null($payment->user_id)) {
            \Log::error('paymentStore: user_id missing on partner_payments', ['payment_id' => $payment->id]);

            session()->flash('error', 'Payment recorded but recharge could not be applied. Please contact support.');

            return response()->json([
                'status'       => 'failed',
                'message'      => 'Payment record missing user_id — check partner_payments schema',
                'redirect_url' => route('partner.dashboard'),
            ], 500);
        }

        try {
            DB::transaction(function () use ($payment, $amountInRupees) {
                DB::table('partner_recharges')->where('user_id', $payment->user_id)->where('status', 'active')
                    ->update([
                        'status'     => 'expired',
                        'expires_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('users')->where('id', $payment->user_id)->increment('wallet_balance', $amountInRupees);

                DB::table('partner_recharges')->insert([
                    'user_id'      => $payment->user_id,
                    'amount'       => $amountInRupees,
                    'credits'      => $amountInRupees,
                    'recharged_by' => Auth::user()->id,
                    'status'       => 'active',
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            });
        } catch (\Throwable $e) {
            \Log::error('paymentStore transaction failed: ' . $e->getMessage());

            session()->flash('error', 'Payment succeeded but recharge update failed. Please contact support.');

            return response()->json([
                'status'       => 'failed',
                'message'      => 'Recharge update failed: ' . $e->getMessage(),
                'redirect_url' => route('partner.dashboard'),
            ], 500);
        }

        session()->flash('success', 'Payment successful! Your recharge has been added.');

        return response()->json([
            'status'       => 'success',
            'redirect_url' => route('partner.dashboard'),
        ]);
    }

    public function paymentStore1(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id'   => 'required',
            'razorpay_signature'  => 'required',
        ]);

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);
        } catch (\Exception $e) {
            PartnerPayment::where('order_id', $request->razorpay_order_id)->update(['status' => 'failed']);
            return response()->json(['message' => 'Payment verification failed'], 422);
        }

        $payment = PartnerPayment::where('order_id', $request->razorpay_order_id)->first();

        if (! $payment) {
            return response()->json(['message' => 'Payment record not found'], 404);
        }

        if ($payment->status === 'success') {
            return response()->json(['redirect_url' => route('partner.dashboard')]);
        }

        $payment->update([
            'transaction_id' => $request->razorpay_payment_id,
            'status'         => 'success',
        ]);

        $amountInRupees = $payment->amount;

        if (is_null($payment->user_id)) {
            \Log::error('paymentStore: user_id missing on partner_payments', ['payment_id' => $payment->id]);
            return response()->json(['message' => 'Payment record missing user_id — check partner_payments schema'], 500);
        }

        try {
            DB::transaction(function () use ($payment, $amountInRupees) {
                DB::table('partner_recharges')->where('user_id', $payment->user_id)->where('status', 'active')
                    ->update([
                        'status'     => 'expired',
                        'expires_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('users')->where('id', $payment->user_id)->increment('wallet_balance', $amountInRupees);

                DB::table('partner_recharges')->insert([
                    'user_id'    => $payment->user_id,
                    'amount'     => $amountInRupees,
                    'credits'    => $amountInRupees,
                    'recharged_by' => Auth::user()->id,
                    'status'     => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            \Log::error('paymentStore transaction failed: ' . $e->getMessage());
            return response()->json(['message' => 'Recharge update failed: ' . $e->getMessage()], 500);
        }

        return response()->json(['redirect_url' => route('partner.dashboard')]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        $payment = PartnerPayment::where('order_id', $request->razorpay_order_id)->firstOrFail();
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $api->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature'  => $request->razorpay_signature,
            ]);

            $payment->update([
                'transaction_id' => $request->razorpay_payment_id,
                'status'         => 'success',
                'response'       => $request->all(),
            ]);

            $this->forwardToHappiestResume($payment, 'success', $request->all());

            return response()->json(['status' => 'success']);
        } catch (SignatureVerificationError $e) {
            Log::warning('Razorpay signature mismatch: ' . $e->getMessage());

            $payment->update(['status' => 'failed', 'response' => $request->all()]);
            $this->forwardToHappiestResume($payment, 'failed', $request->all());

            return response()->json(['status' => 'failed', 'message' => 'Signature verification failed'], 422);
        }
    }
}
