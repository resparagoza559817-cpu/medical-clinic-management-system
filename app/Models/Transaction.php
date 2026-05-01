<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['appointment_id', 'inventory_id', 'quantity_used'];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}