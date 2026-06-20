<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // SISWA: view their own invoices
    public function siswaIndex()
    {
        $invoices = Invoice::where('user_id', Auth::id())->latest()->get();
        return view('siswa.tagihan.index', compact('invoices'));
    }

    // SISWA: simulate payment (mark as paid)
    public function siswaBayar(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);
        if ($invoice->user_id !== Auth::id()) abort(403);
        if ($invoice->status !== 'unpaid') return back()->with('error', 'Tagihan ini sudah dibayar.');

        $request->validate(['payment_method' => 'required|in:qris,gopay,ovo,va_bca,va_bni,va_mandiri']);

        // Simulate payment - in real app would call Midtrans API
        Payment::create([
            'invoice_id'      => $invoice->id,
            'payment_method'  => $request->payment_method,
            'amount_paid'     => $invoice->amount,
            'paid_at'         => now(),
            'payment_details' => ['note' => 'Simulasi pembayaran berhasil'],
        ]);
        $invoice->update(['status' => 'paid']);

        return back()->with('success', 'Pembayaran berhasil! Terima kasih.');
    }

    // GURU: view all siswa invoices
    public function guruIndex()
    {
        $invoices = Invoice::with('user')->latest()->get();
        $users    = User::where('role', 'siswa')->get();
        $unpaidCount = $invoices->where('status', 'unpaid')->count();
        return view('guru.tagihan.index', compact('invoices', 'users', 'unpaidCount'));
    }

    // GURU: create invoice for a siswa
    public function guruStore(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'title'    => 'required|string|max:255',
            'amount'   => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
        ]);
        Invoice::create($request->only('user_id', 'title', 'amount', 'due_date'));
        return back()->with('success', 'Tagihan berhasil ditambahkan.');
    }

    // GURU: delete invoice
    public function guruDelete($id)
    {
        Invoice::findOrFail($id)->delete();
        return back()->with('success', 'Tagihan dihapus.');
    }

    // ADMIN: view all invoices
    public function adminIndex()
    {
        $invoices = Invoice::with('user')->latest()->get();
        $users    = User::where('role', 'siswa')->get();
        return view('admin.tagihan.index', compact('invoices', 'users'));
    }

    // ADMIN: create invoice
    public function adminStore(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'title'    => 'required|string|max:255',
            'amount'   => 'required|numeric|min:1',
            'due_date' => 'nullable|date',
        ]);
        Invoice::create($request->only('user_id', 'title', 'amount', 'due_date'));
        return back()->with('success', 'Tagihan berhasil dibuat.');
    }

    // ADMIN: delete invoice
    public function adminDelete($id)
    {
        Invoice::findOrFail($id)->delete();
        return back()->with('success', 'Tagihan dihapus.');
    }
}
