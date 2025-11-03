<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Part extends Model
{
    use HasFactory;

    protected $fillable = ['part_name', 'is_excluded'];

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
