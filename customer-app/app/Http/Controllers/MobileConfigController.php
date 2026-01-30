<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MobileConfigController extends Controller
{
    public function index() {
        $mobile_config = DB::table('mobileconfig')->get();
        return response()->json($mobile_config);
    }
}
