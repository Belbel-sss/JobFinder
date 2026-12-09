<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    /**
     * Menampilkan riwayat lamaran milik User.
     */
    public function index()
    {
        $applications = Application::with([
            'job.company',
            'job.category',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.applications.index', compact('applications'));
    }

    /**
     * Menampilkan form pengajuan lamaran.
     */
    public function create(Job $job)
    {
        abort_unless($job->status === 'published', 404);

        if ($job->deadline && now()->startOfDay()->gt($job->deadline)) {
            return redirect()
                ->route('user.jobs.index')
                ->with('error', 'Batas pendaftaran lowongan ini sudah berakhir.');
        }

        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('job_id', $job->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('user.jobs.show', $job->id)
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        $job->load(['company', 'category']);

        return view('user.jobs.apply', compact('job'));
    }

    /**
     * Menyimpan pengajuan lamaran dan dokumen CV.
     */
    public function store(Request $request, Job $job)
    {
        abort_unless($job->status === 'published', 404);

        if ($job->deadline && now()->startOfDay()->gt($job->deadline)) {
            return redirect()
                ->route('user.jobs.index')
                ->with('error', 'Batas pendaftaran lowongan ini sudah berakhir.');
        }

        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('job_id', $job->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('user.jobs.show', $job->id)
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        $validated = $request->validate([
            'whatsapp_number' => [
                'required',
                'string',
                'regex:/^[0-9+\-\s()]{9,20}$/',
            ],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ], [
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp tidak valid. Periksa kembali nomor yang dimasukkan.',
            'cv.required' => 'Silakan unggah CV terlebih dahulu.',
            'cv.mimes' => 'CV harus menggunakan format PDF.',
            'cv.max' => 'Ukuran file CV melebihi batas unggahan. Maksimal 2 MB.',
        ]);

        $file = $request->file('cv');

        DB::transaction(function () use ($validated, $file, $job) {
            $application = Application::create([
                'user_id' => auth()->id(),
                'job_id' => $job->id,
                'whatsapp_number' => $validated['whatsapp_number'],
                'cover_letter' => $validated['cover_letter'] ?? null,
                'status' => 'pending',
                'applied_at' => now(),
            ]);

            $filePath = $file->store('documents', 'public');

            Document::create([
                'application_id' => $application->id,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $filePath,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
            ]);
        });

        return redirect()
            ->route('user.jobs.index')
            ->with('success', 'Lamaran berhasil dikirim. Silakan pantau status lamaranmu.');
    }

    /**
     * Menghapus lamaran milik User.
     */
    public function destroy(Application $application)
    {
        // Pastikan lamaran merupakan milik User yang sedang login.
        abort_unless($application->user_id === auth()->id(), 403);

        // Lamaran yang sudah diterima atau ditolak tidak dapat dihapus.
        if (! in_array($application->status, ['pending', 'reviewed'])) {
            return redirect()
                ->route('user.applications.index')
                ->with('error', 'Lamaran yang sudah diputuskan tidak dapat dihapus.');
        }

        // Ambil dokumen yang terkait dengan lamaran.
        $documents = $application->documents;

        // Hapus data lamaran beserta dokumen dari database.
        DB::transaction(function () use ($application) {
            $application->documents()->delete();
            $application->delete();
        });

        // Hapus file CV dari penyimpanan setelah transaksi database berhasil.
        foreach ($documents as $document) {
            Storage::disk('public')->delete($document->file_path);
        }

        return redirect()
            ->route('user.applications.index')
            ->with('success', 'Lamaran berhasil dihapus.');
    }
}
