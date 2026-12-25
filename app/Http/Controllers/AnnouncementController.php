<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Announcement::with('author')
            ->orderByDesc('is_pinned')
            ->latest();

        if ($user->role !== UserRole::Admin->value) {
            $query->whereIn('target_role', ['all', $user->role]);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $announcements = $query->paginate(12)->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'target_role' => ['required', Rule::in(['all', 'teacher', 'student'])],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $announcement = Announcement::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_role' => $validated['target_role'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        ActivityLog::record('create', "Menerbitkan pengumuman: {$announcement->title}", Announcement::class, $announcement->id);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'target_role' => ['required', Rule::in(['all', 'teacher', 'student'])],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'target_role' => $validated['target_role'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        ActivityLog::record('update', "Memperbarui pengumuman: {$announcement->title}", Announcement::class, $announcement->id);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->update(['archived' => 1]);

        ActivityLog::record('archive', "Mengarsipkan pengumuman: {$announcement->title}", Announcement::class, $announcement->id);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diarsipkan.');
    }
}
