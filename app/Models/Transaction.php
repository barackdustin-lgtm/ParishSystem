<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * =========================
     * 🧾 MASS ASSIGNMENT
     * =========================
     */
    protected $fillable = [
        'type',
        'category',
        'amount',
        'description',
        'reference_id',
        'date',
    ];

    /**
     * =========================
     * 📊 CONSTANTS (BEST PRACTICE)
     * =========================
     */

    const TYPE_INCOME = 'income';
    const TYPE_EXPENSE = 'expense';

    /**
     * =========================
     * 🔍 SCOPES
     * =========================
     */

    // 📈 Income only
    public function scopeIncome($query)
    {
        return $query->where('type', self::TYPE_INCOME);
    }

    // 📉 Expense only
    public function scopeExpense($query)
    {
        return $query->where('type', self::TYPE_EXPENSE);
    }

    // 📅 Filter by date range
    public function scopeBetweenDates($query, $from, $to)
    {
        if ($from && $to) {
            return $query->whereBetween('date', [$from, $to]);
        }

        return $query;
    }

    /**
     * =========================
     * 📊 HELPERS
     * =========================
     */

    // 💰 formatted amount
    public function formattedAmount()
    {
        return number_format($this->amount, 2);
    }

    // 🔥 Check if income
    public function isIncome()
    {
        return $this->type === self::TYPE_INCOME;
    }

    // 🔥 Check if expense
    public function isExpense()
    {
        return $this->type === self::TYPE_EXPENSE;
    }
}