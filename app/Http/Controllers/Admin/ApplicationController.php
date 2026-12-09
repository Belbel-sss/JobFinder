<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with([
            'user',
            'job.company',
        ])
            ->latest()
            ->paginate(10);

        return view('admin.applications.index', compact('applications'));
    }

    public function show(Application $application)
    {
$application->load([
    'user',
    'job.company',
    'job.category',
    'documents',
]);

        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'reviewed', 'accepted', 'rejected']),
            ],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function downloadDocument(
        Application $application,
        Document $document
    ) {
        // Pastikan dokumen memang milik lamaran ini.
        abort_unless(
            $document->application_id === $application->id,
            404
        );

        // Coba lokasi penyimpanan public terlebih dahulu.
        if (Storage::disk('public')->exists($document->file_path)) {
            return Storage::disk('public')->download(
                $document->file_path,
                $document->file_name
            );
        }

        // Jika tidak ditemukan, coba disk penyimpanan default.
        if (Storage::exists($document->file_path)) {
            return Storage::download(
                $document->file_path,
                $document->file_name
            );
        }

        abort(404, 'File dokumen tidak ditemukan.');
    }
}
