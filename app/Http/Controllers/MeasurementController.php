<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Measurement;
use Illuminate\Http\Request;
use App\Http\Requests\MeasurementRequest;
use App\Http\Resources\MeasurementCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MeasurementController extends Controller
{

    // public function physical($id)
    // {
    //     try {
    //         $measurement = Measurement::findOrFail($id);
            
    //         $measurements = $measurement->measurements 
    //             ? json_decode($measurement->measurements, true)
    //             : null;

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'measurement' => $measurement,
    //                 'physical_data' => $measurements
    //             ]
    //         ], 200);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Measurement not found',
    //             'error' => $e->getMessage()
    //         ], 404);
    //     }
    // }

    public function editPhysical($id)
{
    $measurement = Measurement::findOrFail($id);

    // Decode JSON if exists
    $measurementData = $measurement->measurement
        ? json_decode($measurement->measurement, true)
        : null;

    return Inertia::render('Measurements/EditPhysicalMeasurement', [
        'id' => $id,
        'measurement' => $measurement,
        'existingData' => $measurementData,
    ]);
}

public function updatePhysical(Request $request, Measurement $measurement)
{

    try {
        DB::beginTransaction();

        $validator = Validator::make($request->all(), [
            'sizeDate' => 'required|date',
            'celioNo' => 'required|string|max:255',
            'shoulderDetail' => 'required|string|in:on,off,edge',
            'leftItems' => 'required|array',
            'rightItems' => 'required|array',
            'dateReceived' => 'nullable|date',
            'dateStarted' => 'nullable|date',
            'dateFinished' => 'nullable|date',
            'tailor' => 'nullable|string|max:255',
            'customerService' => 'nullable|string|max:255',
            'designer' => 'nullable|string|max:255',
            'additionalNotes' => 'nullable|string',
            'clientSignature' => 'nullable|string',
            'salesSignature' => 'nullable|string',
        ]);
    // dd($validator);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();
    // dd($validated);

        // ✅ Structure the updated JSON
        $measurementData = [
            'basic_info' => [
                'size_date' => $validated['sizeDate'],
                'calico_no' => $validated['celioNo'],
                'shoulder_detail' => $validated['shoulderDetail'],
            ],
            'physical_measurements' => [
                'left_side' => $this->processMeasurementItems($validated['leftItems']),
                'right_side' => $this->processMeasurementItems($validated['rightItems']),
            ],
            'additional_info' => [
                'dates' => [
                    'received' => $validated['dateReceived'] ?? null,
                    'started' => $validated['dateStarted'] ?? null,
                    'finished' => $validated['dateFinished'] ?? null,
                ],
                'personnel' => [
                    'tailor' => $validated['tailor'] ?? null,
                    'customer_service' => $validated['customerService'] ?? null,
                    'designer' => $validated['designer'] ?? null,
                ],
                'notes' => $validated['additionalNotes'] ?? null,
            ],
            'signatures' => [
                'client' => $validated['clientSignature'] ?? null,
                'sales' => $validated['salesSignature'] ?? null,
            ],
            'metadata' => [
                'updated_at' => now()->toDateTimeString(),
            ],
        ];

        // dd($measurementData);

        // ✅ Update JSON column and timestamp
        $measurement->update([
            'measurement' => json_encode($measurementData, JSON_PRETTY_PRINT),
            'is_measurement' => 1,
            'updated_at' => now(),
        ]);

        DB::commit();
       if ($request->ajax() || $request->wantsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Measurements  data update  successfully!',
        'redirect' => route('measurements'),
    ]);
}
        return redirect()
            ->route('measurements', $measurement->id)
            ->with('success', 'Physical measurements updated successfully!');

    } catch (\Exception $e) {
        // dd($e);
        DB::rollBack();
        Log::error('Error updating physical measurements: ' . $e->getMessage());

        return redirect()->back()
            ->with('error', 'Failed to update physical measurements: ' . $e->getMessage())
            ->withInput();
    }
}

    public function physical($id)
{
    // return Inertia::render('Measurements/PhysicalMeasurements');
      $measurement = Measurement::findOrFail($id);
            
            // Get existing measurements data if any
            $measurementsData = $measurement->measurement 
                ? json_decode($measurement->measurement, true)
                : null;

            return Inertia::render('Measurements/PhysicalMeasurements', [
                'id' => $id, // Pass the ID explicitly
                'measurement' => $measurement, // Pass the entire measurement object
                // 'existingData' => $measurementsData,
            ]);
}

     public function savePhysical(Request $request, Measurement $measurement)
    {
        // dd($request);
        $this->sending = true;
        
        try {
            DB::beginTransaction();

            // Validate the basic required fields
            $validator = Validator::make($request->all(), [
                'sizeDate' => 'required|date',
                'celioNo' => 'required|string|max:255',
                'shoulderDetail' => 'required|string|in:on,off,edge',
                'leftItems' => 'required|array',
                'rightItems' => 'required|array',
                'dateReceived' => 'nullable|date',
                'dateStarted' => 'nullable|date',
                'dateFinished' => 'nullable|date',
                'tailor' => 'nullable|string|max:255',
                'customerService' => 'nullable|string|max:255',
                'designer' => 'nullable|string|max:255',
                'additionalNotes' => 'nullable|string',
                'clientSignature' => 'nullable|string',
                'salesSignature' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $validated = $validator->validated();

            // Prepare the measurement data for JSON storage
            $measurementData = [
                'basic_info' => [
                    'size_date' => $validated['sizeDate'],
                    'calico_no' => $validated['celioNo'],
                    'shoulder_detail' => $validated['shoulderDetail'],
                ],
                'physical_measurements' => [
                    'left_side' => $this->processMeasurementItems($validated['leftItems']),
                    'right_side' => $this->processMeasurementItems($validated['rightItems']),
                ],
                'additional_info' => [
                    'dates' => [
                        'received' => $validated['dateReceived'] ?? null,
                        'started' => $validated['dateStarted'] ?? null,
                        'finished' => $validated['dateFinished'] ?? null,
                    ],
                    'personnel' => [
                        'tailor' => $validated['tailor'] ?? null,
                        'customer_service' => $validated['customerService'] ?? null,
                        'designer' => $validated['designer'] ?? null,
                    ],
                    'notes' => $validated['additionalNotes'] ?? null,
                ],
                'signatures' => [
                    'client' => $validated['clientSignature'] ?? null,
                    'sales' => $validated['salesSignature'] ?? null,
                ],
                'metadata' => [
                    'created_at' => now()->toDateTimeString(),
                    'updated_at' => now()->toDateTimeString(),
                ]
            ];
                //   dd($measurementData);

            // Update the measurement record with JSON data
            $measurement->update([
           'measurement' => json_encode($measurementData, JSON_PRETTY_PRINT),
                // 'calico_no' => $validated['calicoNo'],
                // 'size_date' => $validated['sizeDate'],
                'is_measurement' => 1,
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Physical measurements saved successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving physical measurements: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to save physical measurements: ' . $e->getMessage())
                ->withInput();
        } finally {
            $this->sending = false;
        }
    }

    /**
     * Process measurement items to ensure consistent format
     */
    private function processMeasurementItems(array $items): array
    {
        $processed = [];
        
        foreach ($items as $item) {
              $imagePath = null;

            // Save base64 image if provided
            if (!empty($item['image'])) {
                if (str_starts_with($item['image'], 'data:image/')) {
                    $imagePath = $this->saveBase64Image($item['image']);
                } else {
                    $imagePath = $item['image']; // already existing image path
                }
            }
            $processed[] = [
                'label' => $item['label'] ?? '',
                'cm' => $this->formatMeasurementValue($item['cm'] ?? null),
                'inches' => $this->formatMeasurementValue($item['inches'] ?? null),
                'notes' => $item['notes'] ?? '',
                'image' => $imagePath,
                'has_data' => $this->hasMeasurementData($item),
                'updated_at' => now()->toDateTimeString(),
            ];
        }
        
        return $processed;
    }

    /**
     * Format measurement value to ensure consistency
     */

     private function saveBase64Image(?string $imageData): ?string
    {
        if (!$imageData) return null;

        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $image = substr($imageData, strpos($imageData, ',') + 1);
            $extension = strtolower($type[1]);
        } else {
            $image = $imageData;
            $extension = 'png';
        }

        $image = str_replace(' ', '+', $image);
        $imageName = 'measurement_' . uniqid() . '.' . $extension;
        $path = 'measurements_images/' . $imageName;

        Storage::disk('public')->put($path, base64_decode($image));

        return 'storage/' . $path;
    }
    private function formatMeasurementValue($value)
    {
        if ($value === null || $value === '' || $value === 'null') {
            return null;
        }
        
        // Handle both string and numeric values
        $floatValue = floatval($value);
        return $floatValue > 0 ? round($floatValue, 2) : null;
    }

    /**
     * Check if measurement item has any data
     */
    private function hasMeasurementData(array $item): bool
    {
        // $hasCm = isset($item['cm']) && $item['cm'] !== null && $item['cm'] !== '' && floatval($item['cm']) > 0;
        // $hasInches = isset($item['inches']) && $item['inches'] !== null && $item['inches'] !== '' && floatval($item['inches']) > 0;
        // $hasNotes = !empty(trim($item['notes'] ?? ''));
        
        // return $hasCm || $hasInches || $hasNotes;
          $hasCm = isset($item['cm']) && $item['cm'] !== null && $item['cm'] !== '' && floatval($item['cm']) > 0;
        $hasInches = isset($item['inches']) && $item['inches'] !== null && $item['inches'] !== '' && floatval($item['inches']) > 0;
        $hasNotes = !empty(trim($item['notes'] ?? ''));
        $hasImage = !empty($item['image']);

        return $hasCm || $hasInches || $hasNotes || $hasImage;
    }

    public function create()
    {
        return Inertia::render('Measurements/Create', [
            'icustomers' => Customer::selectRaw('id as value, name as label, id')->with('measurements')->take(20)->get(),
            'iservices'  => Service::select(['id as value', 'name as label', 'id'])->with('measurementFields')->active()->take(20)->get(),
        ]);
    }

    public function delete(Measurement $measurement)
    {
        $measurement->forceDelete();
        return redirect()->to('/measurements')->with('success', __('model_deleted', ['model' => __choice('Measurement', 1)]));
    }

    public function destroy(Measurement $measurement)
    {
        if ($measurement->orderServices()->exists()) {
            return back()->with('error', __('model_can_not_deleted', ['model' => __choice('Measurement', 1), 'data' => __choice('Order', 2)]));
        }
        $measurement->delete();
        return back()->with('success', __('model_deleted', ['model' => __choice('Measurement', 1)]));
    }

    public function edit(Measurement $measurement)
    {
        return Inertia::render('Measurements/Edit', [
            'measurement' => [
                'id'               => $measurement->id,
                'name'             => $measurement->name,
                'deleted_at'       => $measurement->deleted_at,
                'measurement'      => $measurement->measurement,
                'extra_attributes' => $measurement->extra_attributes,
                'customer'         => $measurement->customer()->first(['id', 'name', 'phone']),
                'service'          => $measurement->service()->with('measurementFields')->first(['id', 'name', 'price']),
            ],
            'iservices' => Service::select(['id as value', 'name as label', 'id'])->with('measurementFields')->active()->take(20)->get(),
        ]);
    }

    // public function index(Request $request)
    // {
    //     $filters = $request->all('search', 'trashed');
    //     return Inertia::render('Measurements/Index', [
    //         'filters'      => $filters,
    //         'measurements' => new MeasurementCollection(
    //             Measurement::filter($filters)->latest()->paginate()->withQueryString()
    //         ),
    //     ]);
    // }

//       public function index(Request $request)
//     {
//         $filters = $request->only(['search', 'trashed']);

//         $measurements = Measurement::with([
//             'order' => fn ($q) => $q
//                 ->withoutGlobalScopes()
//                 ->with(['finalDress', 'assignedTo:id,name,phone']),
//             'customer:id,name,phone',
//             'user:id,name',
//         ])
//             ->filter($filters)
//             ->latest()
//             ->paginate()
//             ->withQueryString();
//         // dd($measurements);
//         // return Inertia::render('Measurements/Index', [
//         //     'filters'      => $filters,
//         //     'measurements' => new MeasurementCollection($measurements),
//         // ]);

// //         return response()->json(new MeasurementCollection(
// //     Measurement::with(['order', 'customer', 'user'])->latest()->paginate()
// // ));
// return Inertia::render('Measurements/Index', [
//     'filters' => $filters,
//     'measurements' => new MeasurementCollection(
//         Measurement::filter($filters)
//             ->with(['order.finalDress', 'order.assignedTo', 'customer', 'user'])
//             ->latest()
//             ->paginate()
//             ->withQueryString()
//     ),
// ]);



//     }
public function index(Request $request)
{
    $filters = $request->only(['search', 'trashed']);

    $measurements = Measurement::with([
        'order' => fn ($q) => $q
            ->withoutGlobalScopes()
            ->with(['finalDress', 'assignedTo:id,name,phone']),
        'customer:id,name,phone',
        'user:id,name',
    ])
    ->filter($filters)
    ->latest()
    ->paginate()
    ->withQueryString();
// dd($measurements);
    return Inertia::render('Measurements/Index', [
        'filters' => $filters,
        'measurements' => new MeasurementCollection($measurements),
    ]);
}

//   public function physical(Measurement $measurement)
//     {
//         // Load the measurement with relationships
//         $measurement->load([
//             'order.finalDress',
//             'customer',
//             'user'
//         ]);

//         return Inertia::render('Measurements/Physical', [
//             'measurement' => new MeasurementCollection($measurement),
//         ]);
//     }

//     public function customization(Measurement $measurement)
//     {
//         // Load the measurement with relationships
//         $measurement->load([
//             'order.finalDress',
//             'customer',
//             'user'
//         ]);

//         return Inertia::render('Measurements/Customization', [
//             'measurement' => new MeasurementCollection($measurement),
//         ]);
//     }


public function customization($id)
{
      $measurement = Measurement::findOrFail($id);
            
            // Get existing measurements data if any
            $measurementsData = $measurement->customization 
                ? json_decode($measurement->customization, true)
                : null;

            return Inertia::render('Measurements/CustomizationForm', [
                'id' => $id, // Pass the ID explicitly
                'measurement' => $measurement, // Pass the entire measurement object
                // 'existingData' => $measurementsData,
            ]);
    return Inertia::render('Measurements/CustomizationForm');
}

public function editCustomization($id)
{
    $measurement = Measurement::findOrFail($id);

    // Decode JSON from customization column if it exists
    $customizationData = $measurement->customization
        ? json_decode($measurement->customization, true)
        : null;

    return Inertia::render('Measurements/EditCustomization', [
        'id' => $id,
        'measurement' => $measurement,
        'existingData' => $customizationData,
    ]);
}

public function updateCustomization(Request $request, Measurement $measurement)
{
    try {
        DB::beginTransaction();

        $validator = Validator::make($request->all(), [
            'accessories' => 'required|array',
            'bodice' => 'required|array',
            'illusion' => 'required|array',
            'sleeves' => 'required|array',
            'offShoulder' => 'required|array',
            'skirt' => 'required|array',
            'veil' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        // Prepare updated data
        $customizationData = [
            'accessories' => $validated['accessories'],
            'bodice' => $validated['bodice'],
            'illusion' => $validated['illusion'],
            'sleeves' => $validated['sleeves'],
            'off_shoulder' => $validated['offShoulder'],
            'skirt' => $validated['skirt'],
            'veil' => $validated['veil'],
            'metadata' => [
                'updated_at' => now()->toDateTimeString(),
            ],
        ];

        // Update only customization JSON
        $measurement->update([
            'customization' => json_encode($customizationData, JSON_PRETTY_PRINT),
            'updated_at' => now(),
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Customization updated successfully!',
            'redirect' => route('measurements'),
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating customization: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update customization: ' . $e->getMessage(),
        ], 500);
    }
}

public function saveCustomization(Request $request, Measurement $measurement)
{
    // dd($request);
    $this->sending = true;

    try {
        DB::beginTransaction();

        // Basic validation
        $validator = Validator::make($request->all(), [
            'accessories' => 'required|array',
            'bodice' => 'required|array',
            'illusion' => 'required|array',
            'sleeves' => 'required|array',
            'offShoulder' => 'required|array',
            'skirt' => 'required|array',
            'veil' => 'required|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
// dd($validated);
        // Build customization JSON structure
        $customizationData = [
            'accessories' => $validated['accessories'],
            'bodice' => $validated['bodice'],
            'illusion' => $validated['illusion'],
            'sleeves' => $validated['sleeves'],
            'off_shoulder' => $validated['offShoulder'],
            'skirt' => $validated['skirt'],
            'veil' => $validated['veil'],
            'metadata' => [
                'created_at' => now()->toDateTimeString(),
                'updated_at' => now()->toDateTimeString(),
            ],
        ];
// dd($customizationData);

        // Save JSON in customization column
        $measurement->update([
            'customization' => json_encode($customizationData, JSON_PRETTY_PRINT),
            'is_customization' => 1,
            'updated_at' => now(),
        ]);

        DB::commit();
if ($request->ajax() || $request->wantsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Customization data saved successfully!',
        'redirect' => route('measurements'),
    ]);
}
       return redirect()
    ->route('measurements')
    ->with('success', 'Customization data saved successfully!');


    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saving customization: ' . $e->getMessage());

        return redirect()->back()
            ->with('error', 'Failed to save customization: ' . $e->getMessage())
            ->withInput();
    } finally {
        $this->sending = false;
    }
}

    public function restore(Measurement $measurement)
    {
        $measurement->restore();
        return back()->with('success', __('model_restored', ['model' => __choice('Measurement', 1)]));
    }

    public function show(Request $request, Measurement $measurement, $hash)
    {
        if (md5($measurement->name) != $hash) {
            abort(404);
        }

        $measurement->load(['account', 'customer', 'user:id,name']);
        if ($request->ajax) {
            return $measurement;
        }
        return Inertia::render('Measurements/Show', [
            'modal'       => false,
            'measurement' => $measurement->toArray(),
        ]);
    }

    public function store(MeasurementRequest $request)
    {
        $v = $request->validated();
        $m = Measurement::create($v);
        if ($v['ajax'] ?? false) {
            return response()->json($m);
        }
        return redirect()->route('measurements')->with('success', __('model_created', ['model' => __choice('Measurement', 1)]));
    }

    public function update(MeasurementRequest $request, Measurement $measurement)
    {
        $v = $request->validated();
        $measurement->update($v);
        return back()->with('success', __('model_updated', ['model' => __choice('Measurement', 1)]));
    }
}
