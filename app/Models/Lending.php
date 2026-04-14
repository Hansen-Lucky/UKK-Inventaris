<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = [
        'item_id',
        'total',
        'name',
        'note',
        'date',
        'returned_at',
        'edited_by',
        'borrow_signature',
        'returner_name',
        'return_signature',
        'returned_total',
        'return_note'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}