<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;


class JobController extends Controller
{
public function index(Request $request)
{
    $query = Job::with('employer');

    // search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%$search%")->orWhere('location', 'like', "%$search%");
        });
    }

    $jobs = $query->latest()->paginate(6)->withQueryString();

    return view('jobs', ['jobs' => $jobs]);
}

    public function create()
    {
        return view('create');
    }

   public function show(Job $job)
{
    return view('job', ['job' => $job]);
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|string|in:full-time,part-time,contract,internship',
            'salary' => 'required|numeric|min:0',
        ]);

        Job::create([
            'title' => $request->title,
            'location' => $request->location,
            'type' => $request->type,
            'salary' => $request->salary,
            'employer_id' => Arr::get($request->all(), 'employer_id', 1),
        ]);

        return redirect('/jobs')->with('success','Job added successfully');


    }
    public function edit(Job $job)
    {
        return view('edit', ['job' => $job]);
    }

    public function update(Request $request, Job $job)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'type' => 'required|string',
            'salary' => 'required|numeric|min:0',
        ]);

        $job->update([
            'title' => $request->title,
            'location' => $request->location,
            'type' => $request->type,
            'salary' => $request->salary,
        ]);

        // اعمل redirect مع رسالة النجاح
        return redirect('/jobs/' . $job->id . '/edit')->with('success', 'Job updated successfully');
    }

    public function destroy(Job $job)
    {
        $job->delete();

        return redirect('/jobs')->with('success','Job deleted successfully');
    }
}
