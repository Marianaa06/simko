<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\BudgetPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KasOrganisasiController extends Controller
{
    /**
     * Menampilkan halaman kas organisasi.
     */
    public function index(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        // Mengambil seluruh transaksi organisasi aktif.
        $baseQuery = Transaction::where('organization_id', $organizationId);

        // Ringkasan keuangan.
        $totalPemasukan = (clone $baseQuery)
            ->where('type', 'income')
            ->sum('amount');

        $totalPengeluaran = (clone $baseQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalTransaksi = (clone $baseQuery)->count();

        // Filter transaksi.
        $query = Transaction::with(['user', 'budgetPeriod'])
            ->where('organization_id', $organizationId);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', '%' . $search . '%')
                    ->orWhere('transaction_number', 'like', '%' . $search . '%');
            });
        }

        $transaksi = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Periode anggaran aktif milik organisasi.
        $periodeAnggaran = BudgetPeriod::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderByDesc('start_date')
            ->get();

        return view('bendahara.kas-organisasi.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'totalTransaksi',
            'transaksi',
            'periodeAnggaran'
        ));
    }

    /**
     * Menyimpan transaksi pemasukan atau pengeluaran.
     */
    public function store(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $validated = $request->validate([
            'budget_period_id' => 'required|integer',
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ], [
            'budget_period_id.required' => 'Periode anggaran wajib dipilih.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'type.in' => 'Jenis transaksi tidak valid.',
            'description.required' => 'Keterangan transaksi wajib diisi.',
            'amount.required' => 'Jumlah transaksi wajib diisi.',
            'amount.numeric' => 'Jumlah transaksi harus berupa angka.',
            'amount.min' => 'Jumlah transaksi harus lebih dari nol.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Format tanggal transaksi tidak valid.',
        ]);

        // Pastikan periode anggaran milik organisasi aktif
        // dan masih berstatus aktif.
        $periode = BudgetPeriod::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->find($validated['budget_period_id']);

        if (!$periode) {
            return back()
                ->withInput()
                ->withErrors([
                    'budget_period_id' => 'Periode anggaran tidak valid atau sudah tidak aktif.'
                ]);
        }

        // Membuat nomor transaksi otomatis.
        $nomorTransaksi = 'TRX-' . now()->format('YmdHis')
            . '-' . Str::upper(Str::random(5));

        Transaction::create([
            'organization_id' => $organizationId,
            'budget_period_id' => $periode->id,
            'user_id' => auth()->id(),
            'transaction_number' => $nomorTransaksi,
            'type' => $validated['type'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('bendahara.kas-organisasi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }
}
