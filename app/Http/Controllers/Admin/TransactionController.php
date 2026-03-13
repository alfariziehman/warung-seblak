<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'cashier'])->latest()->paginate(15);
        return view('admin.transactions.index', compact('transactions'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaction = Transaction::with(['user', 'cashier', 'transactionItems.product'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Update the status of the specified resource in storage.
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->status = $request->status;
        $transaction->save();

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    /**
     * Show the sales reports page.
     */
    public function reports(Request $request)
    {
        $query = Transaction::where('status', 'completed');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->latest()->get();

        $totalRevenue = $transactions->sum('total_amount');
        $totalTransactions = $transactions->count();
        
        // Calculate total products sold from the filtered transactions
        $transactionIds = $transactions->pluck('id');
        $totalProductsSold = TransactionItem::whereIn('transaction_id', $transactionIds)->sum('quantity');

        return view('admin.reports.index', compact('transactions', 'totalRevenue', 'totalTransactions', 'totalProductsSold'));
    }

    /**
     * Export sales reports.
     */
    public function exportReports(Request $request)
    {
        // Logic for exporting to Excel/PDF will be implemented here.
        // For now, it can redirect back with a message.
        return redirect()->back()->with('info', 'Fitur export akan segera tersedia.');
    }
}
