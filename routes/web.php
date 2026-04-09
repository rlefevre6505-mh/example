<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\SessionController;
use App\Jobs\TranslateJob;
use App\Models\Job;
use Illuminate\Support\Facades\Route;

Route::get('test', function(){ 
    $job = Job::first();

    TranslateJob::dispatch($job);

    return 'done';
});

Route::view('/contact', 'contact');
Route::view('/', 'home');

// Jobs
// Route::resource('jobs', JobController::class)->middleware('auth');

 Route::get('/jobs', [JobController::class, 'index']);
 Route::get('/jobs/create', [JobController::class, 'create']);
 Route::post('/jobs', [JobController::class, 'store'])->middleware('auth');
 Route::get('/jobs/{job}', [JobController::class, 'show']);

 Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])
     ->middleware('auth')
     ->can('edit', 'job');

 Route::patch('/jobs/{job}', [JobController::class, 'update'])
    ->middleware('auth')
    ->can('edit', 'job');

 Route::delete('/jobs/{job}', [JobController::class, 'destroy'])
    ->middleware('auth')
    ->can('edit', 'job');

// Auth
Route::get('/register', [RegisterUserController::class, 'create']);
Route::post('/register', [RegisterUserController::class, 'store']);

Route::get('/login', [SessionController::class, 'create'])->name('login');
Route::post('/login', [SessionController::class, 'store']);

Route::post('/logout', [SessionController::class, 'destroy']);


// this version of the show route has been replaced
//! Route::get('/jobs/{id}', function ($id) {
//! dd($id);
//! \illuminate\Support\Arr::first($jobs, function ($job) use ($id) {return $job['id']==$id;})
// the 'use' keyword tells laravel to bring $id into the usable scope for the function, so allows it to make a comparison and return a boolean value
// alternatively, we can get around the scope issue using a 'short function'
// in this case we use the array object with the 'first' methid to loop through and find the first item that matches the condsition 
//! this logic has been moved to the Jobs class in Models
//! $job = Arr::first(Job::all(), fn($job) => $job['id'] == $id);
// it is replaced with:
//! $job = Job::find($id);
// ! dd($job);
//!     return view('jobs.show', ['job'=>$job]);
//! });
