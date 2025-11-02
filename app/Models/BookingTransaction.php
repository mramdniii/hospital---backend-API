<?php

namespace App\Models;

use App\Models\User;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingTransaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'status',
        'started_at',
        'time_at',
        'sub_total',
        'tax',
        'grand_total',
        'proof',
    ];

    protected $casts = [
        'started_at' => 'date',
        'time_at' => 'datetime:H:i',
    ];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function doctor():BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function getProofAttribute($value)
    {
        if(!$value) {
            return null; // jika tidak ada foto, kembalikan null
        }

        return url(Storage::url($value));
    }
}
