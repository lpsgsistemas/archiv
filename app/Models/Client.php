<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Cow\AdminSetup\Traits\HasFilters;
use Cow\AdminSetup\Traits\HasSEO;

class Client extends Model
{
    use SoftDeletes;

    use HasFilters;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'contact_via',
        'verified_token',
        'verified_at',
        'status',
        'interest',
    ];

    public function scopeTraining($query)
    {
        return $query->where('interest', 'Treinamento');
    }

    public function scopeHelpEs($query)
    {
        return $query->where('interest', 'Help Es');
    }

    public function appointments()
    {
       return $this->hasMany(Appointment::class);
    }

}
