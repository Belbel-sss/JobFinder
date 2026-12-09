<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = Job::with(['company', 'category'])
            ->where('status', 'published')

            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('company', function ($company) use ($search) {
                            $company->where('name', 'like', "%{$search}%");
                        });
                });
            })

            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })

            ->when($request->employment_type, function ($query, $type) {
                $query->where('employment_type', $type);
            })

            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        $employmentTypes = [
            'Full-time',
            'Part-time',
            'Contract',
            'Internship',
            'Freelance',
        ];

        return view('user.jobs.index', compact(
            'jobs',
            'categories',
            'employmentTypes'
        ));
    }

    public function show(Job $job)
    {
        abort_unless($job->status === 'published', 404);

        $job->load(['company', 'category']);

        return view('user.jobs.show', compact('job'));
    }
}
