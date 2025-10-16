<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Fields you can mass assign (fillable protects against unwanted data insertion)
    protected $fillable = ['name', 'quantity'];

    // A product can have many stock logs (one-to-many relationship)
    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }
}
