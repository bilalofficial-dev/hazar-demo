<?php

namespace App\Helpers;

use App\Models\Measurement;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderHelper
{
    public static function calculateDiscount($discount = 0, $amount = 0)
    {
        if ($discount && $amount) {
            $dis_pos = strpos($discount, '%');
            if ($dis_pos !== false) {
                [$d_value] = explode('%', $discount);
                $discount  = formatDecimal((($amount * (float) $d_value) / 100), 2);
            }
        }
        return $discount;
    }

    public static function calculateTaxes($taxes, $amount, $qty = 1)
    {
        if (empty($taxes)) {
            return null;
        }

        $data                      = [];
        $compoundTaxes             = [];
        $totalNonCompoundTaxAmount = 0;
        foreach ($taxes as $tax) {
            if ($tax['compound']) {
                $compoundTaxes[] = $tax;
            } else {
                $calculated_on = $amount;
                $taxAmount     = formatDecimal($amount * $tax['rate'] / 100);
                $totalNonCompoundTaxAmount += $taxAmount;
                $data[$tax['id']] = ['calculated_on' => $calculated_on, 'amount' => $taxAmount, 'total_amount' => formatDecimal($taxAmount * $qty)];
            }
        }
        foreach ($compoundTaxes as $tax) {
            $calculated_on    = $amount + $totalNonCompoundTaxAmount;
            $taxAmount        = formatDecimal($calculated_on * $tax['rate'] / 100);
            $data[$tax['id']] = ['calculated_on' => $calculated_on, 'amount' => $taxAmount, 'total_amount' => formatDecimal($taxAmount * $qty)];
        }

        return collect($data);
    }

    public static function orderTransaction($data, Order $order = null)
    {
        return DB::transaction(function () use ($data, $order) {
            if ($order) {
                $order->update($data);
                $order->taxes()->detach();
                $order->services->each->delete();
            } else {
                $order = Order::create($data);

                
            }

                  Measurement::create([
                    'order_id'       => $order->id,
                    'customer_id'    => $data['customer_id'] ?? null,
                    'service_id'     => $measurement['service_id'] ?? null,
                    'name'           => $measurement['name'] ?? 'Unnamed',
                    'measurement'    => json_encode($measurement['measurement'] ?? []),
                    'extra_attributes' => $measurement['extra_attributes'] ?? [],
                ]);
            // foreach ($data['services'] as $item) {
            //     $order->services()->create($item);
            // }
            // if ($data['taxes'] && $data['taxes']->isNotEmpty()) {
            //     $order->taxes()->sync($data['taxes']->toArray());
            // }
            return $order;
        });
    }

    // public static function prepare($v)
    // {
    //     // $services = collect($v['services'])->transform(function ($service) {
    //     //     $service['amount'] = formatDecimal(($service['qty'] * $service['price']), 2);
    //     //     return $service;
    //     // });
    //     $services = collect($v['services'])->transform(function ($service) {
    //         if (!isset($service['qty']) || !isset($service['price'])) {
    //             throw new \Exception("Missing qty or price in one of the services.");
    //         }

    //         // ✅ Explicit casting to float
    //         $qty = (float) $service['qty'];
    //         $price = (float) $service['price'];

    //         $service['amount'] = formatDecimal($qty * $price, 2);
    //         return $service;
    //     });

    //     $v['services']        = $services;
    //     $v['total']           = formatDecimal($v['services']->sum('amount'), 2);
    //     $v['discount_amount'] = self::calculateDiscount($v['discount'], $v['total']);
    //     $v['taxes']           = self::calculateTaxes($v['taxes'], ($v['total'] - $v['discount_amount']));
    //     $v['tax_amount']      = $v['taxes'] ? formatDecimal($v['taxes']->sum('amount'), 2) : 0;
    //     $v['grand_total']     = formatDecimal($v['total'] - $v['discount_amount'] + $v['tax_amount'], 2);

    //     $measurementFields = [
    //         'accessories',
    //         'neckline',
    //         'illusionNeckline',
    //         'sleeves',
    //         'offShoulder',
    //         'measurementSections'
    //     ];

    //     foreach ($measurementFields as $field) {
    //         if (!isset($v[$field])) {
    //             $v[$field] = null;
    //         } elseif (is_string($v[$field])) {
    //             $decoded = json_decode($v[$field], true);
    //             if (json_last_error() !== JSON_ERROR_NONE) {
    //                 throw new \Exception("Invalid JSON in field: $field");
    //             }
    //             $v[$field] = $decoded;
    //         }
    //     }



    //     return $v;
    // }

    public static function prepare($v)
{
    // ✅ Validate and transform services
    // if (!isset($v['services']) || !is_array($v['services'])) {
    //     throw new \Exception("Missing or invalid 'services' field.");
    // }

    // $services = collect($v['services'])->transform(function ($service) {
    //     if (!isset($service['qty']) || !isset($service['price'])) {
    //         throw new \Exception("Missing 'qty' or 'price' in a service.");
    //     }

    //     $qty = (float) $service['qty'];
    //     $price = (float) $service['price'];

    //     $service['amount'] = formatDecimal($qty * $price, 2);
    //     return $service;
    // });

    // ✅ Calculate totals
    // $v['services'] = $services;
    // $v['total'] = formatDecimal($services->sum('amount'), 2);
    // $v['discount_amount'] = self::calculateDiscount($v['discount'] ?? 0, $v['total']);

    // $taxableAmount = $v['total'] - $v['discount_amount'];
    // $v['taxes'] = self::calculateTaxes($v['taxes'] ?? [], $taxableAmount);
    // $v['tax_amount'] = $v['taxes'] ? formatDecimal(collect($v['taxes'])->sum('amount'), 2) : 0;
    // $v['grand_total'] = formatDecimal($v['total'] - $v['discount_amount'] + $v['tax_amount'], 2);
   
 // Process measurement sections and signature
    $measurementFields = [
        'accessories', 'neckline', 'illusionNeckline', 
        'sleeves', 'offShoulder', 'measurementSections',
        'physicalMeasurements', 'signature', 'signed_by'
    ];
    
    foreach ($measurementFields as $field) {
        if (!isset($v[$field])) {
            $v[$field] = null;
        } elseif (is_array($v[$field]) && $field !== 'physicalMeasurements') {
            $v[$field] = json_encode($v[$field]);
        }
    }

    
    $dateFields = [
        'order_date', 'size_date', 'prova_date',
        'dress_order_before_date', 'dress_order_after_date'
    ];
    foreach ($dateFields as $field) {
        if (!isset($v[$field])) {
            $v[$field] = null;
        }
    }

    $fileFields = ['tax_invoice', 'order_photo'];
    foreach ($fileFields as $field) {
        if (!isset($v[$field])) {
            $v[$field] = null;
        }
    }
    return $v;
}
 protected static function storeBase64Image($base64Image, $folder)
    {
        // Remove the data:image/png;base64, part
        $image = str_replace('data:image/png;base64,', '', $base64Image);
        $image = str_replace(' ', '+', $image);
        $imageData = base64_decode($image);

        // Generate a unique filename
        $filename = $folder . '/' . uniqid() . '.png';

        // Store the file
        Storage::disk('public')->put($filename, $imageData);

        return $filename;
    }

}
