<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mass extends Model
{
    protected $fillable = [
        'name',
        'time',
        'description'
    ];

    // =========================
    // 🔗 RELATIONSHIP (IMPORTANT)
    // =========================
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }
}