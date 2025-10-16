<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    // Fields allowed for mass assignment
    protected $fillable = ['product_id', 'type', 'quantity'];

    // Each stock log belongs to one product (inverse of hasMany)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
