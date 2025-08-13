<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cow\AdminSetup\Traits\HasFilters;
use Cow\AdminSetup\Traits\HasSEO;

class Appointment extends Model
{
    use SoftDeletes;

    use HasFilters;

    protected $fillable = [
        'title',
        'message',
        'type',
        'status',
        'product',
        'product_value',
        'duration',
        'datetime',
        'client_id',
        'payment_order_id',
        'payment_code',
        'payment_amount',
        'payment_url',
        'payment_status',
        'payment_has_charge',
    ];

    protected $hidden = [];

    protected $dates = [];

    public function scopeTraining($query)
    {
        return $query->where('type', 'Treinamento');
    }

    public function scopeHelpEs($query)
    {
        return $query->where('type', 'Help Es');
    }

    public function client()
    {
       return $this->belongsTo(Client::class)->withTrashed();
    }
}
