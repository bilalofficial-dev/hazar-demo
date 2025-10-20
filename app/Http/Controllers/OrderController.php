<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Helpers\OrderHelper;
use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use App\Notifications\OrderCreated;
use App\Http\Resources\OrderCollection;
use Illuminate\Support\Facades\Storage;
use App\Models\{Customer, Order, Service, Tax, User};
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function list()
{
    $orders = Order::with('customer:id,name')
        ->get(['id', 'reference', 'customer_id'])
        ->map(function ($order) {
            return [
                'id' => $order->id,
                'reference' => $order->reference,
                'customer_name' => $order->customer->name ?? '—',
            ];
        });

    return response()->json($orders);
}

    public function ajax(Order $order)
    {
        $order->load(['account', 'customer', 'services', 'taxes', 'user:id,name', 'payments']);
        return $order;
    }

    public function create(Request $request)
    {
        return Inertia::render('Orders/Create', [
            'iservices'  => Service::with('measurementFields')->active()->take(20)->get(),
            'members'    => User::selectRaw('id as value, name as label')->staff()->take(20)->get(),
            'taxes'      => Tax::selectRaw('id as value, name as label, id, rate, compound')->take(20)->get(),
            'icustomers' => Customer::selectRaw('id as value, name as label, id')->with('measurements')->take(20)->get(),
        ]);
    }

    public function delete(Order $order)
    {
        if ($order->payments()->exists()) {
            return back()->with('error', __('model_can_not_deleted', ['model' => __choice('Order', 1), 'data' => __choice('Payment', 2)]));
        }
        $order->forceDelete();
        return redirect()->to('/orders')->with('success', __('model_deleted', ['model' => __choice('Order', 1)]));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', __('model_deleted', ['model' => __choice('Order', 1)]));
    }

    public function edit(Order $order)
    {
        $this->authorize('update', $order);
        $customer = $order->customer->load('measurements');
        $customer->measurements->transform(function ($measurement) {
            $measurement->value = $measurement->id;
            $measurement->label = $measurement->name;
            return $measurement;
        });
        return Inertia::render('Orders/Edit', [
            'order' => [
                'id'              => $order->id,
                'created_at'      => $order->created_at,
                'reference'       => $order->reference,
                'amount'          => $order->amount,
                'paid'            => $order->paid,
                'note'            => $order->note,
                'status'          => $order->status,
                'priority'        => $order->priority,
                'discount'        => $order->discount,
                'deleted_at'      => $order->deleted_at,
                'photo_path'      => $order->photo_path,
                'discount_amount' => $order->discount_amount,
                'taxes'           => $order->taxes ? $order->taxes : [],
                'delivery_date'   => $order->delivery_date->format('Y-m-d'),
                'prova_date'   => $order->prova_date->format('Y-m-d'),
                'dress_order_before_date'   => $order->dress_order_before_date->format('Y-m-d'),
                'dress_order_after_date'   => $order->dress_order_after_date->format('Y-m-d'),
                'size_date'   => $order->size_date->format('Y-m-d'),
                'order_date'   => $order->order_date->format('Y-m-d'),

                'services'        => $order->services ? $order->services : [],
                'assigned_to'     => $order->assignedTo ? $order->assignedTo->only('id', 'name') : null,
                'customer'        => $customer,
            ],
            'iservices'  => Service::with('measurementFields')->active()->take(20)->get(),
            'members'    => User::selectRaw('id as value, name as label')->staff()->take(20)->get(),
            'taxes'      => Tax::selectRaw('id as value, name as label, id, rate, compound')->take(20)->get(),
            'icustomers' => Customer::selectRaw('id as value, name as label, id')->with('measurements')->take(20)->get(),
        ]);
    }

    public function email(Request $request, Order $order)
    {
        $result = false;
        try {
            $order->customer->notify(new OrderCreated($order));
            $result = true;
            $message = __('Order has been sent to the customer email address');
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }
        return response()->json(['success' => $result, 'message' => $message]);
    }

    public function index(Request $request)
    {
        $filters = $request->all('status', 'start_date', 'end_date', 'due_in', 'search', 'trashed');
        $inertia = Inertia::render('Orders/Index', [
            'filters' => $filters,
            'orders'  => new OrderCollection(
                Order::with([  'customer:id,name,phone,address,customer_type,walk_in_event_type,on_call_event_type,walk_in_event_date,on_call_event_date',
        'finalDress:id,code,name',
        'user:id,name',
        'assignedTo:id,name'])->myOrders()->filter($filters)->latest()->paginate()->withQueryString()
            ),
        ]);

        // dd($inertia);
        return $inertia;
    }

    public function photo($order, $secret)
    {
        $order = Order::withoutGlobalScopes()->find($order);
        list($user_id, $hash) = explode('--', $secret);

        if ($order->user_id != $user_id || $order->hash != $hash) {
            return redirect('/');
        }

        return response()->download(Storage::path($order->photo_path), $order->ref);
    }

    public function restore(Order $order)
    {
        $order->restore();
        return back()->with('success', __('model_restored', ['model' => __choice('Order', 1)]));
    }

    public function show(Request $request, $order, $hash)
    {
        $order = Order::withoutGlobalScopes()->find($order);
        if (!$request->hasValidSignature() || $order->hash != $hash) {
            abort(404);
        }

        $order = $order->load(['account', 'services', 'taxes', 'user:id,name', 'payments']);
        $customer = Customer::withoutGlobalScopes()->find($order->customer_id);
        $order->setRelation('customer', $customer);
        return Inertia::render('Orders/Show', [
            'modal' => false,
            'order' => $order->toArray(),
        ]);
    }

    public function status(Request $request, Order $order)
    {
        $this->authorize('update', $order);
        $v = $request->validate(['status' => 'required|in:Preparing,Ready,Completed']);
        $user = $request->user();
        if ($user && ($user->owner || $user->id == $order->user_id || $user->id == $order->assigned_to)) {
            $order->update(['status' => $v['status']]);
            return back()->with('success', __('Order status has been successfully updated.'));
        }
        return response()->json(['success' => false]);
    }

    public function store(OrderRequest $request)
    { 
// dd($request);

 $validatedData = $request->validated();
    //  dd($validatedData);

      // Process physical measurements
    $physicalMeasurements = [];
    if ($request->has('physicalMeasurements')) {
        foreach ($request->input('physicalMeasurements') as $key => $measurement) {
            $physicalMeasurements[$key] = [
                'value' => $measurement['value'] ?? null,
                'notes' => $measurement['notes'] ?? null,
                'image' => null
            ];
            
            // if ($request->hasFile("physicalMeasurements.{$key}.image")) {
            //     $path = $request->file("physicalMeasurements.{$key}.image")
            //         ->store('measurements', 'public');
            //     $physicalMeasurements[$key]['image'] = $path;
            // }
                // Case 1: File upload
            if ($request->hasFile("physicalMeasurements.{$key}.image")) {
                $path = $request->file("physicalMeasurements.{$key}.image")
                    ->store('measurements_images', 'public');
                $physicalMeasurements[$key]['image'] = $path;
            }

            //  Case 2: Base64 image (from camera capture)
            elseif (!empty($measurement['image']) && str_starts_with($measurement['image'], 'data:image')) {
                $path = $this->storeBase64Image($measurement['image'], 'measurements_images');
                $physicalMeasurements[$key]['image'] = $path;
            }
        }
    }
        // dd($physicalMeasurements);

    $validatedData['physicalMeasurements'] = json_encode($physicalMeasurements);

  if ($request->hasFile('order_photo')) {
        $validatedData['order_photo'] = $request->file('order_photo')->store('orders_images/photos', 'public');
    } elseif (!empty($request->order_photo) && str_starts_with($request->order_photo, 'data:image')) {
        $validatedData['order_photo'] = $this->storeBase64Image($request->order_photo, 'orders_images/photos');
    }

     if ($request->hasFile('tax_invoice')) {
        $validatedData['tax_invoice'] = $request->file('tax_invoice')->store('orders/tax_invoices', 'public');
    }

    // Process signature
     if ($request->hasFile('signature')) {
        $signaturePath = $this->storeSignature($request->file('signature'));
        $validatedData['signature'] = $signaturePath;
        
    }
    $validatedData['signed_by'] = $request->signed_by;

    // dd($validatedData);

    $formData = OrderHelper::prepare($validatedData);
    //   dd($formData);
        $order = OrderHelper::orderTransaction($formData);
        \App\Helpers\OrderPayment::create($order, $request);
        return redirect()->route('orders')->with('success', __('model_created', ['model' => __choice('Order', 1)]));
    }
