<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{
    /** @use HasFactory<\Database\Factories\MeterFactory> */
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'client_id',
        'rate_category_id',
        'serial_number',
        'is_fixed_rate',
        'fixed_amount',
    ];

    // 

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function rateCategory()
    {
        return $this->belongsTo(RateCategory::class);
    }

    public function readings()
    {
        return $this->hasMany(Reading::class)->orderBy('reading_date', 'desc');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
