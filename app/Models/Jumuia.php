<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;
use App\Models\JumuiaPricing;

class Jumuia extends Model
{
    use HasFactory;

    protected $table = 'jumuias';

    protected $fillable = [
        'name',
        'location',
        'phone',
        'leader_id',
    ];

    /**
     * =========================
     * 🔗 RELATIONSHIPS
     * =========================
     */

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function leader()
    {
        return $this->belongsTo(Member::class, 'leader_id');
    }

    public function pricing()
    {
        return $this->hasOne(JumuiaPricing::class);
    }

    /**
     * =========================
     * 📊 BASIC HELPERS
     * =========================
     */

    public function membersCount()
    {
        return $this->members()->count();
    }

    public function activeMembersCount()
    {
        return $this->members()
            ->whereHas('tithes')
            ->count();
    }

    /**
     * =========================
     * 💰 FINANCIAL HELPERS (OPTIMIZED)
     * =========================
     */

    public function totalTithe()
    {
        return (float) $this->members()
            ->withSum('tithes', 'amount')
            ->get()
            ->sum('tithes_sum_amount');
    }

    public function monthlyTithe()
    {
        return (float) $this->members()
            ->with(['tithes' => function ($q) {
                $q->where('date', '>=', now()->startOfMonth());
            }])
            ->get()
            ->flatMap->tithes
            ->sum('amount');
    }

    public function yearlyTithe()
    {
        return (float) $this->members()
            ->with(['tithes' => function ($q) {
                $q->where('date', '>=', now()->startOfYear());
            }])
            ->get()
            ->flatMap->tithes
            ->sum('amount');
    }

    public function averageTithePerMember()
    {
        $count = $this->membersCount();

        return $count > 0
            ? $this->totalTithe() / $count
            : 0;
    }

    /**
     * =========================
     * 🎯 TARGET ANALYSIS (NEW - POWERFUL)
     * =========================
     */

    public function monthlyTarget()
    {
        // ✅ SAFE NULL PROTECTION (IMPORTANT FIX)
        return $this->pricing->monthly_target ?? 0;
    }

    public function annualTarget()
    {
        return $this->pricing->annual_target ?? 0;
    }

    public function performancePercentage()
    {
        $target = $this->monthlyTarget();
        $actual = $this->monthlyTithe();

        return $target > 0
            ? round(($actual / $target) * 100, 2)
            : 0;
    }

    /**
     * =========================
     * 🛡️ SAFETY FIX (ADDED)
     * =========================
     */

    // ✅ Prevent crash if pricing not set
    public function getPricingAttribute($value)
    {
        return $this->hasOne(JumuiaPricing::class)->first() ?? null;
    }
}