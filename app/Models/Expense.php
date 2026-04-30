<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fund;
use App\Models\ExpenseCategory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'fund_id',
        'expense_category_id', // ✅ NEW (replaces string category)
        'amount',
        'description',
        'method',
        'date',
        'approved_by',
    ];

    /**
     * =========================
     * 🔗 RELATIONSHIPS
     * =========================
     */

    // 💰 Fund relationship
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    // 📂 Expense Category relationship (NEW ERP STRUCTURE)
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /**
     * =========================
     * 📊 HELPERS
     * =========================
     */

    // Format amount nicely
    public function formattedAmount()
    {
        return number_format($this->amount, 2);
    }

    // Check if expense is today
    public function isToday()
    {
        return $this->date === now()->toDateString();
    }
}