<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Specialist extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'photo',
        'about',
        'price',
    ];

    public function hospitals():BelongsToMany
    {
        return $this->belongsToMany(Hospital::class, 'hospital_specialists');
    }

    public function doctors():HasMany
    {
        return $this->hasMany(Doctor::class);
    }

    public function getPhotoAttribute($value)
    {
        if(!$value) {
            return null; // jika tidak ada foto, kembalikan null
        }

        return url(Storage::url($value));
    }
}
