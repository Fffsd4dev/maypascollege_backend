<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\Students;
use App\Models\Course;
use Stripe\StripeClient;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;

class StripeController extends Controller
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(env('STRIPE_SECRET'));
    }

    public function createIntent(Request $request)
    {
        try {
            $validated = $request->validate([
                'email'         => 'required|email|max:255',
                'currency'      => 'required|string|size:3',
                'fee'           => 'required|numeric|min:0.5',
                'firstName'     => 'required|string|max:100',
                'lastName'      => 'required|string|max:100',
                'phone'         => 'nullable|string|max:20',
                'country_code'  => 'required|string|max:10',
                'course_id'     => 'required|numeric|exists:course,id',
            ]);

            $amountInCents = (float) $validated['fee'] * 100;
            $course        = Course::findOrFail($validated['course_id']);
            $course_title  = $course->title;

            if ($amountInCents <= 0) {
                throw new \Exception('Invalid payment amount');
            }

            DB::beginTransaction();

            $user = Students::create([
                'firstName'       => $validated['firstName'],
                'lastName'        => $validated['lastName'],
                'email'           => $validated['email'],
                'phone'           => $validated['phone'],
                'country_code'    => $validated['country_code'],
                'course_id'       => $validated['course_id'],
                'payment_method'  => 'stripe',
                'payment_ref'     => 'pending',
            ]);

            $paymentIntent = $this->stripe->paymentIntents->create([
                'amount'   => round($amountInCents),
                'currency' => strtolower($validated['currency']),
                'automatic_payment_methods' => ['enabled' => true],
                'metadata' => [
                    'email'        => $validated['email'],
                    'course_id'    => $validated['course_id'],
                    'course_title' => $course_title,
                    'user_id'      => $user->id
                ]
            ]);

            DB::commit();

            return response()->json([
                'payment_intent_id' => $paymentIntent->id,
                'secretKey'        =>$paymentIntent->client_secret,
                'status'            => 'success',
                'message'           => 'Payment intent created successfully',
                'amount'            => $paymentIntent->amount / 100,
                'currency'          => $paymentIntent->currency,
                'receipt_email'     => $validated['email']
            ], 201);

        } catch (ApiErrorException $e) {
            DB::rollBack();
            Log::error('Stripe API error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('General payment error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function confirmStripePayment(Request $request)
    {
        try {
            $validated = $request->validate([
                'payment_intent_id' => 'required|string',
                'email'             => 'required|email|exists:students,email',
                'currency'          => 'required|string|size:3',
                'fee'               => 'required|numeric|min:0.5',
                'firstName'         => 'required|string|max:100',
                'lastName'          => 'required|string|max:100',
                'phone'             => 'nullable|string|max:20',
                'country_code'      => 'required|string|max:10',
                'course_id'         => 'required|numeric|exists:course,id',
            ]);
                $paymentIntent= $this->stripe->paymentIntents->retrieve($validated['payment_intent_id']);
            

            if ($paymentIntent->status !== 'succeeded') {
                throw new \Exception('Payment not completed');
            }

            DB::beginTransaction();

            $user =  Students::where('email', $validated['email'])
                        ->where('course_id', $validated['course_id'])
                        ->first();

            if ($user) {
                $user->update(['payment_ref' => $paymentIntent->id]);
            } else {
                $user = Students::create([
                    'firstName'       => $validated['firstName'],
                    'lastName'        => $validated['lastName'],
                    'email'           => $validated['email'],
                    'phone'           => $validated['phone'],
                    'country_code'    => $validated['country_code'],
                    'course_id'       => $validated['course_id'],
                    'payment_method'  => 'stripe',
                    'payment_ref'     => $paymentIntent->id,
                ]);
            }

            DB::commit();

            Session::put('payment_success', true);
            Session::put('success_message', 'Payment completed successfully!');

            return response()->json([
                'status'  => 'success',
                'message' => 'Payment verified successfully',
            ], 200);

        } catch (ApiErrorException $e) {
            DB::rollBack();
            Log::error('Stripe Confirmation Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('General Confirmation Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
