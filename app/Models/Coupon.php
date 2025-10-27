<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'is_active',
        'applicable_tours',
        'applicable_categories',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'applicable_tours' => 'array',
        'applicable_categories' => 'array',
    ];

    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        $now = Carbon::now();
        if ($now->lt($this->start_date) || $now->gt($this->end_date)) {
            return false;
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($amount, $tourId = null, $categoryId = null)
    {
        if (!$this->isValid()) {
            return 0;
        }

        if ($this->min_purchase && $amount < $this->min_purchase) {
            return 0;
        }

        if ($this->applicable_tours && $tourId) {
            if (!in_array($tourId, $this->applicable_tours)) {
                return 0;
            }
        }

        if ($this->applicable_categories && $categoryId) {
            if (!in_array($categoryId, $this->applicable_categories)) {
                return 0;
            }
        }

        $discount = 0;
        if ($this->type === 'flat') {
            $discount = $this->value;
        } else {
            $discount = ($amount * $this->value) / 100;
        }

        if ($this->max_discount && $discount > $this->max_discount) {
            $discount = $this->max_discount;
        }

        return $discount;
    }
}
