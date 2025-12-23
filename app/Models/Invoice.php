<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'meter_id',
        'invoice_number',
        'period_start',
        'period_end',
        'reading_start',
        'reading_end',
        'consumption',
        'unit_price',
        'fixed_amount',
        'total',
        'status',
        'issue_date',
        'due_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function meter()
    {
        return $this->belongsTo(Meter::class);
    }
}
