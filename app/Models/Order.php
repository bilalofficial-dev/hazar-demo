<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class Order extends Base
{
    public $assignUser = true;
    public $hasHash = true;
    public $hasReference = true;
protected $dates = [
    'delivery_date',
    'order_date',
    'size_date',
    'prova_date',
    'dress_order_before_date',
    'dress_order_after_date',
];
    protected $fillable = [
        'reference', 'customer_id', 'assigned_to', 'delivery_date', 'status', 'priority', 'description', 'discount',
        'paid', 'photo_path', 'discount_amount', 'tax_amount', 'total', 'grand_total',  'accessories',
    'neckline', 
    'illusion_neckline',
    'sleeves',
    'off_shoulder','physicalMeasurements','dress_id','signed_by','signature',
     'order_date',
    'size_date',
    'prova_date',
    'dress_order_before_date',
    'dress_order_after_date',
    'tax_invoice',
    'order_photo',
    'trial_dresses', 'final_dress',
    ];
protected $casts = [
    'accessories' => 'array',
    'neckline' => 'array',
    'illusion_neckline' => 'array',
    'sleeves' => 'array',
    'off_shoulder' => 'array',
    'physicalMeasurements' => 'array',
      'trial_dresses' => 'array',
        'final_dress' => 'integer',

];
public function dress()
{
    return $this->belongsTo(Dress::class);
}

public function measurement()
{
    return $this->belongsTo(Measurement::class);
}

public function provas()
{
    return $this->hasMany(Prova::class);
}

public function getAccessoriesAttribute($value)
{
    return json_decode($value, true) ?? [];
}

public function getNecklineAttribute($value)
{
    return json_decode($value, true) ?? [];
}

public function getIllusionNecklineAttribute($value)
{
    return json_decode($value, true) ?? [];
}

public function getSleevesAttribute($value)
{
    return json_decode($value, true) ?? [];
}

public function getOffShoulderAttribute($value)
{
    return json_decode($value, true) ?? [];
}
  public function getPhysicalMeasurementsAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->belongsToMany(Payment::class)->withPivot('amount');
    }
     public function finalDress()
    {
        return $this->belongsTo(Dress::class, 'final_dress');
    }

    public function scopeArrange($query, array $column)
    {
        if (!empty($column)) {
            return $query->orderBy($column['order_by'], $column['order_direction'] ?? 'asc');
        }
        return $query->latest();
    }
protected function orderPhotoUrl(): Attribute
{
    return Attribute::make(
        get: function () {
            $path = $this->order_photo ?: $this->photo_path;

            if (!$path) {
                return null;
            }

            // If already absolute
            if (str_starts_with($path, 'http')) {
                return $path;
            }

            // Remove "public/" or "storage/" from the beginning if present
            $path = preg_replace('#^(public/|storage/)#', '', $path);

            return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
        },
    );
}


    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('reference', 'like', '%' . $search . '%')
                    ->orWhereHas('customer', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('assignedTo', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%');
                    });
            });
        })->when($filters['status'] ?? null, function ($query, $status) {
            $query->where('status', $status);
        })->when($filters['start_date'] ?? null, function ($query, $date) {
            $query->where('created_at', '>=', $date);
        })->when($filters['end_date'] ?? null, function ($query, $date) {
            $query->where('created_at', '<=', $date);
        })->when($filters['due_in'] ?? null, function ($query, $due_in) {
            if (in_array($due_in, [2, 7, 14, 30])) {
                $query->whereBetween('delivery_date', [now()->startOfDay(), now()->addDays($due_in)->endOfDay()])->orderBy('delivery_date');
            }
        })->when($filters['trashed'] ?? null, function ($query, $trashed) {
            if ('with' === $trashed) {
                $query->withTrashed();
            } elseif ('only' === $trashed) {
                $query->onlyTrashed();
            }
        });
    }

    public static function scopeOfCustomer($query, $customer_id)
    {
        return $query->where('customer_id', $customer_id);
    }

    public function scopeOfStatus($query, $status)
    {
        return $query->where('delivery_date', '<=', now()->addDays($days));
    }

    public static function scopePaid($query)
    {
        return $query->where('paid', 1);
    }

    public static function scopeUnpaid($query)
    {
        return $query->wherePaid('0')->orWhereNull('paid');
    }

    public function services()
    {
        return $this->hasMany(OrderService::class);
    }
    
    public function taxes()
    {
        return $this->belongsToMany(Tax::class)->withPivot('total_amount');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted()
    {
        static::addGlobalScope('mine', function (Builder $builder) {
            $user = auth()->user();
            if ($user && !$user->owner && !$user->view_all) {
                return $builder->where('user_id', $user->id)->orWhere('assigned_to', $user->id);
            }
        });
    }
}
