<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Company;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['company', 'category'])
            ->latest()
            ->get();

        $companies = Company::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.jobs.index', compact(
            'jobs',
            'companies',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'employment_type' => [
                'required',
                Rule::in([
                    'Full-time',
                    'Part-time',
                    'Contract',
                    'Internship',
                    'Freelance',
                ]),
            ],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        $validated['slug'] = $this->generateSlug($validated['title']);

        Job::create($validated);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan kerja berhasil ditambahkan.');
    }

    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'employment_type' => [
                'required',
                Rule::in([
                    'Full-time',
                    'Part-time',
                    'Contract',
                    'Internship',
                    'Freelance',
                ]),
            ],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'gte:salary_min'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
        ]);

        if ($validated['title'] !== $job->title) {
            $validated['slug'] = $this->generateSlug(
                $validated['title'],
                $job->id
            );
        }

        $job->update($validated);

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan kerja berhasil diperbarui.');
    }

    public function destroy(Job $job)
    {
        if ($job->applications()->exists()) {
            return redirect()->route('admin.jobs.index')
                ->with('error', 'Lowongan tidak dapat dihapus karena sudah memiliki lamaran.');
        }

        $job->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan kerja berhasil dihapus.');
    }

    private function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Job::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $counter++;
            $slug = $baseSlug . '-' . $counter;
        }

        return $slug;
    }
}
