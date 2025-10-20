<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Prova;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProvaController extends Controller
{
    //

// public function create()
// {
//     return Inertia::render('prova/Create');
// }

// public function index()
// {
//     // return Inertia::render('prova/Index');
//      $provas = Prova::with([
//             'order.customer', 
//             'order.dress'
//         ])
//         ->latest()
//         ->paginate(10)
//         ->through(function ($prova) {
//             return [
//                 'id' => $prova->id,
//                 'order_id' => $prova->order->id ?? null,
//                 'order_reference' => $prova->order->reference ?? '—',
//                 'customer_name' => $prova->order->customer->name ?? '—',
//                 'customer_phone' => $prova->order->customer->phone ?? '—',
//                 'dress_code' => $prova->order->dress->code ?? '—',
//                 'event' => $prova->order->description ?? '—',
//                 'prova_no' => $prova->prova_no,
//                 'prova_date' => $prova->prova_date ? $prova->prova_date->format('M d, Y') : '—',
//             ];
//         });

//         return Inertia::render('prova/Index', [
//             'provas' => $provas,
//         ]);
// }

public function index()
{
  $provas = Prova::with(['order.customer', 'order.dress'])
    ->latest()
    ->paginate(10);

$provas->getCollection()->transform(function ($prova) {
    return [
        'id' => $prova->id,
        'order_id' => $prova->order->id ?? null,
        'order_reference' => $prova->order->reference ?? '—',
        'customer_name' => $prova->order->customer->name ?? '—',
        'customer_phone' => $prova->order->customer->phone ?? '—',
        'dress_code' => $prova->order->dress->code ?? '—',
        'event' => $prova->order->description ?? '—',
        'order_photo' => $prova->order->order_photo ?? '—',
        'prova_no' => $prova->prova_no,
        'prova_date' => $prova->prova_date
            ? \Carbon\Carbon::parse($prova->prova_date)->format('M d, Y')
            : '—',
    ];
});
// dd($provas);
return Inertia::render('prova/Index', [
    'provas' => $provas,
]);

}

 public function create()
    {
 $orders = Order::select('id', 'reference', 'customer_id')
        ->with('customer:id,name')
        ->get();
        return Inertia::render('prova/Create', [
            'orders' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'prova_no' => 'required|string',
            'prova_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Prova::create($validated);
if ($request->ajax() || $request->wantsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Customization data saved successfully!',
        'redirect' => route('prova'),
    ]);
}
        return redirect()->route('prova')
            ->with('success', 'Prova created successfully.');
    }

    //   public function edit(Prova $prova)
    // {
    //     $orders = Order::select('id', 'reference', 'customer_id')
    //         ->with('customer:id,name')
    //         ->get();

    //     return Inertia::render('prova/Edit', [
    //         'prova' => $prova,
    //         'orders' => $orders,
    //     ]);
    // }
public function edit($id)
{
    $prova = Prova::findOrFail($id);

    $orders = Order::select('id', 'reference', 'customer_id')
        ->with('customer:id,name')
        ->get();

    return Inertia::render('prova/Edit', [
        'prova' => $prova,
        'orders' => $orders,
    ]);
}


    public function update(Request $request, Prova $prova)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'prova_no' => 'required|string',
            'prova_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $prova->update($validated);

        return redirect()->route('prova')
            ->with('success', 'Prova updated successfully.');
    }

    public function show(Prova $prova)
    {
        $prova->load('order.customer', 'order.dress');

        return Inertia::render('prova/Show', [
            'prova' => $prova,
        ]);
    }
 public function destroy(Prova $prova)
    {
        $prova->delete();

        return back()->with('success', 'Prova deleted successfully.');
    }
}
