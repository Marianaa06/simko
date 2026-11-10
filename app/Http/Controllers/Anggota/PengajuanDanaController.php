<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\BudgetPeriod;
use App\Models\Division;
use App\Models\BudgetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PengajuanDanaController extends Controller
{
    /**
     * Menampilkan formulir pengajuan dana.
     */
    public function create()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $periodeAnggaran = BudgetPeriod::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderBy('start_date')
            ->get();

        $divisi = Division::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $kategoriAnggaran = BudgetCategory::where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('anggota.pengajuan-dana.create', compact(
            'periodeAnggaran',
            'divisi',
            'kategoriAnggaran'
        ));
    }

    /**
     * Menyimpan pengajuan dana anggota.
     */
    public function store(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $validated = $request->validate([
            'budget_period_id' => [
                'required',
                'integer',
                Rule::exists('budget_periods', 'id')
                    ->where('organization_id', $organizationId)
                    ->where('is_active', true),
            ],
            'division_id' => [
                'required',
                'integer',
                Rule::exists('divisions', 'id')
                    ->where('organization_id', $organizationId)
                    ->where('is_active', true),
            ],
            'budget_category_id' => [
                'required',
                'integer',
                Rule::exists('budget_categories', 'id')
                    ->where('organization_id', $organizationId)
                    ->where('is_active', true),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requested_amount' => ['required', 'numeric', 'min:1'],
            'activity_date' => ['nullable', 'date'],
        ]);

        $requestNumber = 'REQ-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));

        BudgetRequest::create([
            'organization_id' => $organizationId,
            'budget_period_id' => $validated['budget_period_id'],
            'division_id' => $validated['division_id'],
            'budget_category_id' => $validated['budget_category_id'],
            'user_id' => auth()->id(),
            'request_number' => $requestNumber,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'requested_amount' => $validated['requested_amount'],
            'activity_date' => $validated['activity_date'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('anggota.dashboard')
            ->with('success', 'Pengajuan dana berhasil dikirim.');
    }
}
