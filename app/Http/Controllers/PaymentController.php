<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Resources\PaymentCollection;
use App\Models\{Customer, Order, Payment};
use App\Helpers\{PayUPayment, StripePayment};
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function ajax(Payment $payment)
    {
        $payment->load(['account', 'customer']);
        return $payment;
    }

    public function create()
    {
        return Inertia::render('Payments/Create', [
            'icustomers' => Customer::selectRaw('id as value, name as label, id')->with('measurements')->take(20)->get(),
        ]);
    }

    public function delete(Payment $payment)
    {
        $payment->forceDelete();
        return redirect()->to('/payments')->with('success', __('model_deleted', ['model' => __choice('Payment', 1)]));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', __('model_deleted', ['model' => __choice('Payment', 1)]));
    }

    public function edit(Payment $payment)
    {
        $this->authorize('update', $payment);
        return Inertia::render('Payments/Edit', [
            'payment' => [
                'id'          => $payment->id,
                'date'        => $payment->date,
                'reference'   => $payment->reference,
                'amount'      => $payment->amount,
                'gateway'     => $payment->gateway,
                'received'    => $payment->received,
                'description' => $payment->description,
                'created_at'  => $payment->created_at,
                'customer_id' => $payment->customer_id,
                'deleted_at'  => $payment->deleted_at,
                'customer'    => $payment->customer->only('id', 'name', 'phone'),
            ],
        ]);
    }

    public function form(Request $request)
    {
        return $request->validate([
            'date'        => 'required|date',
            'reference'   => 'nullable|max:50',
            'amount'      => 'required|numeric',
            'gateway'     => 'nullable|string',
            'received'    => 'nullable|boolean',
            'description' => 'nullable|max:250',
            'token'       => 'required_if:gateway,Stripe',
            'token_id'    => 'required_if:gateway,Stripe',
            // 'customer_id' => 'nullable|exists:customers,id',
            'customer_id' => ['required', Rule::exists('customers', 'id')->where(function ($query) {
                $query->where('account_id', auth()->user()->account_id);
            })],
            // 'order_id'    => 'nullable|exists:orders,id',
            'order_id' => ['nullable', Rule::exists('orders', 'id')->where(function ($query) {
                $query->where('account_id', auth()->user()->account_id);
            })],
        ]);
    }

    public function index(Request $request)
    {
        $filters = $request->all('search', 'start_date', 'end_date', 'trashed', 'gateway', 'received');
        return Inertia::render('Payments/Index', [
            'filters'  => $filters,
            'payments' => new PaymentCollection(
                Payment::filter($filters)->latest('date')->paginate()->withQueryString()
            ),
        ]);
    }

    public function orderPayments(Order $order)
    {
        return $order->payments;
    }

    public function payu_capture(Request $request)
    {
        return (new PayUPayment())->capture($request);
    }

    public function payu_request(Request $request, Payment $payment)
    {
        return (new PayUPayment())->request($payment);
    }

    public function restore(Payment $payment)
    {
        $payment->restore();
        return back()->with('success', __('model_restored', ['model' => __choice('Payment', 1)]));
    }

    public function show(Request $request, Payment $payment, $hash)
    {
        if (!$request->hasValidSignature() || $payment->hash != $hash) {
            abort(404);
        }

        $payment->load(['account', 'customer']);
        return Inertia::render('Payments/Show', [
            'modal'   => false,
            'payment' => $payment->toArray(),
        ]);
    }

    public function status(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);
        if ($payment->received) {
            return back()->with('error', __('Payment has been already received.'));
        }
        $user = $request->user();
        if ($user && ($user->owner || $user->id == $payment->user_id)) {
            $payment->update(['received' => 1]);
            return back()->with('success', __('model_marked', ['model' => __choice('Payment', 1), 'status' => __('Received')]));
        }
        return response()->json(['success' => false]);
    }

    public function store(Request $request)
    {
        $v = $this->form($request);
        if ('Stripe' == $v['gateway']) {
            $charge = (new StripePayment())->charge($v);
            if ($charge['error']) {
                return response()->json(['success' => false, 'message' => __('Stripe payment failed') . '! ' . $charge['message']], 422);
            }
            $v['gateway_transaction_id'] = $charge['data']->id;
        }
        $payment = Payment::create($v);
        return response()->json([
            'success' => true,
            'id'      => $payment->id,  
            'payu'    => 'PayU' == $v['gateway'],
            'message' => __('model_created', ['model' => __choice('Payment', 1)]),
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);
        $v = $this->form($request);
        $payment->update($v);
        return back()->with('success', __('model_updated', ['model' => __choice('Payment', 1)]));
    }


     public function createOrder(Request $request)
    {             
        //    dd($request);

        // Validate the request if needed
        // $validated = $request->validate([
        //     'amount' => 'required|numeric',
        //     'email' => 'required|email',
        //     'phone' => 'required|digits:10',
        // ]);
                // dd($request);

       
                 $curl = curl_init();

        // Generate a unique order ID
        $orderId = "order_" . time();
        
        // Prepare the data
        $data = [
            "order_id" => $orderId,
            "order_amount" => $request->amount ?? 100.0,
            "order_currency" => "INR",
            "customer_details" => [
                "customer_id" => "12345",
                "customer_email" => $request->email ?? "test@cashfree.com",
                "customer_phone" => $request->phone ?? "9876543210"
            ]
        ];
        // dd($data);
        // Determine the API endpoint based on environment
        $url = config('services.cashfree.env') === 'sandbox' 
            ? "https://sandbox.cashfree.com/pg/orders"
            : "https://api.cashfree.com/pg/orders";
        
        // Set cURL options
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "x-client-id: " . config('services.cashfree.app_id'),
                "x-client-secret: " . config('services.cashfree.secret_key'),
                "x-api-version: 2022-01-01" // Added API version as per documentation
            ],
            CURLOPT_TIMEOUT => 30, // Set timeout
            CURLOPT_SSL_VERIFYPEER => 0, // Skip SSL verification for sandbox
        ]);
        
        // Execute the request
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        // Check for errors
        if ($err) {
            curl_close($curl);
            Log::error('Cashfree API Error: ' . $err);
            return response()->json([
                'status' => false,
                'message' => 'cURL Error: ' . $err
            ], 500);
        }
        
        // Get HTTP status code
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        
        // Decode the response
        $responseData = json_decode($response, true);
        
        // Check if the request was successful
        if ($httpCode >= 200 && $httpCode < 300) {
            return response()->json([
                'status' => true,
                'message' => 'Order created successfully',
                'data' => $responseData
            ]);
        } else {
            Log::error('Cashfree API Error: ' . $response);
            return response()->json([
                'status' => false,
                'message' => 'Cashfree API Error',
                'data' => $responseData
            ], $httpCode);
        }
    }
    
    public function handleWebhook(Request $request)
    {
        // Implement webhook handling for payment confirmation
        $payload = $request->all();
        
        // Verify signature (important for security)
        $computedSignature = hash_hmac('sha256', $request->getContent(), config('services.cashfree.secret_key'));
        
        if ($computedSignature !== $request->header('x-webhook-signature')) {
            Log::error('Invalid webhook signature');
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }
        
        // Process the webhook based on event type
        $eventType = $payload['event_type'];
        
        switch ($eventType) {
            case 'PAYMENT_SUCCESS':
                // Update payment status in your database
                break;
            case 'PAYMENT_FAILED':
                // Update payment status in your database
                break;
            case 'ORDER_PAID':
                // Update order status in your database
                break;
        }
        
        return response()->json(['status' => 'success']);
    }

}
