<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceImage extends Model
{
     protected $fillable = [
        'invoice_id',
        'image_path',
    ];

     public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
