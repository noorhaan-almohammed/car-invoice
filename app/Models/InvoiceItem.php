<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'part_id',
        'price',
        'count',
        'is_excluded_at_time'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
