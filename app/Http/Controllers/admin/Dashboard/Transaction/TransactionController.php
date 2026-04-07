<?php

namespace App\Http\Controllers\Admin\Dashboard\Transaction;

use App\DataTables\Admin\Transaction\TransactionDataTable;
use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index(TransactionDataTable $dataTable)
    {
        return $dataTable->render('admin.dashboard.Transaction.index');
    }

public function show($id)
{
    $transaction = Transaction::findOrFail($id);
    $transaction->load(['user', 'order']);

    return view('admin.dashboard.Transaction.show', compact('transaction'));
}
}
