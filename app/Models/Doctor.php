<?php

namespace App\Models;

use App\Models\Hospital;
use App\Models\Specialist;
use App\Models\BookingTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Doctor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'photo',
        'about',
        'yoe',
        'specialist_id',
        'hospital_id',
        'gender',
    ];

    public function specialist():BelongsTo
    {
        return $this->belongsTo(Specialist::class);
    }

    public function hospital():BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function bookingTransaction():HasMany
    {
        return $this->hasMany(BookingTransaction::class);
    }

    public function getPhotoAttribute($value)
    {
        if(!$value) {
            return null; // jika tidak ada foto, kembalikan null
        }

        return url(Storage::url($value));
    }
}
