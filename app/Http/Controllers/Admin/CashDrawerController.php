<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashDrawer;
use App\Models\CashTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CashDrawerController extends Controller
{
    public function index(): Response
    {
        $today = now()->toDateString();
        $todayDrawer = CashDrawer::with(['transactions.user', 'user'])
            ->whereDate('date', $today)
            ->first();

        $summary = $this->computeDrawerSummary($todayDrawer);

        $historyDrawers = CashDrawer::with('transactions')
            ->orderByDesc('date')
            ->limit(15)
            ->get()
            ->map(function ($drawer) {
                $sum = $this->computeDrawerSummary($drawer);
                return [
                    'id' => $drawer->id,
                    'date' => $drawer->date->format('Y-m-d'),
                    'status' => $drawer->status,
                    'opening_balance' => $drawer->opening_balance,
                    'cash_income' => $sum['cash_income'],
                    'non_cash_income' => $sum['non_cash_income'],
                    'cash_expense' => $sum['cash_expense'],
                    'expected_cash_closing' => $sum['expected_cash_closing'],
                    'closing_balance' => $drawer->closing_balance,
                    'closed_at' => $drawer->closed_at?->format('d/m/Y H:i'),
                ];
            });

        return Inertia::render('Admin/CashDrawer', [
            'todayDrawer' => $todayDrawer,
            'summary' => $summary,
            'historyDrawers' => $historyDrawers,
        ]);
    }

    public function open(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'opening_balance' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $drawer = CashDrawer::updateOrCreate(
            ['date' => now()->toDateString()],
            [
                'user_id' => $request->user()?->id,
                'opening_balance' => (int) $validated['opening_balance'],
                'status' => 'open',
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', 'Modal awal kasir hari ini berhasil disimpan.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category' => ['required', 'string', 'max:80'],
            'payment_method' => ['required', 'in:cash,transfer,qris'],
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $drawer = CashDrawer::firstOrCreate(
            ['date' => now()->toDateString()],
            ['user_id' => $request->user()?->id, 'opening_balance' => 0, 'status' => 'open']
        );

        if ($drawer->status === 'closed') {
            return back()->with('error', 'Kas harian hari ini sudah ditutup.');
        }

        CashTransaction::create([
            'cash_drawer_id' => $drawer->id,
            'user_id' => $request->user()?->id,
            'type' => $validated['type'],
            'category' => $validated['category'],
            'payment_method' => $validated['payment_method'],
            'amount' => (int) $validated['amount'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Catatan kas harian berhasil disimpan.');
    }

    public function close(Request $request): RedirectResponse
    {
        $drawer = CashDrawer::with('transactions')
            ->whereDate('date', now()->toDateString())
            ->firstOrFail();

        $summary = $this->computeDrawerSummary($drawer);

        $drawer->update([
            'closing_balance' => $summary['expected_cash_closing'],
            'status' => 'closed',
            'closed_at' => now(),
            'notes' => $request->input('notes', $drawer->notes),
        ]);

        return back()->with('success', 'Kas harian berhasil ditutup dan laporan penutupan tersimpan.');
    }

    private function computeDrawerSummary(?CashDrawer $drawer): array
    {
        if (! $drawer) {
            return [
                'opening_balance' => 0,
                'cash_income' => 0,
                'non_cash_income' => 0,
                'cash_expense' => 0,
                'non_cash_expense' => 0,
                'expected_cash_closing' => 0,
                'total_all_income' => 0,
            ];
        }

        $tx = $drawer->transactions;
        $cashIncome = (int) $tx->where('type', 'income')->where('payment_method', 'cash')->sum('amount');
        $nonCashIncome = (int) $tx->where('type', 'income')->where('payment_method', '!=', 'cash')->sum('amount');
        $cashExpense = (int) $tx->where('type', 'expense')->where('payment_method', 'cash')->sum('amount');
        $nonCashExpense = (int) $tx->where('type', 'expense')->where('payment_method', '!=', 'cash')->sum('amount');

        $expectedCash = (int) $drawer->opening_balance + $cashIncome - $cashExpense;

        return [
            'opening_balance' => (int) $drawer->opening_balance,
            'cash_income' => $cashIncome,
            'non_cash_income' => $nonCashIncome,
            'cash_expense' => $cashExpense,
            'non_cash_expense' => $nonCashExpense,
            'expected_cash_closing' => $expectedCash,
            'total_all_income' => $cashIncome + $nonCashIncome,
        ];
    }
}
