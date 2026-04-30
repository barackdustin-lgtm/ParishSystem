<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JumuiaPricing extends Model
{
    protected $table = 'jumuia_pricings';

    protected $fillable = [
        'jumuia_id',
        'monthly_target',
        'annual_target',
        'notes',
        'created_by',
    ];

    /**
     * ⛪ Relationship: Pricing belongs to Jumuia (SCC)
     */
    public function jumuia()
    {
        return $this->belongsTo(Jumuia::class);
    }
}