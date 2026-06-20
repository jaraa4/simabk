<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\CounselingMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CounselingController extends Controller
{
    // --- SISWA METHODS ---
    public function siswaIndex()
    {
        $sessions = CounselingSession::where('siswa_id', Auth::id())->latest()->get();
        // Fetch all gurus to populate the request form
        $gurus = User::where('role', 'guru')->get();
        return view('siswa.counseling.index', compact('sessions', 'gurus'));
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'scheduled_at' => 'nullable|date',
        ]);

        CounselingSession::create([
            'siswa_id' => Auth::id(),
            'guru_id' => $request->guru_id,
            'subject' => $request->subject,
            'scheduled_at' => $request->scheduled_at,
            'status' => 'pending',
            'is_anonymous' => $request->has('is_anonymous'),
        ]);

        return back()->with('success', 'Pengajuan konseling berhasil dibuat.');
    }

    // --- GURU METHODS ---
    public function guruIndex()
    {
        $sessions = CounselingSession::where('guru_id', Auth::id())->latest()->get();
        $gurus = User::where('role', 'guru')->orderBy('name')->get();
        return view('guru.counseling.index', compact('sessions', 'gurus'));
    }

    public function guruUpdateStatus(Request $request, $id)
    {
        $session = CounselingSession::findOrFail($id);
        if ($session->guru_id !== Auth::id()) abort(403);

        $request->validate(['status' => 'required|in:approved,completed,rejected']);
        $session->update(['status' => $request->status]);

        return back()->with('success', 'Status sesi konseling diperbarui.');
    }

    // --- SHARED METHODS ---
    public function show($id)
    {
        $session = CounselingSession::with('messages.sender')->findOrFail($id);
        $user = Auth::user();

        // Security check
        if ($session->siswa_id !== $user->id && $session->guru_id !== $user->id) {
            abort(403);
        }

        // Mark messages as read if the other party sent them
        CounselingMessage::where('counseling_session_id', $session->id)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('counseling.chat', compact('session', 'user'));
    }

    public function storeMessage(Request $request, $id)
    {
        $session = CounselingSession::findOrFail($id);
        $user = Auth::user();

        // Security check
        if ($session->siswa_id !== $user->id && $session->guru_id !== $user->id) {
            abort(403);
        }

        $request->validate(['message' => 'required|string']);

        CounselingMessage::create([
            'counseling_session_id' => $session->id,
            'sender_id' => $user->id,
            'message' => $request->message,
        ]);

        return back();
    }

    public function storeGuruBK(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru',
            'school_id' => Auth::user()->school_id ?? 1,
        ]);

        return back()->with('success', 'Akun Guru BK / Psikolog baru berhasil ditambahkan! 🩺✨');
    }
}
