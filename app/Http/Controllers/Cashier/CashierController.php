<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PDF;

class CashierController extends Controller
{
    /**
     * Redirect to the primary cashier page, which is pending orders.
     */
    public function dashboard()
    {
        return redirect()->route('cashier.orders.pending');
    }


    /**
     * Display a listing of the transactions processed by the cashier.
     */
    public function transactions()
    {
        $transactions = Transaction::where('cashier_id', Auth::id())
            ->with('user')
            ->latest()
            ->paginate(15);
        return view('cashier.transactions', compact('transactions'));
    }

    /**
     * Show the daily sales report for the cashier.
     */
    public function dailyReport()
    {
        $today = Carbon::today();
        $dailyTransactions = Transaction::where('cashier_id', Auth::id())
            ->whereDate('created_at', $today)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $dailyRevenue = $dailyTransactions->sum('total_amount');
        $dailyTransactionsCount = $dailyTransactions->count();

        return view('cashier.daily-report', compact('dailyTransactions', 'dailyRevenue', 'dailyTransactionsCount'));
    }

    /**
     * Display a listing of pending orders from customers.
     */
    public function pendingOrders()
    {
        $pendingOrders = Transaction::where('status', 'pending')
            ->with('user', 'transactionItems.product')
            ->latest()
            ->get();
            
        return view('cashier.pending-orders', compact('pendingOrders'));
    }

    /**
     * Mark a pending order as completed.
     */
    public function completeOrder(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->route('cashier.orders.pending')->with('error', 'Transaksi ini tidak dapat diselesaikan.');
        }

        $transaction->update([
            'status' => 'completed',
            'cashier_id' => Auth::id(),
        ]);

        return redirect()->route('cashier.orders.pending')->with('success', 'Transaksi berhasil diselesaikan.');
    }

    /**
     * Print a receipt for the specified transaction.
     */
    public function printReceipt(string $id)
    {
        $transaction = Transaction::with(['cashier', 'transactionItems.product'])
            ->where('cashier_id', Auth::id())
            ->findOrFail($id);

        $pdf = PDF::loadView('cashier.receipt', compact('transaction'));
        // Set paper size for thermal printer (e.g., 80mm width)
        $pdf->setPaper([0, 0, 226.77, 400]); // Custom size for 80mm width, height adjusted

        return $pdf->stream('receipt-' . $transaction->transaction_code . '.pdf');
    }

    /**
     * Print the daily sales report for the cashier.
     */
    public function printDailyReport()
    {
        $today = Carbon::today();
        $cashier = Auth::user();

        $dailyTransactions = Transaction::where('cashier_id', $cashier->id)
            ->whereDate('created_at', $today)
            ->where('status', 'completed')
            ->with('user')
            ->latest()
            ->get();

        $dailyRevenue = $dailyTransactions->sum('total_amount');
        $dailyTransactionsCount = $dailyTransactions->count();

        $data = [
            'dailyTransactions' => $dailyTransactions,
            'dailyRevenue' => $dailyRevenue,
            'dailyTransactionsCount' => $dailyTransactionsCount,
            'cashierName' => $cashier->name,
            'reportDate' => $today->format('d F Y'),
        ];

        $pdf = PDF::loadView('cashier.daily-report-pdf', $data);

        return $pdf->stream('laporan-harian-' . $today->format('Y-m-d') . '.pdf');
    }
}
