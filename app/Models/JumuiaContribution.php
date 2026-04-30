<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JumuiaContribution extends Model
{
    protected $fillable = [
        'member_id',
        'jumuia_id',
        'amount',
        'date',
        'payment_method',
        'description',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function jumuia()
    {
        return $this->belongsTo(Jumuia::class);
    }
}