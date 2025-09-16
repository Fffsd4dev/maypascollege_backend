<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PayPal\Rest\ApiContext;
use PayPal\Api\Order;

use PayPal\Auth\OAuthTokenCredential;
use PayPal\Api\Amount;
use App\Models\Course;

class PaypalController extends Controller
{
    protected $apiContext;

    public function __construct()
    {
        // Setup PayPal API Context
        $this->apiContext = new ApiContext(
            new OAuthTokenCredential(
                env('PAYPAL_CLIENT_ID'),
                env('PAYPAL_CLIENT_SECRET')
            )
        );

        $this->apiContext->setConfig([
            'mode' => env('PAYPAL_MODE', 'sandbox'), // 'sandbox' or 'live'
        ]);
    }

    public function processPaymentPaypal(Request $request)
    {
        $validated = $request->validate([
            'email'         => 'required|email|max:255',
            'currency'      => 'required|string|size:3',
            'fee'           => 'required|numeric|min:0.5',
            'firstName'     => 'required|string|max:100',
            'lastName'      => 'required|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'country_code'  => 'required|string|max:10',
            'course_id'     => 'required|numeric|exists:courses,id',
            'order_id'      => 'required|string',
        ]);

        $course = Course::findOrFail($validated['course_id']);
        $orderId = $validated['order_id'];

        // Create PayPal payer object
       

        try {
            $order = Order::get($orderId,$this->apiContext);
            return response->json(['success'=>true, "message"=>'payment successful'],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        // Return PayPal approval link
        return response()->json([
            'approval_url' => $payment->getApprovalLink()
        ]);
    }
}
