<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display POS interface.
     */
    public function pos()
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        return view('pos.index', compact('products', 'customers'));
    }

    /**
     * Process transaction checkout.
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer,e-wallet',
            'payment_amount' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'customer_id' => $validated['customer_id'] ?? null,
                'transaction_number' => Transaction::generateTransactionNumber(),
                'subtotal' => $validated['subtotal'],
                'tax' => $validated['tax'] ?? 0,
                'discount' => $validated['discount'] ?? 0,
                'total' => $validated['total'],
                'status' => 'completed',
            ]);

            // Create transaction items and update stock
            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check stock availability
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                // Create transaction item
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);

                // Update product stock
                $product->decrement('stock', $item['quantity']);
            }

            // Create payment record
            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $validated['payment_amount'],
                'reference_number' => $this->generatePaymentReference($validated['payment_method']),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaction completed successfully',
                'transaction_id' => $transaction->id,
                'transaction_number' => $transaction->transaction_number,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Display transaction history.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'customer', 'items.product']);

        // Date filter
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search by transaction number
        if ($request->has('search') && $request->search) {
            $query->where('transaction_number', 'like', "%{$request->search}%");
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Display transaction receipt.
     */
    public function receipt($id)
    {
        $transaction = Transaction::with(['user', 'customer', 'items.product', 'payments'])
            ->findOrFail($id);

        return view('transactions.receipt', compact('transaction'));
    }

    /**
     * Generate payment reference number.
     */
    private function generatePaymentReference($method)
    {
        $prefix = strtoupper(substr($method, 0, 3));
        $timestamp = now()->format('YmdHis');
        $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$timestamp}-{$random}";
    }
}
