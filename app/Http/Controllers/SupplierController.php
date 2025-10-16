<?php

namespace App\Http\Controllers;

use App\Models\Supplier;

class SupplierController extends Controller
{
    // Display a list of all suppliers
    public function index()
    {

        $suppliers = Supplier::all();

        return view('suppliers.index', compact('suppliers'));
    }
}
