<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'discount'      => 'nullable',
            'priority'      => 'nullable',
            'add_payment'   => 'nullable',
            'taxes'         => 'nullable|array',
            'photo'         => 'nullable|image',
            'description'          => 'nullable|max:250',
            'delivery_date' => 'required|date',
            // 'delivery_date' => 'required|date_format:Y-m-d',
            'assigned_to' => 'nullable|numeric|exists:users,id',
            // 'customer_id' => 'required|numeric|exists:customers,id',
            'customer_id' => ['required', Rule::exists('customers', 'id')->where(function ($query) {
                $query->where('account_id', auth()->user()->account_id);
            })],
            'status'    => 'required|string|in:Received,Preparing,Ready,Completed',
            'reference' => 'nullable|max:250|unique:orders,reference' . ($this->route('order') ? ',' . $this->route('order')->id . ',id' : ''),

            'services' => 'min:1|array',
            // 'services.*.id' => 'nullable',
            'services.*.id' => ['nullable', Rule::exists('services', 'id')->where(function ($query) {
                $query->where('account_id', auth()->user()->account_id);
            })],
            'services.*.qty'            => 'required|numeric',
            'services.*.price'          => 'required|numeric',
            'services.*.code'           => 'required|string',
            'services.*.name'           => 'required|string',
            'services.*.service_id'     => 'required',
            'services.*.measurement_id' => 'required|exists:measurements,id',
                 'order_date'               => 'nullable|date',
        'size_date'                => 'nullable|date',
        'prova_date'               => 'nullable|date',
        'dress_order_before_date'  => 'nullable|date',
        'dress_order_after_date'   => 'nullable|date',
          'tax_invoice' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'order_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',

'trial_dresses'   => 'nullable',
'trial_dresses.*' => 'integer|exists:dresses,id', // assuming IDs from services table
'final_dress'   => 'nullable|integer|exists:dresses,id',

            // Measurement sections
            'measurementSections' => 'nullable|array',
            'measurementSections.accessories' => 'nullable|array',
            'measurementSections.accessories.enabled' => 'boolean',
            'measurementSections.bodice' => 'nullable|array',
            'measurementSections.bodice.enabled' => 'boolean',
            'measurementSections.illusion' => 'nullable|array',
            'measurementSections.illusion.enabled' => 'boolean',
            'measurementSections.sleeves' => 'nullable|array',
            'measurementSections.sleeves.enabled' => 'boolean',
            'measurementSections.offShoulder' => 'nullable|array',
            'measurementSections.offShoulder.enabled' => 'boolean',
            
            // Accessories
            'accessories' => 'nullable|array',
            'accessories.Crown' => 'nullable|array',
            'accessories.Crown.selected' => 'required|boolean',
            'accessories.Crown.details' => 'nullable|string|max:255',
            'accessories.Veil' => 'nullable|array',
            'accessories.Veil.selected' => 'required|boolean',
            'accessories.Veil.details' => 'nullable|string|max:255',
            'accessories.Headpiece' => 'nullable|array',
            'accessories.Headpiece.selected' => 'required|boolean',
            'accessories.Headpiece.details' => 'nullable|string|max:255',
            'accessories.Bra' => 'nullable|array',
            'accessories.Bra.selected' => 'required|boolean',
            'accessories.Bra.details' => 'nullable|string|max:255',
            'accessories.Sides' => 'nullable|array',
            'accessories.Sides.selected' => 'required|boolean',
            'accessories.Sides.details' => 'nullable|string|max:255',
            'accessories.Others' => 'nullable|array',
            'accessories.Others.selected' => 'required|boolean',
            'accessories.Others.details' => 'nullable|string|max:255',
            
            // Other measurement sections
            'neckline' => 'nullable|array',
            'illusionNeckline' => 'nullable|array',
            'sleeves' => 'nullable|array',
            'offShoulder' => 'nullable|array',
                     // Physical Measurements
            // 'physicalMeasurements' => 'nullable|array',
            // 'physicalMeasurements.*.enabled' => 'required|boolean',
            // 'physicalMeasurements.*.value' => 'nullable|string|max:255',
            // 'physicalMeasurements.*.notes' => 'nullable|string|max:500',
            // 'physicalMeasurements.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
              // Customer acknowledgment
            // 'acknowledged' => 'required|boolean',
            // 'signature' => 'required_if:acknowledged,true|string',
            // 'signed_by' => 'required_if:acknowledged,true|string|max:255',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = $this->validator->validated();
        if (request()->file('photo')) {
            $data['photo_path'] = request()->file('photo')->store('orders_images');
        }
          if ($this->file('tax_invoice')) {
        $data['tax_invoice'] = $this->file('tax_invoice')->store('tax_invoices', 'public');
    }
    if ($this->file('order_photo')) {
        $data['order_photo'] = $this->file('order_photo')->store('photos', 'public');
    }
    // Normalize trial_dresses and final_dress
