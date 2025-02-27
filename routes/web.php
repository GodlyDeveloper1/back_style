<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {

    // $general = DB::table('general')->first();
    // $mtn = DB::table('data_plan')
    //     ->where(['network' => 'MTN', 'plan_status' => 1])
    //     ->orderBy('id', 'asc')
    //     ->get();

    // $glo = DB::table('data_plan')
    //     ->where(['network' => 'GLO', 'plan_status' => 1])
    //     ->get();
    // $mobile = DB::table('data_plan')
    //     ->where(['network' => '9MOBILE', 'plan_status' => 1])
    //     ->get();
    // $airtel = DB::table('data_plan')
    //     ->where(['network' => 'AIRTEL', 'plan_status' => 1])
    //     ->get();

    //     //special
    //     $mtn1 = DB::table('special_plan')
    //     ->where(['network' => 'MTN', 'plan_status' => 1])
    //     ->orderBy('id', 'asc')
    //     ->get();

    // $glo1 = DB::table('special_plan')
    //     ->where(['network' => 'GLO', 'plan_status' => 1])
    //     ->get();
    // $mobile1 = DB::table('special_plan')
    //     ->where(['network' => '9MOBILE', 'plan_status' => 1])
    //     ->get();
    // $airtel1 = DB::table('special_plan')
    //     ->where(['network' => 'AIRTEL', 'plan_status' => 1])
    //     ->get();

    // return view('welcome', [
    //     'general' => $general,
    //     'mtn' => $mtn,
    //     'airtel' => $airtel,
    //     'glo' => $glo,
    //     'mobile' => $mobile,
    //     'mtn1' => $mtn1,
    //     'airtel1' => $airtel1,
    //     'glo1' => $glo1,
    //     'mobile1' => $mobile1
    // ]);
    return redirect(env('APP_URL'));
});
