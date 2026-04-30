<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    /**
     * =========================
     * 🧾 MASS ASSIGNMENT
     * =========================
     */
    protected $fillable = [
        'name',
        'balance',
    ];

    /**
     * =========================
     * 📊 HELPERS
     * =========================
     */

    // 💰 Increase wallet balance
    public function addIncome($amount)
    {
        $this->increment('balance', $amount);
    }

    // 💸 Decrease wallet balance
    public function deductExpense($amount)
    {
        $this->decrement('balance', $amount);
    }

    // 💰 Get formatted balance
    public function formattedBalance()
    {
        return number_format($this->balance, 2);
    }
}