if (isset($data['trial_dresses']) && is_string($data['trial_dresses'])) {
    $decoded = json_decode($data['trial_dresses'], true);
    $data['trial_dresses'] = is_array($decoded) ? $decoded : [];
}

if (!empty($data['final_dress']) && is_string($data['final_dress']) && is_numeric($data['final_dress'])) {
    $data['final_dress'] = (int) $data['final_dress'];
}

              // Process measurement data
    $measurementFields = [
        'accessories',
        'neckline', 
        'illusionNeckline',
        'sleeves',
        'offShoulder',
        'measurementSections',
        'physicalMeasurements'
    ];

    foreach ($measurementFields as $field) {
        if (isset($data[$field])) {
            // Convert string "1"/"0" to booleans
            $data[$field] = $this->convertMeasurementData($data[$field]);
            
            // Remove null/empty values and convert to JSON
            $cleanedData = $this->cleanMeasurementData($data[$field]);
            $data[$field] = !empty($cleanedData) ? json_encode($cleanedData) : null;
        }
    }
        //    // Handle physical measurements images
        // if (isset($data['physicalMeasurements'])) {
        //     foreach ($data['physicalMeasurements'] as $key => $measurement) {
        //         if (isset($measurement['image']) && $measurement['image'] instanceof \Illuminate\Http\UploadedFile) {
        //             // Store the image and get the path
        //             $path = $measurement['image']->store('measurements', 'public');
        //             $data['physicalMeasurements'][$key]['image'] = $path;
        //         }
        //     }
        // }
            if (isset($data['physicalMeasurements'])) {
        foreach ($data['physicalMeasurements'] as $key => $measurement) {
            if ($this->hasFile("physicalMeasurements.$key.image")) {
                $path = $this->file("physicalMeasurements.$key.image")
                    ->store('measurements', 'public');
                $data['physicalMeasurements'][$key]['image'] = $path;
            }
        }
        $data['physicalMeasurements'] = json_encode($data['physicalMeasurements']);
    }
    return $data;
    }
protected function convertMeasurementData($data)
{
    if (is_array($data)) {
        array_walk_recursive($data, function (&$value) {
            if ($value === "1") $value = true;
            if ($value === "0") $value = false;
            if ($value === "true") $value = true;
            if ($value === "false") $value = false;
        });
    }
    return $data;
}

protected function cleanMeasurementData($data)
{
    if (!is_array($data)) {
        return $data;
    }

    $cleaned = [];
    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $cleanedValue = $this->cleanMeasurementData($value);
            if (!empty($cleanedValue)) {
                $cleaned[$key] = $cleanedValue;
            }
        } elseif ($value !== null && $value !== '' && $value !== []) {
            $cleaned[$key] = $value;
        }
    }

    return $cleaned;
}

    public function withValidator($validator)
    {
        $validator->setImplicitAttributesFormatter(function ($attribute) {
            $attributes = explode('.', $attribute);
            if ('services' == $attributes[0]) {
                if ($attributes[2]) {
                    $relations = explode('_', $attributes[2]);
                    return 'service ' . ($attributes[1] + 1) . ' ' . $relations[0];
                }
                return 'service ' . ($attributes[1] + 1);
            }
               if ('physicalMeasurements' == $attributes[0]) {
                $measurementName = str_replace('_', ' ', $attributes[1]);
                $fieldName = str_replace('_', ' ', $attributes[2]);
                return "{$measurementName} {$fieldName}";
            }
  // Add formatting for measurement fields if needed
            if (in_array($attributes[0], ['accessories', 'neckline', 'illusionNeckline', 'sleeves', 'offShoulder'])) {
                return str_replace('_', ' ', $attribute);
            }
            return $attribute;
        });
    }
}
