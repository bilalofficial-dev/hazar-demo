<?php

namespace App\Http\Controllers;

use App\Models\Dress;
use Illuminate\Http\Request;

class DressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    //     public function search(Request $request)
    // {
    //     return Dress::when($request->search, function($query) use ($request) {
    //             $query->where('code', 'like', '%'.$request->search.'%')
    //                 ->orWhere('name', 'like', '%'.$request->search.'%');
    //         })
    //         ->when($request->customer_id, function($query) use ($request) {
    //             $query->where('customer_id', $request->customer_id);
    //         })
    //         ->orderBy('code')
    //         ->limit(20)
    //         ->get();
    // }

    public function search(Request $request)
{
    $query = Dress::query();

    // Only apply search if search term is provided
    if ($request->search && trim($request->search) !== '') {
        $query->where(function($q) use ($request) {
            $q->where('code', 'like', '%'.$request->search.'%')
              ->orWhere('name', 'like', '%'.$request->search.'%');
        });
    }

    return $query->orderBy('code')->get(); // Remove limit to get all dresses
}

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
//    public function store(Request $request)
// {
//     // dd($request);
//     // Validate the request data
//     $validated = $request->validate([
//         // 'customer_id' => 'required|exists:users,id',
//         'code' => 'required|string|max:50|unique:dresses,code',
//         'name' => 'nullable|string|max:100',
//         'description' => 'nullable|string',
//         'color' => 'nullable|string|max:50',
//         'fabric' => 'nullable|string|max:100',
//         'style' => 'nullable|string|max:100',
//          'ajax'            => 'nullable',
//         // 'measurements' => 'nullable|array'
//     ]);

//     try {
//         // Create the dress
//         $dress = Dress::create($validated);

//         // Return the created dress with success response
//         // if ($validated['ajax'] ?? false) {
//             return response()->json($dress);
//         // }
//         // return redirect()->route('dresses')->with('success', __('model_created', ['model' => __choice('Customer', 1)]));

//     } catch (\Exception $e) {
//         // Return error response if something goes wrong
//         return response()->json([
//             'success' => false,
//             'message' => 'Failed to create dress',
//             'error' => $e->getMessage()
//         ], 500);
//     }
// }
public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:dresses,code',
            'name' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:50',
            'fabric' => 'nullable|string|max:100',
            'style' => 'nullable|string|max:100',
            'customer_id' => 'nullable|exists:users,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'ajax' => 'nullable|boolean',
        ]);

        try {
            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('dresses', 'public');
                $validated['image'] = $imagePath;
            }

            // Create the dress
            $dress = Dress::create($validated);

            // Load image URL for response
            $dress->image_url = $dress->image ? Storage::disk('public')->url($dress->image) : null;

            // Return appropriate response based on request type
            if ($request->ajax) {
                return response()->json([
                    'success' => true,
                    'dress' => $dress,
                    'message' => 'Dress created successfully'
                ]);
            }

            return redirect()->back()->with('success', 'Dress created successfully');

        } catch (\Exception $e) {
            if ($request->ajax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create dress',
                    'error' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to create dress: ' . $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Dress  $dress
     * @return \Illuminate\Http\Response
     */
    public function show(Dress $dress)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Dress  $dress
     * @return \Illuminate\Http\Response
     */
    public function edit(Dress $dress)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dress  $dress
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dress $dress)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Dress  $dress
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dress $dress)
    {
        //
    }
}
