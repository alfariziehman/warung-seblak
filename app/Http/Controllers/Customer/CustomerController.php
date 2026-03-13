<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PDF;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $totalOrders = Transaction::where('user_id', $user->id)->count();
        $completedOrders = Transaction::where('user_id', $user->id)->where('status', 'completed')->count();
        $pendingOrders = Transaction::where('user_id', $user->id)->where('status', 'pending')->count();
        $totalSpent = Transaction::where('user_id', $user->id)->where('status', 'completed')->sum('total_amount');
        
        $recentOrders = Transaction::with('transactionItems.product')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        
        return view('customer.dashboard', compact(
            'totalOrders',
            'completedOrders', 
            'pendingOrders',
            'totalSpent',
            'recentOrders'
        ));
    }

    public function orders()
    {
        $orders = Transaction::with(['transactionItems.product', 'cashier'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        return view('customer.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Transaction::with(['transactionItems.product', 'cashier'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('customer.order-detail', compact('order'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('customer.profile', compact('user'));
    }

    public function downloadReceipt(Transaction $transaction)
    {
        // Ensure the authenticated user owns this transaction
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $pdf = PDF::loadView('customer.receipt-pdf', compact('transaction'));

        return $pdf->download('receipt-' . $transaction->transaction_code . '.pdf');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check current password if new password is provided
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password saat ini tidak benar'])
                    ->withInput();
            }
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }
}
