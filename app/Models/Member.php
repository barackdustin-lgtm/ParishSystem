<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Income;
use App\Models\Tithe;
use App\Models\Jumuia;
use App\Models\Contribution;

class Member extends Model
{
    /**
     * =========================
     * 🧾 MASS ASSIGNMENT
     * =========================
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
        'gender',
        'dob',
        'member_number',
        'address',
        'jumuia_id',
    ];

    /**
     * =========================
     * 🔗 RELATIONSHIPS
     * =========================
     */

    // 🏘️ Member belongs to Jumuia (SCC)
    public function jumuia()
    {
        return $this->belongsTo(Jumuia::class, 'jumuia_id');
    }

    // 💰 TITHES
    public function tithes()
    {
        return $this->hasMany(Tithe::class);
    }

    // 💰 INCOMES
    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    // 🧾 CONTRIBUTIONS
    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    /**
     * =========================
     * 📊 TITHE HELPERS
     * =========================
     */

    // 💰 Total tithe
    public function totalTithe()
    {
        return (float) $this->tithes()->sum('amount');
    }

    // 📅 Monthly tithe
    public function monthlyTithe()
    {
        return (float) $this->tithes()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');
    }

    // 📅 Yearly tithe
    public function yearlyTithe()
    {
        return (float) $this->tithes()
            ->whereYear('date', now()->year)
            ->sum('amount');
    }

    // 🧾 Latest tithe
    public function latestTithe()
    {
        return $this->hasOne(Tithe::class)->latestOfMany();
    }

    // 💵 Latest tithe amount
    public function latestTitheAmount()
    {
        return optional($this->latestTithe)->amount ?? 0;
    }

    // ✅ Active giver (this month)
    public function isActiveTither()
    {
        return $this->tithes()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->exists();
    }

    /**
     * =========================
     * 💰 INCOME HELPERS
     * =========================
     */

    public function latestIncome()
    {
        return $this->hasOne(Income::class)->latestOfMany();
    }

    public function totalGiving()
    {
        return (float) $this->incomes()->sum('amount');
    }
}