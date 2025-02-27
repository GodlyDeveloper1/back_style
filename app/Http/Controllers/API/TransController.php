<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
class TransController extends Controller
{
    public function AllTrans(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                        $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                        $set_g = DB::table('message')->where(['username' => $user->username ])->orderBy('id', 'desc')->get();
                        $set2g = DB::table('message')->where(['plan_status' => 1,'username' => $user->username])->orderBy('id', 'desc')->get();
                        $set3g = DB::table('message')->where(['plan_status' => 0,'username' => $user->username])->orderBy('id', 'desc')->get();
                        $fail = DB::table('message')->where(['plan_status' => 2,'username' => $user->username])->orderBy('id', 'desc')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g,
                                'active' => $set2g,
                                'de' => $set3g,
                                'fail' => $fail
                            ])->setStatusCode(200);
                       }
                       else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Cannot fetch Data'
                            ])->setStatusCode(403);
                       }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Hmm, Something Went Wrong'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hey, Sign In To Continue'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }
    public function AllData(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                        $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                        $set_g = DB::table('data')
                        ->where('username', $user->username)
                        ->orderBy('id', 'desc')
                        ->get();

                    $set2g = DB::table('data')
                        ->where([
                            'plan_status' => 1,
                            'username' => $user->username
                        ])
                        ->orderBy('id', 'desc')
                        ->get();

                    $set3g = DB::table('data')
                        ->where([
                            'plan_status' => 0,
                            'username' => $user->username
                        ])
                        ->orderBy('id', 'desc')
                        ->get();

                    $fail = DB::table('data')
                        ->where([
                            'plan_status' => 2,
                            'username' => $user->username
                        ])
                        ->orderBy('id', 'desc')
                        ->get();

                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g,
                                'active' => $set2g,
                                'de' => $set3g,
                                'fail' => $fail
                            ])->setStatusCode(200);
                       }
                       else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Cannot fetch Data'
                            ])->setStatusCode(403);
                       }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Hmm, Something Went Wrong'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hey, Sign In To Continue'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function AllAirtime(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                        $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                       $set_g = DB::table('airtime')->where(['username' => $user->username ])->orderBy('id', 'desc')->get();
                       $set2g = DB::table('airtime')->where(['plan_status' => 1,'username' => $user->username])->orderBy('id', 'desc')->get();
                       $set3g = DB::table('airtime')->where(['plan_status' => 0,'username' => $user->username]->orderBy('id', 'desc'))->get();
                       $fail = DB::table('airtime')->where(['plan_status' => 2,'username' => $user->username])->orderBy('id', 'desc')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g,
                                'active' => $set2g,
                                'de' => $set3g,
                                'fail' => $fail
                            ])->setStatusCode(200);
                       }
                       else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Cannot fetch Data'
                            ])->setStatusCode(403);
                       }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Hmm, Something Went Wrong'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hey, Sign In To Continue'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function AllAdminAirtime(Request $request) {
        $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $allowed_origins)) {
            $user_id = $this->verifytoken($request->id);
            $is_admin = DB::table('users')->where([
                'status' => 1,
                'id' => $user_id,
                'type' => 'ADMIN'
            ])->count();
    
            if ($request->id && $is_admin === 1) {
                $all_airtime = DB::table('airtime')->orderBy('id', 'desc')->get();
                $active_airtime = DB::table('airtime')->where('plan_status', 1)->orderBy('id', 'desc')->get();
                $inactive_airtime = DB::table('airtime')->where('plan_status', 0)->orderBy('id', 'desc')->get();
                $failed_airtime = DB::table('airtime')->where('plan_status', 2)->orderBy('id', 'desc')->get();
    
                if ($all_airtime) {
                    return response()->json([
                        'status' => 'success',
                        'set' => $all_airtime,
                        'active' => $active_airtime,
                        'de' => $inactive_airtime,
                        'fail' => $failed_airtime
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Cannot fetch Data'
                    ], 403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmm, Something Went Wrong'
                ], 403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ], 403);
        }
    }
    
    public function AllAdminTrans(Request $request) {
        $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $allowed_origins)) {
            $user_id = $this->verifytoken($request->id);
            $is_admin = DB::table('users')->where([
                'status' => 1,
                'id' => $user_id,
                'type' => 'ADMIN'
            ])->count();
    
            if ($request->id && $is_admin === 1) {
                $all_trans = DB::table('message')->orderBy('id', 'desc')->get();
                $active_trans = DB::table('message')->where('plan_status', 1)->orderBy('id', 'desc')->get();
                $inactive_trans = DB::table('message')->where('plan_status', 0)->orderBy('id', 'desc')->get();
                $failed_trans = DB::table('message')->where('plan_status', 2)->orderBy('id', 'desc')->get();
    
                if ($all_trans) {
                    return response()->json([
                        'status' => 'success',
                        'set' => $all_trans,
                        'active' => $active_trans,
                        'de' => $inactive_trans,
                        'fail' => $failed_trans
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Cannot fetch Data'
                    ], 403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmm, Something Went Wrong'
                ], 403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ], 403);
        }
    }
     
    public function AllDepositTrans(Request $request) {
        $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $allowed_origins)) {
            $user_id = $this->verifytoken($request->id);
            $is_admin = DB::table('users')->where([
                'status' => 1,
                'id' => $user_id,
                'type' => 'ADMIN'
            ])->count();
    
            if ($request->id && $is_admin === 1) {
                $all_trans = DB::table('deposit')->orderBy('id', 'desc')->get();
                $active_trans = DB::table('deposit')->where('status', 1)->orderBy('id', 'desc')->get();
                $inactive_trans = DB::table('deposit')->where('status', 0)->orderBy('id', 'desc')->get();
                $failed_trans = DB::table('deposit')->where('status', 2)->orderBy('id', 'desc')->get();
    
                if ($all_trans) {
                    return response()->json([
                        'status' => 'success',
                        'set' => $all_trans,
                        'active' => $active_trans,
                        'de' => $inactive_trans,
                        'fail' => $failed_trans
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Cannot fetch Data'
                    ], 403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmm, Something Went Wrong'
                ], 403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ], 403);
        }
    }

    public function AllAdminData(Request $request) {
        $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $allowed_origins)) {
            $user_id = $this->verifytoken($request->id);
            $is_admin = DB::table('users')->where([
                'status' => 1,
                'id' => $user_id,
                'type' => 'ADMIN'
            ])->count();
    
            if ($request->id && $is_admin === 1) {
                $all_airtime = DB::table('data')->orderBy('id', 'desc')->get();
                $active_airtime = DB::table('data')->where('plan_status', 1)->orderBy('id', 'desc')->get();
                $inactive_airtime = DB::table('data')->where('plan_status', 0)->orderBy('id', 'desc')->get();
                $failed_airtime = DB::table('data')->where('plan_status', 2)->orderBy('id', 'desc')->get();
    
                if ($all_airtime) {
                    return response()->json([
                        'status' => 'success',
                        'set' => $all_airtime,
                        'active' => $active_airtime,
                        'de' => $inactive_airtime,
                        'fail' => $failed_airtime
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Cannot fetch Data'
                    ], 403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmm, Something Went Wrong'
                ], 403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ], 403);
        }
    }
    
    public function AllBill(Request $request) {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));

        if (!in_array($request->headers->get('origin'), $explode_url)) {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }

        if (empty($request->id)) {
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
            ])->setStatusCode(403);
        }

        $user_id = $this->verifytoken($request->id);
        $godly_check = DB::table('users')->where(['status' => 1, 'id' => $user_id])->count();

        if ($godly_check !== 1) {
            return response()->json([
                'status' => 403,
                'message' => 'Hmm, Something Went Wrong'
            ])->setStatusCode(403);
        }

        $user = DB::table('users')->where(['status' => 1, 'id' => $user_id])->first();

        $set_g = DB::table('bill')->where('username', $user->username)->orderBy('id', 'desc')->get();
        $set2g = DB::table('bill')->where(['plan_status' => 1, 'username' => $user->username])->orderBy('id', 'desc')->get();
        $set3g = DB::table('bill')->where(['plan_status' => 0, 'username' => $user->username])->orderBy('id', 'desc')->get();
        $fail = DB::table('bill')->where(['plan_status' => 2, 'username' => $user->username])->orderBy('id', 'desc')->get();

        if ($set_g || $set2g || $set3g || $fail) {
            return response()->json([
                'status' => 'success',
                'set' => $set_g,
                'active' => $set2g,
                'de' => $set3g,
                'fail' => $fail
            ])->setStatusCode(200);
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Cannot fetch Data'
            ])->setStatusCode(403);
        }
    }



    public function AllSpecial(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                        $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                       $set_g = DB::table('special')->where(['username' => $user->username ])->orderBy('id', 'desc')->get();
                       $set2g = DB::table('special')->where(['plan_status' => 1,'username' => $user->username])->orderBy('id', 'desc')->get();
                       $set3g = DB::table('special')->where(['plan_status' => 0,'username' => $user->username])->orderBy('id', 'desc')->get();
                       $fail = DB::table('special')->where(['plan_status' => 2,'username' => $user->username])->orderBy('id', 'desc')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g,
                                'active' => $set2g,
                                'de' => $set3g,
                                'fail' => $fail
                            ])->setStatusCode(200);
                       }
                       else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Cannot fetch Data'
                            ])->setStatusCode(403);
                       }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Hmm, Something Went Wrong'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hey, Sign In To Continue'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function AllDeposit(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $userId = $this->verifytoken($request->id);
                $user = DB::table('users')->where(['status' => 1, 'id' => $userId])->first();

                if ($user) {
                    $deposits = DB::table('deposit')
                                  ->where(['username' => $user->username])
                                  ->orderBy('id', 'asc')
                                  ->take(10)
                                  ->get();

                    if ($deposits->isNotEmpty()) {
                        return response()->json([
                            'status' => 'success',
                            'set' => $deposits,
                        ], 200);
                    } else {
                        return response()->json([
                            'status' => 'success',
                            'set' => [],
                            'message' => 'No deposits found'
                        ], 200);
                    }
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User not found'
                    ], 404);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User ID is required'
                ], 400);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request'
            ], 403);
        }
    }


    public function AllDepoGet(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                        $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                       $set_g = DB::table('deposit')->where(['username' => $user->username ])->orderBy('id', 'desc')->get();
                       $set2g = DB::table('deposit')->where(['status' => 1,'username' => $user->username])->orderBy('id', 'desc')->get();
                       $set3g = DB::table('deposit')->where(['status' => 0,'username' => $user->username])->orderBy('id', 'desc')->get();
                       $fail = DB::table('deposit')->where(['status' => 2,'username' => $user->username])->orderBy('id', 'desc')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g,
                                'active' => $set2g,
                                'de' => $set3g,
                                'fail' => $fail
                            ])->setStatusCode(200);
                       }
                       else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Cannot fetch Data'
                            ])->setStatusCode(403);
                       }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Hmm, Something Went Wrong'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hey, Sign In To Continue'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }



    public function Special(Request $request) {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));

        if (!in_array($request->headers->get('origin'), $explode_url)) {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }

        if (empty($request->id)) {
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
            ])->setStatusCode(403);
        }

        $user_id = $this->verifytoken($request->id);
        $godly_check = DB::table('users')->where(['status' => 1, 'id' => $user_id])->count();

        if ($godly_check !== 1) {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }

        $user = DB::table('users')->where(['status' => 1, 'id' => $user_id])->first();
        $settings = DB::table('settings')->first();

        if ($user->bal < $settings->special) {
            return response()->json([
                'status' => 403,
                'message' => 'Insufficient Balance'
            ])->setStatusCode(403);
        }

        if (!is_numeric($user->bal)) {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid User Balance'
            ])->setStatusCode(403);
        }

        if ($user->type !== 'PRO') {
            return response()->json([
                'status' => 403,
                'message' => 'You Are A Special User Already'
            ])->setStatusCode(403);
        }

        // Perform the upgrade
        $new_balance = $user->bal - $settings->special;
        DB::table('users')->where('id', $user->id)->update(['bal' => $new_balance, 'type' => 'SPECIAL' , 'godly_limit' => '10000']);
        DB::table('notif')->insert([
            'username' => $user->username,
            'message' => 'You Have Been Upgraded To A Special User Successfully',
            'date' => $this->system_date()
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Upgraded To A Special User Successfully'
        ]);
    }

    public function GetPrice(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                        'setting' => DB::table('settings')->first()
                    ]);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
            }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetAPI(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'url' => env('URL_BOY'),
                        'status' => 200,
                        'message' => 'Taking You To The Nearest Agent'
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function GetData(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('data')->where(['transid' => $request->check_gold])->first()
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetAirtime(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('airtime')->where(['transid' => $request->check_gold])->first()
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetTransfer(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('transfer')->where(['transid' => $request->check_gold])->first()
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetSpecial(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('special')->where(['trans_id' => $request->check_gold])->first()
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetDeposit(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('deposit')->where(['transid' => $request->check_gold])->first()
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetBill(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('bill')->where(['transid' => $request->check_gold])->first()
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
              }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function GetBillPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('bill_plan')->get()
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function GetSetting(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                    return response()->json([
                        'status' => 200,
                         'set' => DB::table('settings')->get()
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function FindAcount(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if (!empty($request->id)) {
                if($godly_check->count() === 1){

                    $accountNumber = $request->account_number;
                    $bankCode = $request->bank_code;
                    $gdev = DB::table('gdev_key')->first();

                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . $gdev->paystack_sk,
                    ])->get('https://api.paystack.co/bank/resolve', [
                        'account_number' => $accountNumber,
                        'bank_code' => $bankCode,
                    ]);
                    file_put_contents('paysy.txt' , $response);
                    if(isset($response["data"]["account_name"])){
                        return response()->json([
                            'status' => 200,
                            'account_name' => $response["data"]["account_name"]
                        ])->setStatusCode(200);
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Incorrect Details'
                        ])->setStatusCode(403);
                    }


                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
                        }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function SaveAccount(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $user = $godly_check->first();

                  $acc_name = $request->account_number;
                  $bank_name = $request->bank_name;
                  $name = $request->name;


                   DB::table('users')->where('id',$user->id)->update([
                    'acc_name' => $acc_name,
                    'acc_bank' => $bank_name,
                    'bank_name' => $name
                   ]);


                    return response()->json([
                        'status' => 200,
                        'message' => 'Bank Details Saved Successfully'
                    ])->setStatusCode(200);


                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Broswer'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'reload The Browser'
                ])->setStatusCode(403);
           }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function TransGet(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $check_user = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id)])->where(function ($query) {
                    $query->where('type', 'ADMIN');
                });
                if ($check_user->count() > 0) {
                    // all here
                    if ($request->status == 'TODAY') {
                        $data_trans = DB::table('data')->whereDate('plan_date',  Carbon::now("Africa/Lagos"))->where(['plan_status' => 1])->get();
                        $airtime_trans = DB::table('airtime')->whereDate('plan_date',  Carbon::now("Africa/Lagos"))->where(['plan_status' => 1])->get();
                        $cable_trans = DB::table('cable')->whereDate('plan_date',  Carbon::now("Africa/Lagos"))->where(['plan_status' => 1])->get();
                        $deposit_trans = DB::table('deposit')->whereDate('date',  Carbon::now("Africa/Lagos"))->where(['status' => 1])->get();
                        $spend_trans = DB::table('message')->where(function ($query) {
                            $query->where('role', '!=', 'credit');
                            $query->where('plan_status', '!=', 2);
                        })->whereDate('date',  Carbon::now("Africa/Lagos"))->where(['plan_status' => 1])->get();
                        $bill_trans = DB::table('bill')->whereDate('plan_date',  Carbon::now("Africa/Lagos"))->where(['plan_status' => 1])->get();
                    } else if ($request->status == '7DAYS') {
                        $data_trans = DB::table('data')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['plan_status' => 1])->get();
                        $airtime_trans = DB::table('airtime')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['plan_status' => 1])->get();
                        $cable_trans = DB::table('cable')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['plan_status' => 1])->get();
                        $deposit_trans = DB::table('deposit')->whereDate('date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['status' => 1])->get();
                        $spend_trans = DB::table('message')->where(function ($query) {
                            $query->where('role', '!=', 'credit');
                            $query->where('plan_status', '!=', 2);
                        })->whereDate('date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['plan_status' => 1])->get();
                        $bill_trans = DB::table('bill')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(7))->where(['plan_status' => 1])->get();
                    } else if ($request->status == '30DAYS') {
                        $data_trans = DB::table('data')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['plan_status' => 1])->get();
                        $airtime_trans = DB::table('airtime')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['plan_status' => 1])->get();
                        $cable_trans = DB::table('cable')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['plan_status' => 1])->get();
                        $deposit_trans = DB::table('deposit')->whereDate('date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['status' => 1])->get();
                        $spend_trans = DB::table('message')->where(function ($query) {
                            $query->where('role', '!=', 'credit');
                            $query->where('plan_status', '!=', 2);
                        })->whereDate('date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['plan_status' => 1])->get();
                        $bill_trans = DB::table('bill')->whereDate('plan_date', '>',  Carbon::now("Africa/Lagos")->subDays(30))->where(['plan_status' => 1])->get();
                    } else if ($request->status == 'ALL TIME') {
                        $data_trans = DB::table('data')->where(['plan_status' => 1])->get();
                        $airtime_trans = DB::table('airtime')->where(['plan_status' => 1])->get();
                        $cable_trans = DB::table('cable')->where(['plan_status' => 1])->get();
                        $deposit_trans = DB::table('deposit')->where(['status' => 1])->get();
                        $spend_trans = DB::table('message')->where(function ($query) {
                            $query->where('role', '!=', 'credit');
                            $query->where('plan_status', '!=', 2);
                        })->where(['plan_status' => 1])->get();
                        $bill_trans = DB::table('bill')->where(['plan_status' => 1])->get();
                    }
                    else if ($request->status == 'CUSTOM USER') {
                        if ((isset($request->from)) and isset($request->to)) {
                            if (!empty($request->username)) {
                                if ((!empty($request->from)) and !empty($request->to)) {
                                    if (DB::table('users')->where(['username' => $request->username])->count() == 1) {
                                        $start_date = Carbon::parse($request->from . ' 00:00:00')->toDateTimeString();
                                        $end_date = Carbon::parse($request->to . ' 23:59:59')->toDateTimeString();
                                        $data_trans = DB::table('data')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1, 'username' => $request->username])->get();
                                        $airtime_trans = DB::table('airtime')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1, 'username' => $request->username])->get();
                                        $cable_trans = DB::table('cable')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1, 'username' => $request->username])->get();
                                        $deposit_trans = DB::table('deposit')->whereBetween('date', [$start_date, $end_date])->where(['status' => 1, 'username' => $request->username])->get();
                                        $spend_trans = DB::table('message')->where(function ($query) {
                                            $query->where('role', '!=', 'credit');
                                            $query->where('plan_status', '!=', 2);
                                        })->whereBetween('date', [$start_date, $end_date])->where(['plan_status' => 1, 'username' => $request->username])->get();
                                        $bill_trans = DB::table('bill')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1, 'username' => $request->username])->get();

                                    } else {
                                        return response()->json([
                                            'message' => 'Invalid User Username'
                                        ])->setStatusCode(403);
                                    }
                                } else {
                                    return response()->json([
                                        'message' => 'start date and end date required'
                                    ])->setStatusCode(403);
                                }
                            } else {
                                return response()->json([
                                    'messsage' => ' Username Required'
                                ])->setStatusCode(403);
                            }
                        } else {
                            return response()->json([
                                'message' => 'start date and end date required'
                            ])->setStatusCode(403);
                        }
                    } else {
                        if ((isset($request->from)) and isset($request->to)) {
                            if ((!empty($request->from)) and !empty($request->to)) {
                                $start_date = Carbon::parse($request->from . ' 00:00:00')->toDateTimeString();
                                $end_date = Carbon::parse($request->to . ' 23:59:59')->toDateTimeString();
                                $data_trans = DB::table('data')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1])->get();
                                $airtime_trans = DB::table('airtime')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1])->get();
                                $cable_trans = DB::table('cable')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1])->get();
                                $deposit_trans = DB::table('deposit')->whereBetween('date', [$start_date, $end_date])->where(['status' => 1])->get();
                                $spend_trans = DB::table('message')->where(function ($query) {
                                    $query->where('role', '!=', 'credit');
                                    $query->where('plan_status', '!=', 2);
                                })->whereBetween('date', [$start_date, $end_date])->where(['plan_status' => 1])->get();
                                $bill_trans = DB::table('bill')->whereBetween('plan_date', [$start_date, $end_date])->where(['plan_status' => 1])->get();
                            } else {
                                return response()->json([
                                    'message' => 'start date and end date required'
                                ])->setStatusCode(403);
                            }
                        } else {
                            return response()->json([
                                'message' => 'start date and end date required'
                            ])->setStatusCode(403);
                        }
                    }
                    // FOR DATA
                    $mtn_g = 0;
                    $mtn_sme = 0;
                    $mtn_cg = 0;
                    $mtn_g_bal = 0;
                    $mtn_cg_bal = 0;
                    $mtn_sme_bal = 0;

                    $airtel_g = 0;
                    $airtel_sme = 0;
                    $airtel_cg = 0;
                    $airtel_g_bal = 0;
                    $airtel_cg_bal = 0;
                    $airtel_sme_bal = 0;

                    $glo_g = 0;
                    $glo_sme = 0;
                    $glo_cg = 0;
                    $glo_g_bal = 0;
                    $glo_cg_bal = 0;
                    $glo_sme_bal = 0;

                    $mobile_g = 0;
                    $mobile_sme = 0;
                    $mobile_cg = 0;
                    $mobile_g_bal = 0;
                    $mobile_cg_bal = 0;
                    $mobile_sme_bal = 0;
                    foreach ($data_trans as $data) {
                        if ($data->network == 'MTN' and $data->network_type == 'GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mtn_g += $gb;
                            $mtn_g_bal  += $data->amount;
                        } else if ($data->network == 'MTN' and $data->network_type == 'SME') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mtn_sme += $gb;
                            $mtn_sme_bal  += $data->amount;
                        } else if ($data->network == 'MTN' and $data->network_type == 'COOPERATE GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mtn_cg += $gb;
                            $mtn_cg_bal  += $data->amount;
                        } else if ($data->network == 'AIRTEL' and $data->network_type == 'GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $airtel_g += $gb;
                            $airtel_g_bal  += $data->amount;
                        } else if ($data->network == 'AIRTEL' and $data->network_type == 'SME') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $airtel_sme += $gb;
                            $airtel_sme_bal  += $data->amount;
                        } else if ($data->network == 'AIRTEL' and $data->network_type == 'COOPERATE GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $airtel_cg += $gb;
                            $airtel_cg_bal  += $data->amount;
                        } else if ($data->network == 'GLO' and $data->network_type == 'GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $glo_g += $gb;
                            $glo_g_bal  += $data->amount;
                        } else if ($data->network == 'GLO' and $data->network_type == 'SME') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $glo_sme += $gb;
                            $glo_sme_bal  += $data->amount;
                        } else if ($data->network == 'GLO' and $data->network_type == 'COOPERATE GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $glo_cg += $gb;
                            $glo_cg_bal  += $data->amount;
                        } else if ($data->network == '9MOBILE' and $data->network_type == 'GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mobile_g += $gb;
                            $mobile_g_bal  += $data->amount;
                        } else if ($data->network == '9MOBILE' and $data->network_type == 'SME') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mobile_sme += $gb;
                            $mobile_sme_bal  += $data->amount;
                        } else if ($data->network == '9MOBILE' and $data->network_type == 'COOPERATE GIFTING') {
                            $plans = $data->plan_name;
                            $check_gb = substr($plans, -2);
                            if ($check_gb  == 'MB') {
                                $mb = rtrim($plans, "MB");
                                $gb = $mb / 1024;
                            } elseif ($check_gb == 'GB') {
                                $gb = rtrim($plans, "GB");
                            } elseif ($check_gb == 'TB') {
                                $tb = rtrim($plans, 'TB');
                                $gb = ceil($tb * 1024);
                            }
                            $mobile_cg += $gb;
                            $mobile_cg_bal  += $data->amount;
                        }
                    }


                    // airtime
                    $mtn_vtu = 0;
                    $mtn_vtu_d = 0;
                    $mtn_sns = 0;
                    $mtn_sns_d = 0;

                    $airtel_vtu = 0;
                    $airtel_vtu_d = 0;
                    $airtel_sns = 0;
                    $airtel_sns_d = 0;

                    $glo_vtu = 0;
                    $glo_vtu_d = 0;
                    $glo_sns = 0;
                    $glo_sns_d = 0;

                    $mobile_vtu = 0;
                    $mobile_vtu_d = 0;
                    $mobile_sns = 0;
                    $mobile_sns_d = 0;
                    foreach ($airtime_trans as $airtime) {
                        if ($airtime->network == 'MTN' and $airtime->network_type == 'VTU') {
                            $mtn_vtu += $airtime->amount;
                            $mtn_vtu_d += $airtime->discount;
                        }
                        if ($airtime->network == 'MTN' and $airtime->network_type == 'SNS') {
                            $mtn_sns += $airtime->amount;
                            $mtn_sns_d += $airtime->discount;
                        }

                        if ($airtime->network == 'AIRTEL' and $airtime->network_type == 'VTU') {
                            $airtel_vtu += $airtime->amount;
                            $airtel_vtu_d += $airtime->discount;
                        }
                        if ($airtime->network == 'AIRTEL' and $airtime->network_type == 'SNS') {
                            $airtel_sns += $airtime->amount;
                            $airtel_sns_d += $airtime->discount;
                        }

                        if ($airtime->network == 'GLO' and $airtime->network_type == 'VTU') {
                            $glo_vtu += $airtime->amount;
                            $glo_vtu_d += $airtime->discount;
                        }
                        if ($airtime->network == 'GLO' and $airtime->network_type == 'SNS') {
                            $glo_sns += $airtime->amount;
                            $glo_sns_d += $airtime->discount;
                        }

                        if ($airtime->network == '9MOBILE' and $airtime->network_type == 'VTU') {
                            $mobile_vtu += $airtime->amount;
                            $mobile_vtu_d += $airtime->discount;
                        }
                        if ($airtime->network == '9MOBILE' and $airtime->network_type == 'SNS') {
                            $mobile_sns += $airtime->amount;
                            $mobile_sns_d += $airtime->discount;
                        }
                    }
                    // cable
                    $dstv = 0;
                    $dstv_c = 0;
                    $gotv = 0;
                    $gotv_c = 0;
                    $startime = 0;
                    $startime_c = 0;
                    foreach ($cable_trans as $cable) {
                        if ($cable->cable_name == 'DSTV') {
                            $dstv += $cable->amount;
                            $dstv_c += $cable->charges;
                        }
                        if ($cable->cable_name == 'GOTV') {
                            $gotv += $cable->amount;
                            $gotv_c += $cable->charges;
                        }
                        if ($cable->cable_name == 'STARTIME') {
                            $startime += $cable->amount;
                            $startime_c += $cable->charges;
                        }
                    }

                    // bill
                    $bill = 0;
                    foreach ($bill_trans as $d) {
                        $bill += $d->amount;
                    }

                    // deposit
                    $deposit_amount = 0;
                    $deposit_charges = 0;
                    foreach ($deposit_trans as $deposit) {
                        $deposit_amount += $deposit->amount;
                        $deposit_charges += $deposit->charges;
                    }
                    $money_spent = 0;
                    foreach ($spend_trans as $spend) {
                        $money_spent += $spend->amount;
                    }
                    $g_in = $deposit_amount;
                    $g_out = $money_spent;
                    $total_m = $g_in + $g_out;
                    if ($total_m != 0) {
                        $g_in_trans = ($g_in / $total_m) * 100;
                        $g_out_trans = ($g_out / $total_m) * 100;
                    } else {
                        $g_in_trans = 0;
                        $g_out_trans = 0;
                    }

                    $calculate_mtn_cg = '0GB';
                    $calculate_mtn_g = '0GB';
                    $calculate_mtn_sme = '0GB';

                    $calculate_airtel_cg = '0GB';
                    $calculate_airtel_g = '0GB';
                    $calculate_airtel_sme = '0GB';

                    $calculate_glo_cg = '0GB';
                    $calculate_glo_g = '0GB';
                    $calculate_glo_sme = '0GB';

                    $calculate_mobile_cg = '0GB';
                    $calculate_mobile_g = '0GB';
                    $calculate_mobile_sme = '0GB';

                    if ($mtn_cg >= 1024) {
                        $calculate_mtn_cg = number_format($mtn_cg / 1024, 3) . 'TB';
                    } else {
                        $calculate_mtn_cg  =  number_format($mtn_cg, 3) . 'GB';
                    }
                    if ($mtn_g >= 1024) {
                        $calculate_mtn_g = number_format($mtn_g / 1024, 3) . 'TB';
                    } else {
                        $calculate_mtn_g  =  number_format($mtn_g, 3) . 'GB';
                    }
                    if ($mtn_sme >= 1024) {
                        $calculate_mtn_sme = number_format($mtn_sme / 1024, 3) . 'TB';
                    } else {
                        $calculate_mtn_sme =  number_format($mtn_sme, 3) . 'GB';
                    }
                    if ($glo_cg >= 1024) {
                        $calculate_glo_cg = number_format($glo_cg / 1024, 3) . 'TB';
                    } else {
                        $calculate_glo_cg  =  number_format($glo_cg, 3) . 'GB';
                    }
                    if ($glo_g >= 1024) {
                        $calculate_glo_g = number_format($glo_g / 1024, 3) . 'TB';
                    } else {
                        $calculate_glo_g  =  number_format($glo_g, 3) . 'GB';
                    }
                    if ($glo_sme >= 1024) {
                        $calculate_glo_sme = number_format($glo_sme / 1024, 3) . 'TB';
                    } else {
                        $calculate_glo_sme =  number_format($glo_sme, 3) . 'GB';
                    }


                    if ($airtel_cg >= 1024) {
                        $calculate_airtel_cg = number_format($airtel_cg / 1024, 3) . 'TB';
                    } else {
                        $calculate_airtel_cg  =  number_format($airtel_cg, 3) . 'GB';
                    }
                    if ($airtel_g >= 1024) {
                        $calculate_airtel_g = number_format($airtel_g / 1024, 3) . 'TB';
                    } else {
                        $calculate_airtel_g  =  number_format($airtel_g, 3) . 'GB';
                    }
                    if ($airtel_sme >= 1024) {
                        $calculate_airtel_sme = number_format($airtel_sme / 1024, 3) . 'TB';
                    } else {
                        $calculate_airtel_sme =  number_format($airtel_sme, 3) . 'GB';
                    }

                    if ($mobile_cg >= 1024) {
                        $calculate_mobile_cg = number_format($mobile_cg / 1024, 3) . 'TB';
                    } else {
                        $calculate_mobile_cg  =  number_format($mobile_cg, 3) . 'GB';
                    }
                    if ($mobile_g >= 1024) {
                        $calculate_mobile_g = number_format($mobile_g / 1024, 3) . 'TB';
                    } else {
                        $calculate_mobile_g  =  number_format($mobile_g, 3) . 'GB';
                    }
                    if ($mobile_sme >= 1024) {
                        $calculate_mobile_sme = number_format($mobile_sme / 1024, 3) . 'TB';
                    } else {
                        $calculate_mobile_sme =  number_format($mobile_sme, 3) . 'GB';
                    }

                    return response()->json([
                        'status' => 'success',
                        // data
                        'mtn_cg' =>  $calculate_mtn_cg,
                        'mtn_cg_bal' => number_format($mtn_cg_bal, 2),
                        'mtn_sme_bal' => number_format($mtn_sme_bal, 2),
                        'mtn_g_bal' => number_format($mtn_g_bal, 2),
                        'mtn_sme' =>  $calculate_mtn_sme,
                        'mtn_g' =>  $calculate_mtn_g,

                        'airtel_cg' =>  $calculate_airtel_cg,
                        'airtel_cg_bal' => number_format($airtel_cg_bal, 2),
                        'airtel_sme_bal' => number_format($airtel_sme_bal, 2),
                        'airtel_g_bal' => number_format($airtel_g_bal, 2),
                        'airtel_sme' =>  $calculate_airtel_sme,
                        'airtel_g' =>  $calculate_airtel_g,

                        'glo_cg' =>  $calculate_glo_cg,
                        'glo_cg_bal' => number_format($glo_cg_bal, 2),
                        'glo_sme_bal' => number_format($glo_sme_bal, 2),
                        'glo_g_bal' => number_format($glo_g_bal, 2),
                        'glo_sme' =>  $calculate_glo_sme,
                        'glo_g' =>  $calculate_glo_g,

                        'mobile_cg' =>  $calculate_mobile_cg,
                        'mobile_cg_bal' => number_format($mobile_cg_bal, 2),
                        'mobile_sme_bal' => number_format($mobile_sme_bal, 2),
                        'mobile_g_bal' => number_format($mobile_g_bal, 2),
                        'mobile_sme' =>  $calculate_mobile_sme,
                        'mobile_g' =>  $calculate_mobile_g,
                        // airtime
                        'mtn_vtu' => number_format($mtn_vtu, 2),
                        'mtn_vtu_d' => number_format($mtn_vtu_d, 2),
                        'mtn_sns' => number_format($mtn_sns, 2),
                        'mtn_sns_d' => number_format($mtn_sns_d, 2),

                        'airtel_vtu' => number_format($airtel_vtu, 2),
                        'airtel_vtu_d' => number_format($airtel_vtu_d, 2),
                        'airtel_sns' => number_format($airtel_sns, 2),
                        'airtel_sns_d' => number_format($airtel_sns_d, 2),

                        'glo_vtu' => number_format($glo_vtu, 2),
                        'glo_vtu_d' => number_format($glo_vtu_d, 2),
                        'glo_sns' => number_format($glo_sns, 2),
                        'glo_sns_d' => number_format($glo_sns_d, 2),

                        'mobile_vtu' => number_format($mobile_vtu, 2),
                        'mobile_vtu_d' => number_format($mobile_vtu_d, 2),
                        'mobile_sns' => number_format($mobile_sns, 2),
                        'mobile_sns_d' => number_format($mobile_sns_d, 2),

                        // cable
                        'dstv' => number_format($dstv, 2),
                        'dstv_c' => number_format($dstv_c, 2),
                        'gotv' => number_format($gotv, 2),
                        'gotv_c' => number_format($gotv_c, 2),
                        'startime' => number_format($startime, 2),
                        'startime_c' => number_format($startime_c, 2),
                        // bill
                        'bill' => number_format($bill, 2),
                        // deposit
                        'deposit_amount' => number_format($deposit_amount, 2),
                        'deposit_charges' => number_format($deposit_charges, 2),
                        'deposit_trans' => number_format($g_in_trans, 1),
                        'spend_trans' => number_format($g_out_trans, 1),
                        'spend_amount' => number_format($money_spent, 2)
                    ]);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Not Authorised'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Not Authorised'
                ])->setStatusCode(403);
            }
        } else {
            return redirect(env('ERROR_500'));
            return response()->json([
                'status' => 403,
                'message' => 'Unable to Authenticate System'
            ])->setStatusCode(403);
        }
    }


    public function AllGFront(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            return response()->json([
                'status' => 'success',
                'mtn' => DB::table('data_plan')->where(['network' => 'MTN', 'plan_status' => 1])->get(),
                'airtel'  => DB::table('data_plan')->where(['network' => 'AIRTEL', 'plan_status' => 1])->get(),
                'glo' => DB::table('data_plan')->where(['network' => 'GLO', 'plan_status' => 1])->get(),
                'mobile'  => DB::table('data_plan')->where(['network' => '9MOBILE', 'plan_status' => 1])->get(),
                'general' => DB::table('general')->first(),
                'setting' => DB::table('settings')->first()
            ]);
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Unable to Authenticate System'
            ])->setStatusCode(403);
        }
    }

    public function RecentShii(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id)){
                $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                return response()->json([
                    'status' => 'success',
                    'set' => DB::table('message')->where(['plan_status' => 1,'username' => $user->username])
                    ->orderBy('id', 'desc')
                    ->limit(3)
                    ->get()
    
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, You Are Not Authenticated.'
                ])->setStatusCode(403);
            }
            
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Unable to Authenticate System'
            ])->setStatusCode(403);
        }
    }
}
