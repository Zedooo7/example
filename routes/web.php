<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;
use Illuminate\Support\Arr;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {

    return view('jobs', ['jobs' => Job::all()
    ]);
});

Route::get('/jobs/{id}', function ($id) {

    $job = Job::find($id);
    abort_if(!$job, 404);

    return view('job', ['job' => $job]);
});

Route::get('/contact', function () {
    return view('contact');
});
