<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\DB;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'car_id',
        'invoice_date',
        'created_by',
        'total_without_excluded',
        'total_with_excluded',
        'parts_count'
    ];

    protected $dates = ['invoice_date'];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function images()
    {
        return $this->hasMany(InvoiceImage::class);
    }

    //  حساب الإجماليات
    public function total()
    {
        return $this->items()->sum(DB::raw('price * count'));
    }

    public function subtotalExcluded()
    {
        return $this->items()
            ->where('is_excluded_at_time', true)
            ->sum(DB::raw('price * count'));
    }

    public function subtotalIncluded()
    {
        return $this->items()
            ->where('is_excluded_at_time', false)
            ->sum(DB::raw('price * count'));
    }

     public function getTotals()
    {
        $excluded = $this->subtotalExcluded();
        $included = $this->subtotalIncluded();

        return [
            'total_with_excluded' => $excluded + $included,
            'total_without_excluded' => $included,
            'excluded_only' => $excluded,
            'parts_count' => $this->items()->sum('count'),
        ];
    }
}