private function storeBase64Image($base64Image, $folder)
{
    $image = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
    $image = str_replace(' ', '+', $image);
    $imageData = base64_decode($image);

    $filename = $folder . '/' . uniqid() . '.png';
    Storage::disk('public')->put($filename, $imageData);

    return $filename;
}

  private function storeSignature($signatureFile)
{
    try {
        Log::info('Signature file received: ' . $signatureFile->getClientOriginalName());
        Log::info('File size: ' . $signatureFile->getSize());
        Log::info('MIME type: ' . $signatureFile->getMimeType());
        
        // Check if file is actually an image
        if (!str_starts_with($signatureFile->getMimeType(), 'image/')) {
            Log::error('Invalid file type: ' . $signatureFile->getMimeType());
            return null;
        }
        
        // Generate a unique filename with proper extension
        $extension = $signatureFile->getClientOriginalExtension() ?: 'png';
        $fileName = 'signature_' . time() . '_' . uniqid() . '.' . $extension;
        
        // Store the file using Laravel's built-in methods
        $path = $signatureFile->storeAs('signatures', $fileName, 'public');
        
        Log::info('Signature stored at: ' . $path);
        Log::info('File exists: ' . (Storage::disk('public')->exists($path) ? 'yes' : 'no'));
        
        return $path;
        
    } catch (\Exception $e) {
        Log::error('Error storing signature: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        return null;
    }
}
//     private function storeBase64Image($base64Image, $folder)
// {
//     $image = str_replace('data:image/png;base64,', '', $base64Image);
//     $image = str_replace(' ', '+', $image);
//     $imageData = base64_decode($image);

//     $filename = $folder.'/'.uniqid().'.png';
//     Storage::disk('public')->put($filename, $imageData);
    
//     return $filename;
// }
    public function update(OrderRequest $request, Order $order)
    {
        $this->authorize('update', $order);
        $form = $request->validated();
        $data = OrderHelper::prepare($form);
        $order = OrderHelper::orderTransaction($data, $order);
        return back()->with('success', __('model_updated', ['model' => __choice('Order', 1)]));
    }
}   
