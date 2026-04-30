<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;
use App\Models\Jumuia;

class Tithe extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'amount',
        'cash',
        'bank',
        'mpesa',
        'date',
        'description',
    ];

    /**
     * =========================
     * 🔗 RELATIONSHIPS
     * =========================
     */

    // 👤 Each tithe belongs to a member
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    // 🏘️ Access Jumuia THROUGH Member (SAFE WAY)
    public function jumuia()
    {
        return $this->member->jumuia();
    }

    /**
     * =========================
     * 📊 SCOPES (FOR REPORTING)
     * =========================
     */

    public function scopeBetweenDates($query, $from, $to)
    {
        if ($from && $to) {
            return $query->whereBetween('date', [$from, $to]);
        }

        return $query;
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('date', now()->year);
    }

    public function scopeForMember($query, $memberId)
    {
        if ($memberId) {
            return $query->where('member_id', $memberId);
        }

        return $query;
    }

    /**
     * =========================
     * 📊 HELPERS
     * =========================
     */

    public function formattedAmount()
    {
        return number_format($this->amount, 2);
    }

    // 💰 Total breakdown helper
    public function totalPaid()
    {
        return (float) ($this->cash + $this->bank + $this->mpesa);
    }
}