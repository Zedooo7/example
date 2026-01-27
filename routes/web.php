<?php

use Illuminate\Support\Facades\Route;
use App\Models\Job;
use Illuminate\Support\Arr;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () {

    $jobs = Job::with('employer')->latest()->paginate(3);

    return view('jobs', ['jobs' => $jobs]);
});

Route::get('/jobs/create', function () {

    return view('create');
});

Route::get('/jobs/{id}', function ($id) {

    $job = Job::find($id);
    abort_if(!$job, 404);

    return view('job', ['job' => $job]);
});

Route::post('/jobs', function () {
    Job::create(([
        'title' => request('title'),
        'location' => request('location'),
        'type' => request('type'),
        'salary' => request('salary'),
        'employer_id' => Arr::get(request()->all(), 'employer_id', 1),
    ]));
    return redirect('/jobs');
});

Route::get('/contact', function () {
    return view('contact');
});
