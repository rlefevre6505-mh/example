<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


// for use Eloquent we declare the Job class as extending Model
class Job extends Model {
    use HasFactory;

    protected $table = 'job_listings';

    protected $fillable = ['title', 'salary', 'employer_id'];

    public function employer(){
        // here we return a relationship type for employers in relation to jobs. The job listing BELONGS TO  an employer
        return $this->belongsTo(Employer::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class, foreignPivotKey: 'job_listing_id');
    }
}


//! with local data
// class Job {
// public static function all():array {
// return [
//         [
//         'title'=>'Director',
//         'salary'=>'£55,000',
//         'id'=>1
//         ],
//         [
//         'title'=>'Programmer',
//         'salary'=>'£32,000',
//         'id'=>2
//         ],
//         [
//         'title'=>'Teacher',
//         'salary'=>'£38,000',
//         'id'=>3
//         ]
//     ];
// }

// public static function find(int $id): array 
//     {
//!     static indicates that something belongs to the class itself, not an instance (like 'this' in JS)
//     $job = Arr::first(static::all(), fn($job) => $job['id'] == $id);
    
//!     here we set an error handler to deal with unfound job id's being entered in the URL
//     if(! $job){
//     abort(404);
//         }
//         return $job;
//     }
// }