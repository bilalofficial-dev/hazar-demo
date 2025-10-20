<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Resources\{CustomerCollection, TransactionCollection};

class CustomerController extends Controller
{
    public function create()
    {
        return Inertia::render('Customers/Create');      
    }

    public function delete(Customer $customer)
    {
        $customer->forceDelete();
        return redirect()->to('/customers')->with('success', __('model_deleted', ['model' => __choice('Customer', 1)]));
    }

    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists() || $customer->payments()->exists()) {
            return back()->with('error', __('model_can_not_deleted', ['model' => __choice('Customer', 1), 'data' => __choice('Order', 2)]));
        }
        $customer->delete();
        return back()->with('success', __('model_deleted', ['model' => __choice('Customer', 1)]));
    }

    // public function edit(Customer $customer)
    // {
    //     return Inertia::render('Customers/Edit', [
    //         'customer' => [
    //             'id'           => $customer->id,
    //             'name'         => $customer->name,
    //             'email'        => $customer->email,
    //             'phone'        => $customer->phone,
    //             'address'      => $customer->address,
    //             'deleted_at'   => $customer->deleted_at,
    //             'description'  => $customer->description,
    //              'whatsapp_number' => $customer->whatsapp_number, 
    //             'customer_type' => $customer->customer_type,
    //         //  On Call fields
    //         'on_call_booking_type'           => $customer->on_call_booking_type,
    //         'on_call_event_type'             => $customer->on_call_event_type,
    //         'on_call_event_date'             => $customer->on_call_event_date,
    //         'on_call_appointment_datetime'   => $customer->on_call_appointment_datetime,

    //         //  Walk-in fields
    //         'walk_in_booking_type'           => $customer->walk_in_booking_type,
    //         'walk_in_event_type'             => $customer->walk_in_event_type,
    //         'walk_in_event_date'             => $customer->walk_in_event_date,
    //         'walk_in_arrival_date'           => $customer->walk_in_arrival_date,

    //         // Other
    //         'deleted_at'                     => $customer->deleted_at,
    //             'measurements' => $customer->measurements()->with('service:id,name')->orderBy('name')->get()->map->only('id', 'name', 'measurement', 'service'),
    //         ],
    //     ]);
    // }

    public function edit(Customer $customer)
{
    $data = [
        'customer' => [
            'id'           => $customer->id,
            'name'         => $customer->name,
            'email'        => $customer->email,
            'phone'        => $customer->phone,
            'address'      => $customer->address,
            'deleted_at'   => $customer->deleted_at,
            'description'  => $customer->description,
            'whatsapp_number' => $customer->whatsapp_number,
            'customer_type'   => $customer->customer_type,
            // On Call fields
            'on_call_booking_type'         => $customer->on_call_booking_type,
            'on_call_event_type'           => $customer->on_call_event_type,
            'on_call_event_date'           => $customer->on_call_event_date,
            'on_call_appointment_datetime' => $customer->on_call_appointment_datetime,
            // Walk-in fields
            'walk_in_booking_type' => $customer->walk_in_booking_type,
            'walk_in_event_type'   => $customer->walk_in_event_type,
            'walk_in_event_date'   => $customer->walk_in_event_date,
            'walk_in_arrival_date' => $customer->walk_in_arrival_date,
            // Measurements
            'measurements' => $customer->measurements()
                ->with('service:id,name')
                ->orderBy('name')
                ->get()
                ->map->only('id', 'name', 'measurement', 'service'),
        ],
    ];

    // dd($data); 
    return Inertia::render('Customers/Edit', $data);
}

    // public function form(Request $request)
    // {
    //     return $request->validate([
    //         'name'            => 'required|max:250',
    //         'phone'           => 'required|max:50',
    //            'whatsapp_number' => 'nullable|string|max:20',
    //     'customer_type' => 'required|in:regular,on_call,walk_in',
    //         'address'         => 'nullable|max:250',
    //         'description'     => 'nullable|max:250',
    //         'opening_balance' => 'nullable|numeric',
    //         'email'           => 'nullable|max:50|email',
    //         // 'ajax'            => 'nullable',
    //               // On-Call Appointment validation
    //     'on_call_booking_type'  => 'required_if:customer_type,on_call|in:dress,service',
    //     'on_call_event_type'    => 'required_if:customer_type,on_call|in:wedding,birthday,anniversary,other',
    //     'on_call_event_date'    => 'required_if:customer_type,on_call|nullable|date',
    //     'on_call_appointment_datetime' => 'required_if:customer_type,on_call|date',

    //     // Walk-in Customer validation
    //     'walk_in_booking_type'  => 'required_if:customer_type,walk_in|in:rent_dress,sale_dress,service',
    //     'walk_in_event_type'    => 'required_if:customer_type,walk_in|in:wedding,birthday,anniversary,other',
    //     'walk_in_event_date'    => 'required_if:customer_type,walk_in|nullable|date',
    //     'walk_in_arrival_date'  => 'required_if:customer_type,walk_in|nullable|date',
    //     ]);
    // }
