<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpesaTransaction extends Model
{
    protected $table = 'mpesa_transactions';

    protected $fillable = [
        'phone',
        'amount',
        'mpesa_receipt',
        'transaction_id',
        'status',
        'fund_id',
        'user_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * ===============================
     * 🔗 RELATIONSHIPS
     * ===============================
     */

    // 💰 Fund (Tithe, Offering, Project, etc)
    public function fund()
    {
        return $this->belongsTo(Fund::class);
    }

    // 👤 User (admin/staff who initiated payment)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ===============================
     * 🔥 STATUS HELPERS
     * ===============================
     */

    // ✅ Successful payment
    public function isSuccessful(): bool
    {
        return $this->status === 'success';
    }

    // ⏳ Pending payment
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // ❌ Failed payment
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    /**
     * ===============================
     * 🔥 SAFE ACCESS HELPERS
     * ===============================
     */

    // 💰 Get fund name safely
    public function fundName(): ?string
    {
        return $this->fund?->name;
    }

    // 👤 Get user name safely
    public function userName(): ?string
    {
        return $this->user?->name;
    }
}