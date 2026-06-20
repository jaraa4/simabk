<?php
namespace App\Http\Controllers;
use App\Models\FacilityReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacilityReportController extends Controller
{
    public function index() {
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'guru') {
            // Admin & Guru see ALL reports (guru read-only, no store form)
            $reports = FacilityReport::with('reporter')->latest()->get();
        } else {
            // Siswa only sees their own reports
            $reports = FacilityReport::where('reporter_id', Auth::id())->latest()->get();
        }
        return view('pengaduan.index', compact('reports'));
    }
    
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);
        
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('facility-reports', 'public');
        }
        
        FacilityReport::create([
            'reporter_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'photo_path' => $photoPath,
        ]);
        
        return back()->with('success', 'Laporan berhasil dikirim. Tim Sarpras akan segera menindaklanjuti.');
    }
    
    public function updateStatus(Request $request, $id) {
        // Only admin and guru
        if (!in_array(Auth::user()->role, ['admin', 'guru'])) {
            abort(403);
        }
        $report = FacilityReport::findOrFail($id);
        $request->validate(['status' => 'required|in:pending,processing,resolved']);
        $report->update(['status' => $request->status]);
        return back()->with('success', 'Status laporan diperbarui.');
    }
}