public function form(Request $request)
{
    return $request->validate([
        'name'            => 'required|max:250',
        'phone'           => 'required|max:50',
        'whatsapp_number' => 'nullable|string|max:20',
        'customer_type'   => 'required|in:regular,on_call,walk_in',
        'address'         => 'nullable|max:250',
        'description'     => 'nullable|max:250',
        'opening_balance' => 'nullable|numeric',
        'email'           => 'nullable|max:50|email',

        // On-Call Appointment validation
        'on_call_booking_type'         => 'nullable|required_if:customer_type,on_call|in:dress,service',
        'on_call_event_type'           => 'nullable|required_if:customer_type,on_call|in:wedding,birthday,anniversary,other',
        'on_call_event_date'           => 'nullable|required_if:customer_type,on_call|date',
        'on_call_appointment_datetime' => 'nullable|required_if:customer_type,on_call|date',

        // Walk-in Customer validation
        'walk_in_booking_type' => 'nullable|required_if:customer_type,walk_in|in:rent_dress,sale_dress,service',
        'walk_in_event_type'   => 'nullable|required_if:customer_type,walk_in|in:wedding,birthday,anniversary,other',
        'walk_in_event_date'   => 'nullable|required_if:customer_type,walk_in|date',
        'walk_in_arrival_date' => 'nullable|required_if:customer_type,walk_in|date',
    ]);
}

    public function index(Request $request)
    {
        $filters = $request->all('search', 'trashed');
        return Inertia::render('Customers/Index', [
            'filters'   => $filters,
            'customers' => new CustomerCollection(
                Customer::with('journal')->filter($filters)->latest()->paginate()->withQueryString()
            ),
        ]);
    }

    public function restore(Customer $customer)
    {
        $customer->restore();
        return back()->with('success', __('model_restored', ['model' => __choice('Customer', 1)]));
    }

    public function sms(Request $request, Customer $customer)
    {
        $user = $request->user();
        if (!$user->owner && !$user->can_sms) {
            return back()->with('success', __('You are not allowed to access the resource.'));
        }
        $v = $request->validate(['text' => 'required|string']);
        log_activity(__('User is trying to send sms.'), ['sms' => $v['text'], 'user' => $user], $customer);
        if (notDemo()) {
            $result = false;
            try {
                $customer->notify(new \App\Notifications\SendSMS($customer, $v['text']));
                log_activity(__('User has sent sms.'), ['sms' => $v['text'], 'user' => $user], $customer);
                $result = true;
            } catch (\Exception $e) {
                $error = $e->getMessage();
            }
            return response()->json(['success' => $result, 'error' => $error ?? '']);
        }
        return response()->json(['success' => false, 'error' => __('This actions is not allowed on the demo.')]);
    }

    public function store(Request $request)
    {
        $v = $this->form($request);
        $c = Customer::create($v);
        if ($v['ajax'] ?? false) {
            return response()->json($c);
        }
        return redirect()->route('customers')->with('success', __('model_created', ['model' => __choice('Customer', 1)]));
    }

    public function transactions(Request $request, Customer $customer)
    {
        if (!$request->user()->owner) {
            return back()->with('error', __('You are not allowed to access the resource.'));
        }
        $filters = $request->all('search');
        return Inertia::render('Customers/Transactions', [
            'filters'      => $filters,
            'transactions' => new TransactionCollection(
                $customer->journal->transactions()->filter($filters)->latest()->paginate()->withQueryString()
            ),
            // 'transactions' => $customer->journal->transactions()
            //     ->latest()->filter($request->only('search'))
            //     ->paginate()->withQueryString()
            // ->paginate($request->user()->account->per_page)
            // ->transform(function ($transaction) use ($customer) {
            //     return [
            //         'id'           => $transaction->id,
            //         'created_at'   => $transaction->created_at,
            //         'debit'        => ($transaction->debit / 100),
            //         'credit'       => ($transaction->credit / 100),
            //         'type'         => $transaction->type,
            //         'subject_type' => $transaction->subject_type,
            //         'subject_id'   => $transaction->subject_id,
            //         'customer_id'  => $customer->id,
            //     ];
            // }),
        ]);
    }

    public function update(Request $request, Customer $customer)
    {
        $v = $this->form($request);
        $customer->update($v);
        return back()->with('success', __('model_updated', ['model' => __choice('Customer', 1)]));
    }
}
