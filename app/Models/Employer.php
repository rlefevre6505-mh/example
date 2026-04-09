<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employer extends Model
{
    use HasFactory;

 // here we return a relationship type for jobs in relation to employers. The employer can HAVE MANY job listings
    public function jobs (){
    return $this->hasMany(Job::class);
    }

    public function user(): BelongsTo {
    return $this->belongsTo(User::class);
    }
}
