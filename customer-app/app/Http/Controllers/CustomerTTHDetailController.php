<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CustomerTTHDetailController extends Controller
{
     public function index() {
        $customers_tth_detail = DB::table('customertthdetail')->get();
        return response()->json($customers_tth_detail);
    }
}
