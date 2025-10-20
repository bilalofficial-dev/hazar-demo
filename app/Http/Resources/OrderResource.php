<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        // return parent::toArray($request);
        return [
            'id'              => $this->id,
            'created_at'      => $this->created_at,
            'reference'       => $this->reference,
            'total'           => $this->total,
            'paid'            => $this->paid,
            'status'          => $this->status,
            'priority'        => $this->priority,
            'discount'        => $this->discount,
            'tax_amount'      => $this->tax_amount,
            'deleted_at'      => $this->deleted_at,
            'grand_total'     => $this->grand_total,
            'description'     => $this->description,
            'discount_amount' => $this->discount_amount,
            'due_passed'      => $this->delivery_date->isPast(),
            'delivery_date'   => $this->delivery_date->format('Y-m-d'),
            'due'             => $this->delivery_date->endOfDay()->diffForHumans(),
            'neckline'    => $this->neckline,
            'accessories' => $this->accessories,
            'order_photo'     => $this->orderPhotoUrl,
            'user'            => $this->user ? $this->user->only('id', 'name', 'phone') : null,
                'finalDress' => $this->finalDress ? [
                'id'   => $this->finalDress->id,
                'code' => $this->finalDress->code,
                'name' => $this->finalDress->name,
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
            'assigned_to'     => $this->assignedTo ? $this->assignedTo->only('id', 'name', 'phone') : null,
        ];
    }
}
