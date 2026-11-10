<?php

namespace App\Http\Controllers;

use App\Models\BudgetCategory;
use App\Models\BudgetPeriod;
use App\Models\BudgetRequest;
use App\Models\Division;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BudgetRequestController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        // Anggota hanya melihat pengajuan miliknya sendiri
        $requests = BudgetRequest::with([
            'budgetPeriod',
            'division',
            'budgetCategory',
            'user',
        ])
            ->where('organization_id', $organizationId)
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view(
            'anggota.pengajuan-dana.index',
            compact('organization', 'requests')
        );
    }

    public function create()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        $budgetPeriods = BudgetPeriod::where(
            'organization_id',
            $organizationId
        )
            ->where('is_active', true)
            ->orderBy('start_date')
            ->get();

        $divisions = Division::where(
            'organization_id',
            $organizationId
        )
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = BudgetCategory::where(
            'organization_id',
            $organizationId
        )
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'anggota.pengajuan-dana.create',
            compact('organization', 'budgetPeriods', 'divisions', 'categories')
        );
    }

    public function store(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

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
            'requested_amount' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999999.99',
            ],
            'activity_date' => ['nullable', 'date'],
        ]);

        $budgetPeriod = BudgetPeriod::where(
            'organization_id',
            $organizationId
        )->findOrFail($validated['budget_period_id']);

        if ($validated['activity_date'] ?? false) {
            $activityDate = $validated['activity_date'];

            if (
                $activityDate < $budgetPeriod->start_date->format('Y-m-d') ||
                $activityDate > $budgetPeriod->end_date->format('Y-m-d')
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'activity_date' =>
                        'Tanggal kegiatan harus berada dalam periode anggaran yang dipilih.',
                    ]);
            }
        }

        DB::transaction(function () use (
            $validated,
            $organizationId,
            $request
        ) {
            BudgetRequest::create([
                'organization_id' => $organizationId,
                'budget_period_id' => $validated['budget_period_id'],
                'division_id' => $validated['division_id'],
                'budget_category_id' => $validated['budget_category_id'],
                'user_id' => $request->user()->id,
                'request_number' => 'SIMKO-' . now()->format('Ymd') . '-' .
                    strtoupper(Str::random(6)),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'requested_amount' => $validated['requested_amount'],
                'activity_date' => $validated['activity_date'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('anggota.pengajuan-dana.index')
            ->with('success', 'Pengajuan dana berhasil dibuat.');
    }
}
