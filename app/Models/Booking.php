<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_id',
        'user_id',
        'tour_id',
        'tour_date_id',
        'number_of_travelers',
        'total_amount',
        'discount_amount',
        'tax_amount',
        'final_amount',
        'coupon_code',
        'status',
        'payment_status',
        'payment_method',
        'payment_id',
        'traveler_details',
        'special_requests',
        'booking_date',
    ];

    protected $casts = [
        'traveler_details' => 'array',
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'booking_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourDate()
    {
        return $this->belongsTo(TourDate::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public static function generateBookingId()
    {
        return 'VT' . date('Ymd') . strtoupper(substr(uniqid(), -6));
    }
}
