<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
      public function index()
    {
        $jobs = Job::with('company')->latest()->get(); // جلب الوظائف مع الشركة الخاصة بها
        return view('jobs', compact('jobs'));
    }

     public function show($id)
    {
        // لو عندك بيانات الوظيفة
        // $job = Job::findOrFail($id);
        return view('job-details'); // الصفحة اللي بعتهالك
    }

    public function store(Request $request)
    {
        $job = Job::create($request->all());
        return response()->json($job, 201);
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);
        $job->update($request->all());
        return response()->json($job, 200);
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();
        return response()->json(null, 204);
    }
}
