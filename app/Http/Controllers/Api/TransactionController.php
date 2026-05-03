<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Bütün tranzaksiyaları gətirir
    public function index()
    {
        return response()->json(Transaction::orderBy('transaction_date', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'type' => 'required|in:income,expense',
            'transaction_date' => 'required|date',
        ]);

        $transaction = Transaction::create($validated);
        return response()->json($transaction, 201);
    }


    // Tranzaksiyanı yeniləmək üçün
// TransactionController.php

public function update(Request $request, $id) { // Transaction yox, birbaşa $id
    $transaction = Transaction::findOrFail($id);
    $transaction->update($request->all());
    return response()->json($transaction);
}

public function destroy($id) {
    $transaction = Transaction::findOrFail($id);
    $transaction->delete();
    return response()->json(['message' => 'Silindi']);
}
}