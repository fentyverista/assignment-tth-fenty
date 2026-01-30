<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index() {
        $customers=Customer::all();
        return view ('customers.index', compact('customers'));

        // $customers = DB::table('customer')->get();
        // return response()->json($customers);
    }
}
