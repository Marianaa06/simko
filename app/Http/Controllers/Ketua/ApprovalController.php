<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\BudgetRequestApproval;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApprovalController extends Controller
{
    /**
     * Menampilkan daftar pengajuan dana.
     */
    public function index(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $query = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
            'budgetPeriod',
        ])
            ->where('organization_id', $organizationId)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->paginate(10)->withQueryString();

        return view('ketua.approvals.index', compact('requests'));
    }

    /**
     * Menampilkan detail pengajuan.
     */
    public function show(BudgetRequest $budgetRequest)
    {
        $this->ensureSameOrganization($budgetRequest);

        $budgetRequest->load([
            'user',
            'division',
            'budgetCategory',
            'budgetPeriod',
            'approvals.user',
        ]);

        return view('ketua.approvals.show', compact('budgetRequest'));
    }

    /**
     * Memproses keputusan Ketua.
     */
    public function decide(Request $request, BudgetRequest $budgetRequest)
    {
        $this->ensureSameOrganization($budgetRequest);

        $validated = $request->validate([
            'action' => [
                'required',
                Rule::in(['approved', 'rejected', 'revision']),
            ],
            'notes' => [
                Rule::requiredIf(
                    in_array($request->input('action'), ['rejected', 'revision'], true)
                ),
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        if ($budgetRequest->status !== 'pending') {
            return back()->with('error', 'Pengajuan ini sudah diproses dan tidak dapat diproses kembali.');
        }

        DB::transaction(function () use ($budgetRequest, $validated) {
            $lockedRequest = BudgetRequest::whereKey($budgetRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                abort(409, 'Pengajuan sudah diproses oleh pengguna lain.');
            }

            $lockedRequest->update([
                'status' => $validated['action'],
            ]);

            BudgetRequestApproval::create([
                'budget_request_id' => $lockedRequest->id,
                'user_id' => Auth::id(),
                'action' => $validated['action'],
                'notes' => $validated['notes'] ?? null,
            ]);

            app(AuditLogService::class)->record(
                action: 'UPDATE',
                module: 'Persetujuan Dana',
                description: 'Ketua memproses pengajuan ' .
                    $lockedRequest->request_number .
                    ' dengan keputusan ' . $validated['action'],
                oldValues: [
                    'status' => 'pending',
                ],
                newValues: [
                    'status' => $validated['action'],
                    'notes' => $validated['notes'] ?? null,
                ]
            );
        });

        return redirect()
            ->route('ketua.approvals.show', $budgetRequest)
            ->with('success', 'Keputusan pengajuan berhasil disimpan.');
    }

    /**
     * Memastikan pengajuan berasal dari organisasi aktif.
     */
    private function ensureSameOrganization(BudgetRequest $budgetRequest): void
    {
        abort_unless(
            $budgetRequest->organization_id == session('active_organization_id'),
            404
        );
    }
}
