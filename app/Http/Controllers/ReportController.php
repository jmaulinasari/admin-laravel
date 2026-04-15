<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $totalSales = Transaction::sum('subtotal');
        $transactions = Transaction::with('customer', 'service')->get();
        return view('reports.index', compact('totalSales', 'transactions'));
    }
}
