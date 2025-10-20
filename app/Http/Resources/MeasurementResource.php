<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MeasurementResource extends JsonResource
{
    public function toArray($request)
    {
        // return parent::toArray($request);

        // return parent::toArray($request);

        return [
             'id'              => $this->id,
            'created_at'      => $this->created_at,
            'order_id'       => $this->order_id,
            'customer_id'           => $this->customer_id,
            'measurement'            => $this->measurement,
            'extra_attributes'          => $this->extra_attributes,
             'is_measurement'  => $this->is_measurement,
            'is_customization'=> $this->is_customization,
            'order' => $this->order ? [
                'id'              => $this->order->id,
            'created_at'      => $this->order->created_at,
            'reference'       => $this->order->reference,
            'total'           => $this->order->total,
            'paid'            => $this->order->paid,
            'status'          => $this->order->status,
            'priority'        => $this->order->priority,
            'discount'        => $this->order->discount,
            'tax_amount'      => $this->order->tax_amount,
            'deleted_at'      => $this->order->deleted_at,
            'grand_total'     => $this->order->grand_total,
            'description'     => $this->order->description,
            'discount_amount' => $this->order->discount_amount,
            'due_passed'      => $this->order->delivery_date->isPast(),
            'delivery_date'   => $this->order->delivery_date->format('Y-m-d'),
            'due'             => $this->order->delivery_date->endOfDay()->diffForHumans(),
            'neckline'    => $this->order->neckline,
            'accessories' => $this->order->accessories,
            'order_photo'     => $this->order->orderPhotoUrl,
            ] : null,
            'user'  => $this->user ? $this->user->only('id', 'name', 'phone') : null,
              'finalDress' => $this->order && $this->order->finalDress ? [
    'id'   => $this->order->finalDress->id,
    'code' => $this->order->finalDress->code,
    'name' => $this->order->finalDress->name,
] : null,


            'customer' => $this->customer ? [
                'id'                   => $this->customer->id,
                'name'                 => $this->customer->name,  
                'phone'                => $this->customer->phone,
                'address'              => $this->customer->address,
                'customer_type'        => $this->customer->customer_type,
                'walk_in_event_type'   => $this->customer->walk_in_event_type,
                'on_call_event_type'   => $this->customer->on_call_event_type,
                'walk_in_event_date'   => $this->customer->walk_in_event_date,
                'on_call_event_date'   => $this->customer->on_call_event_date,

            ] : null,
            'assigned_to'     => $this->order && $this->order->assignedTo ? $this->order->assignedTo->only('id', 'name', 'phone') : null,
        ];
    }
}
