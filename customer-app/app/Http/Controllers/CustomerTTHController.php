<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CustomerTTHController extends Controller
{
    public function index() {
        $customers_tth = DB::table('customertth')->get();
        return response()->json($customers_tth);
    }
}
