<?php
namespace App\Http\Controllers;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TracerStudyController extends Controller
{
    public function alumniDashboard() {
        $tracer = TracerStudy::where('user_id', Auth::id())->first();
        return view('alumni.dashboard', compact('tracer'));
    }
    
    public function alumniStore(Request $request) {
        $request->validate([
            'graduation_year' => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'current_status' => 'required|in:bekerja,wirausaha,lanjut studi,mencari kerja',
            'company_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'income' => 'nullable|numeric|min:0',
        ]);
        
        TracerStudy::updateOrCreate(
            ['user_id' => Auth::id()],
            $request->only('graduation_year','current_status','company_name','position','income')
        );
        
        return back()->with('success', 'Data tracer study berhasil disimpan. Terima kasih!');
    }
    
    public function adminIndex() {
        $tracers = TracerStudy::with('user')->latest()->get();
        $stats = [
            'total' => $tracers->count(),
            'bekerja' => $tracers->where('current_status', 'bekerja')->count(),
            'wirausaha' => $tracers->where('current_status', 'wirausaha')->count(),
            'lanjut_studi' => $tracers->where('current_status', 'lanjut studi')->count(),
            'mencari_kerja' => $tracers->where('current_status', 'mencari kerja')->count(),
        ];
        return view('admin.tracer_study.index', compact('tracers', 'stats'));
    }
}
