<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Models\InterviewReport;
use App\Support\InterviewCriteria;
use App\Support\SignatureImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $statistics = [
            'total' => InterviewReport::count(),
            'today' => InterviewReport::whereDate('interview_date', today())->count(),
            'accepted' => InterviewReport::where('decision', 'Diterima')->count(),
            'rejected' => InterviewReport::where('decision', 'Ditolak')->count(),
        ];
        $latestReports = InterviewReport::latest()->take(8)->get();
        return view('admin.dashboard', compact('statistics', 'latestReports'));
    }

    public function index(Request $request)
    {
        $reports = InterviewReport::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('applicant_name', 'like', "%{$search}%")
                        ->orWhere('target_position', 'like', "%{$search}%");
                });
            })
            ->when($request->department, fn ($query, $department) => $query->where('department', $department))
            ->when($request->interview_date, fn ($query, $date) => $query->whereDate('interview_date', $date))
            ->when($request->decision, fn ($query, $decision) => $query->where('decision', $decision))
            ->latest()
            ->paginate(10)
            ->withQueryString();
        $departments = InterviewReport::distinct()->orderBy('department')->pluck('department');
        return view('admin.reports.index', compact('reports', 'departments'));
    }

    public function show(InterviewReport $report)
    {
        $report->load('assessments');
        return view('admin.reports.show', compact('report'));
    }

    public function edit(InterviewReport $report)
    {
        $report->load('assessments');
        return view('admin.reports.edit', [
            'report' => $report,
            'aspects' => InterviewCriteria::ASPECTS,
            'scores' => InterviewCriteria::SCORES,
        ]);
    }

    public function update(InterviewRequest $request, InterviewReport $report)
    {
        $validated = $request->validated();
        $previousSignaturePath = $report->signature_path;
        $signature = new SignatureImage;
        $signaturePath = $previousSignaturePath;
        if (isset($validated['signature_upload'])) {
            $signaturePath = $signature->storeUploaded($validated['signature_upload']);
        } elseif (! empty($validated['signature'])) {
            $signaturePath = $signature->storeDataUrl($validated['signature'], $validated['signature_source'] ?? 'digital');
        } elseif (! empty($validated['remove_signature'])) {
            $signaturePath = null;
        }

        DB::transaction(function () use ($validated, $report, $signaturePath) {
            $report->update([
                ...collect($validated)->except(['signature', 'signature_source', 'signature_upload', 'remove_signature', 'aspects'])->all(),
                'signature_path' => $signaturePath,
            ]);
            foreach (array_keys(InterviewCriteria::ASPECTS) as $aspect) {
                $assessment = $validated['aspects'][md5($aspect)] ?? null;
                $report->assessments()->updateOrCreate(
                    ['aspect' => $aspect],
                    ['score' => $assessment['score'], 'notes' => $assessment['notes'] ?? null]
                );
            }
        });
        if ($previousSignaturePath && $previousSignaturePath !== $signaturePath) {
            Storage::disk('public')->delete($previousSignaturePath);
        }
        return redirect()->route('admin.reports.show', $report)->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(InterviewReport $report)
    {
        if ($report->signature_path) {
            Storage::disk('public')->delete($report->signature_path);
        }
        $report->delete();
        return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'current_password' => ['nullable', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        if ($request->filled('password') && !$request->filled('current_password')) {
            return back()->withErrors(['current_password' => 'Password lama wajib diisi untuk mengganti password.']);
        }
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }
        $user->save();
        return back()->with('success', 'Pengaturan akun berhasil disimpan.');
    }
}
