<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\MailController;

class BossController extends Controller
{
    public function SiteInfo(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $all_users = User::all();
                $correct_g = $all_users->count();
                $all_money = $all_users->sum('bal');
                $vending_check = DB::table('data_sel')->first();
                $verified_users = DB::table('users')->where(['status' => 1])->count();
                $first_user = DB::table('users')->where(['type' => 'PRO'])->count();
                $admin_boy = DB::table('users')->where(['type' => 'ADMIN'])->count();
                $admin_true = DB::table('users')->where(['type' => 'ADMIN','role_as' => 1])->count();
                $all_data_profit = DB::table('data')->where(['plan_status' => 1])->get();
                $data_plan = DB::table('data_plan')->get();

                $total_profit = 0;

                foreach ($all_data_profit as $data) {
                    $matching_plan = $data_plan->where('pro', $data->amount)->first();
                    if ($matching_plan) {
                        $total_profit += $matching_plan->profit; // Summing up the profit
                    }
                }

                $godly_details = [
                    'users' => $correct_g,
                    'total' => number_format($all_money, 2),
                    'verified' => $verified_users,
                    'first' => $first_user,
                    'Admin' => $admin_boy,
                    'Supa' => $admin_true,
                    'total_profit' => number_format($total_profit, 2) // Added total profit calculation
                ];

                return response()->json([
                    'status' => 200,
                    'info' => $godly_details
                ])->setStatusCode(200);

    
            }

            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry, But You Cant Perform This function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function PaymentKeys(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                $godly_pay = DB::table('gdev_key')->first();
                if($godly_check->count() === 1){
                    $bankArray = $request->acc_bank;
                    $bankName = $bankArray[1];
                    $accNumber = $request->acc_number;
                    $accName = $request->acc_name;
                    $bvn = (string)$request->mon_bvn; // Convert to string
                    $length = strlen($accName);
                    $reqe = strlen($bvn);
                    if(!empty($request->$accNumber) || $accNumber != null){
                        $check = preg_match('/^\d{10}$/', $accNumber);
                        if($check === 0){
                           return response()->json([
                            'status' => 403,
                            'message' => 'Note That The Account Number Must Be 10 Digits'
                           ])->SetStatusCode(403);
                        }
                        elseif($reqe !== 11){
                        return response()->json([
                            'status' => 403,
                            'message' => 'Invalid Monnify BVN'
                           ])->SetStatusCode(403);
                      }
                      else{
                        $data = [
                            'mon_sk_key' => $request->mon_sk_key,
                            'mon_app_key' => $request->mon_app_key,
                            'mon_con_num' => $request->mon_con_num,
                            'mon_bvn' => $request->mon_bvn,
                            'paystack_pk' => $request->paystack_pk,
                            'paystack_sk' => $request->paystack_sk,
                            'acc_number' => $request->acc_number,
                            'acc_bank' => $bankName,
                            'acc_name' => $request->acc_name,
                            'min' => $request->min,
                            'max' => $request->max
                        ];
                        $tableid = [
                            'id' => $godly_pay->id
                        ];

                        $this->updateData($data, 'gdev_key', $tableid);
                        return response()->json([
                            'message' => 'Saved Successfully',
                            'status' => 200
                        ])->setStatusCode(200);
                      }
                    }
                    elseif($length >= 10 && $length <= 199){
                        return response()->json([
                            'status' => 403,
                            'message' => 'Invalid Name'
                           ])->SetStatusCode(403);
                    }
                    elseif($reqe !== 11){
                        return response()->json([
                            'status' => 403,
                            'message' => 'Invalid Monnify BVN'
                           ])->SetStatusCode(403);
                    }
                    else{
                        $data = [
                            'mon_sk_key' => $request->mon_sk_key,
                            'mon_app_key' => $request->mon_app_key,
                            'mon_con_num' => $request->mon_con_num,
                            'mon_bvn' => $request->mon_bvn,
                            'paystack_pk' => $request->paystack_pk,
                            'paystack_sk' => $request->paystack_sk,
                            'acc_number' => $request->acc_number,
                            'acc_bank' => $bankName,
                            'acc_name' => $request->acc_name,
                            'min' => $request->min,
                            'max' => $request->max
                        ];
                        $tableid = [
                            'id' => $godly_pay->id
                        ];

                        $this->updateData($data, 'gdev_key', $tableid);
                        return response()->json([
                            'message' => 'Saved Successfully',
                            'status' => 200
                        ])->setStatusCode(200);
                    }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }
    public function GodlyRetrieve(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                if($godly_check->count() === 1)
                {
                $godly_pay = DB::table('gdev_key')->first();
                   return response()->json([
                    'status' => 200,
                    'keys' => $godly_pay
                   ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This function'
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
                    'message' => 'Invalid Request'
                ])->setStatusCode(403);
            }
    }

    public function AllSettings(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id) ]);
                if($godly_check->count() == 1){
                    $setting = DB::table('settings')->first();
                    $godly_details = [
                        'setting' => $setting
                    ];
                    return response()->json([
                        'all' => $godly_details,
                        'status' => 200
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This function'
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
                    'message' => 'Invalid Request'
                ])->setStatusCode(403);
        }
    }

    public function CheckLock(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() == 1){
                $godly_update = DB::table('a_gco_data')->first();
                $data = [
                    'mtn' => $request->mtn,
                    'airtel' => $request->airtel,
                    'glo' => $request->glo,
                    'mobile9' => $request->mobile9
                ];
                $tableid = [
                    'id' => $godly_update->id
                ];
                $this->updateData($data, 'a_gco_data', $tableid);
                $mtn_cg = $request->mtn_cg;
                $mtn_sme = $request->mtn_sme;
                $mtn_g = $request->mtn_g;
                $airtel_cg = $request->airtel_cg;
                $airtel_sme = $request->airtel_sme;
                $airtel_g= $request->airtel_g;
                $glo_cg = $request->glo_cg;
                $glo_sme = $request->glo_sme;
                $glo_g = $request->glo_g;
                $mobile9_cg = $request->mobile9_cg;
                $mobile9_sme = $request->mobile9_sme;
                $mobile9_g = $request->mobile9_g;
                DB::table('network')->where(['id' => 1])->update([
                    'network_sme' => $mtn_sme,
                    'network_cg' => $mtn_cg,
                    'network_g' => $mtn_g
                ]);
                DB::table('network')->where(['id' => 2])->update([
                    'network_sme' => $glo_sme,
                    'network_cg' => $glo_cg,
                    'network_g' => $glo_g
                ]);
                DB::table('network')->where(['id' => 3])->update([
                    'network_sme' => $airtel_sme,
                    'network_cg' => $airtel_cg,
                    'network_g' => $airtel_g
                ]);
                DB::table('network')->where(['id' => 4])->update([
                    'network_sme' => $mobile9_sme,
                    'network_cg' => $mobile9_cg,
                    'network_g' => $mobile9_g
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data Services Saved Successfully'
                ])->setStatusCode(200);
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetLock(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() == 1){
                $godly_update = DB::table('a_gco_data')->where(['id' => 1])->first();
                $mtn = $godly_update->mtn;
                $airtel = $godly_update->airtel;
                $glo = $godly_update->glo;
                $mobile9 = $godly_update->mobile9;
                $ano_g = DB::table('network')->where(['id' => 1])->first();
                $mtn_sme = $ano_g->network_sme;
                $mtn_cg = $ano_g->network_cg;
                $mtn_g = $ano_g->network_g;
                $ano_2 = DB::table('network')->where(['id' => 2])->first();
                $glo_sme = $ano_2->network_sme;
                $glo_cg = $ano_2->network_cg;
                $glo_g = $ano_2->network_g;
                $ano_3 = DB::table('network')->where(['id' => 3])->first();
                $airtel_sme = $ano_3->network_sme;
                $airtel_cg = $ano_3->network_cg;
                $airtel_g = $ano_3->network_g;
                $ano_4= DB::table('network')->where(['id' => 4])->first();
                $mobile9_sme = $ano_4->network_sme;
                $mobile9_cg = $ano_4->network_cg;
                $mobile9_g = $ano_4->network_g;

                $godly_details = [
                    'mtn' => $mtn,
                    'airtel' => $airtel,
                    'glo' => $glo,
                    'mobile9' => $mobile9,
                    'mtn_sme' => $mtn_sme,
                    'mtn_cg' => $mtn_cg,
                    'mtn_g' => $mtn_g,
                    'glo_sme' => $glo_sme,
                    'glo_cg' => $glo_cg,
                    'glo_g' => $glo_g,
                    'airtel_sme' => $airtel_sme,
                    'airtel_cg' => $airtel_cg,
                    'airtel_g' =>  $airtel_g,
                    'mobile9_sme' => $mobile9_sme,
                    'mobile9_cg' => $mobile9_cg,
                    'mobile9_g' => $mobile9_g
                ];
                return response()->json([
                    'status' => 200,
                    'content' => $godly_details
                ])->setStatusCode(200);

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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function CreateDataPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            $boss = DB::table('users')->where(['status' => 1,'role_as' => 1])->where(function($query){
                $query->where('type','ADMIN');
            })->get();
            $auth_user =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->first();
            if($godly_check->count() === 1){
                $godly_validator = Validator::make($request->all(), [
                    'network' => 'required',
                    'plan_type' => 'required',
                    'plan_name' => 'required',
                    'plan_size' => 'required',
                    'plan_day' => 'required',
                    'pro' => 'required',
                    'awuf' => 'required',
                    'special' => 'required',
                    'agent' => 'required',
                    'api' => 'required',
                    'profit' => 'required'
                ]);
                if($godly_validator->fails()){
                    return response()->json([
                        'status' => 'success',
                        'message' => $godly_validator->errors()->first()
                    ])->setStatusCode(403);
                }
                else{
                    if($request->plan_status === 'on'){
                        $plan_g = 0;
                    }
                    else{
                        $plan_g = 1;
                    }
                     $data = [
                        'network' => $request->network,
                        'plan_type' => $request->plan_type,
                        'plan_name' => $request->plan_name,
                        'plan_size' => $request->plan_size,
                        'plan_day' => $request->plan_day,
                        'pro' => $request->pro,
                        'awuf' => $request->awuf,
                        'special' => $request->special,
                        'agent' => $request->agent,
                        'api' => $request->api,
                        'gcoder1' => $request->gcoder1,
                        'gcoder2' => $request->gcoder2,
                        'gcoder3' => $request->gcoder3,
                        'gcoder4' => $request->gcoder4,
                        'gcoder5' => $request->gcoder5,
                        'adex1' => $request->adex1,
                        'adex2' => $request->adex2,
                        'adex3' => $request->adex3,
                        'adex4' => $request->adex4,
                        'adex5' => $request->adex5,
                        'msorg1' => $request->msorg1,
                        'msorg2' => $request->msorg2,
                        'msorg3' => $request->msorg3,
                        'msorg4' => $request->msorg4,
                        'msorg5' => $request->msorg5,
                        'virus1' => $request->virus1,
                        'virus2' => $request->virus2,
                        'virus3' => $request->virus3,
                        'virus4' => $request->virus4,
                        'virus5' => $request->virus5,
                        'simserver' => $request->simserver,
                        'simhosting' => $request->simhosting,
                        'smeplug' => $request->smeplug,
                        'msplug' => $request->msplug,
                        'ogdamns' => $request->ogdamns,
                        'free1' => $request->free1,
                        'free2' => $request->free2,
                        'free3' => $request->free3,
                        'free4' => $request->free4,
                        'free5' => $request->free5,
                        'profit' => $request->profit,
                        'megasub' => $request->megasub,
                        'megasubcloud' => $request->megasubcloud,
                        'easyaccess' => $request->easyaccess,
                         'added_by' => $auth_user->username,
                         'plan_status' => $plan_g
                       ];

                    $plan_id = DB::table('data_plan')->insertGetId($data);
                    DB::table('data_plan')->where('id', $plan_id)->update(['plan_id' => $plan_id]);
                    $general = DB::table('general')->first();
                    try{
                    foreach($boss as $boss){
                        $email_data = [
                            'username' => $boss->username,
                            'email' => $boss->email,
                            'user' => $auth_user->username,
                            'app_name' => $general->app_name,
                            'network' => $request->network,
                            'plan_size' => $request->plan_size,
                            'plan_day' => $request->plan_day,
                            'title' => 'Data Plan Creation'
                        ];
                        MailController::send_mail($email_data, 'emails.dataplan');

                    }
                }
                catch(Exception $e){
                    file_put_contents('dataplan.txt', $e->getMessage());
                }
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Plan Created Successfully'
                    ])->setStatusCode(200);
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function CreateBillPlan(Request $request) {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                ->where(function ($query) {
                    $query->where('type', 'ADMIN');
                });
            $auth_user = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                ->where(function ($query) {
                    $query->where('type', 'ADMIN');
                })->first();

            if ($godly_check->count() === 1) {
                $plan_g = ($request->plan_status === 'on') ? 0 : 1;

                $data = [
                    'disco_name' => $request->disco_name,
                    'gcoder1' => $request->gcoder1,
                    'gcoder2' => $request->gcoder2,
                    'gcoder3' => $request->gcoder3,
                    'gcoder4' => $request->gcoder4,
                    'gcoder5' => $request->gcoder5,
                    'adex1' => $request->adex1,
                    'adex2' => $request->adex2,
                    'vtpass' => $request->vtpass,
                    'added_by' => $auth_user->username,
                    'plan_status' => $plan_g,
                ];

                try {
                    $plan_id = DB::table('bill_plan')->insertGetId($data);
                    DB::table('bill_plan')->where('id', $plan_id)->update(['plan_id' => $plan_id]);
                    $general = DB::table('general')->first();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Bill Plan Created Successfully'
                    ])->setStatusCode(200);
                } catch (\Exception $e) {
                    file_put_contents('billplan.txt', $e->getMessage());
                    return response()->json([
                        'status' => 'error',
                        'message' => 'An error occurred'
                    ])->setStatusCode(500);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Reload Your Browser'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function CreateCablePlan(Request $request) {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                ->where(function ($query) {
                    $query->where('type', 'ADMIN');
                });
            $auth_user = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                ->where(function ($query) {
                    $query->where('type', 'ADMIN');
                })->first();

            if ($godly_check->count() === 1) {
                if(DB::table('cable_plan')->where(['plan_name' => $request->plan_name])->count() == 0){


                $plan_g = ($request->plan_status === 'on') ? 0 : 1;

                $data = [
                    'cable_name' => $request->cable_name,
                    'plan_price' => $request->plan_price,
                    'plan_name' => $request->plan_name,
                    'gcoder1' => $request->gcoder1,
                    'gcoder2' => $request->gcoder2,
                    'gcoder3' => $request->gcoder3,
                    'gcoder4' => $request->gcoder4,
                    'gcoder5' => $request->gcoder5,
                    'adex1' => $request->adex1,
                    'vtpass' => $request->vtpass,
                    'added_by' => $auth_user->username,
                    'plan_status' => $plan_g,
                ];


                    $plan_id = DB::table('cable_plan')->insertGetId($data);
                    DB::table('cable_plan')->where('id', $plan_id)->update(['plan_id' => $plan_id]);
                    $general = DB::table('general')->first();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Cable Plan Created Successfully'
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                     'message' => 'Cable Plan ' . $request->plan_name . ' Already Exists'
                    ])->setStatusCode(403);
                }

            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Reload Your Browser'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }



    public function GettingData(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $godly_plan = DB::table('data_plan')->get();
                $deac_plan = DB::table('data_plan')->where(['plan_status' => 0])->get();
                $active_plan = DB::table('data_plan')->where(['plan_status' => 1])->get();
                $godly_details = [
                    'get' => $godly_plan,
                    'active' => $active_plan,
                    'de_active' => $deac_plan
                ];
                return response()->json([
                    'seeget' => $godly_details,
                    'status' => 200
                ])->setStatusCode(200);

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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GettingBill(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $godly_plan = DB::table('bill_plan')->get();
                $deac_plan = DB::table('bill_plan')->where(['plan_status' => 0])->get();
                $active_plan = DB::table('bill_plan')->where(['plan_status' => 1])->get();
                $godly_details = [
                    'get' => $godly_plan,
                    'active' => $active_plan,
                    'de_active' => $deac_plan
                ];
                return response()->json([
                    'seeget' => $godly_details,
                    'status' => 200
                ])->setStatusCode(200);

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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GettingCable(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $godly_plan = DB::table('cable_plan')->get();
                $deac_plan = DB::table('cable_plan')->where(['plan_status' => 0])->get();
                $active_plan = DB::table('cable_plan')->where(['plan_status' => 1])->get();
                $godly_details = [
                    'get' => $godly_plan,
                    'active' => $active_plan,
                    'de_active' => $deac_plan
                ];
                return response()->json([
                    'seeget' => $godly_details,
                    'status' => 200
                ])->setStatusCode(200);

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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function GetDataPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $get_req = $request->input('data.check_gold');
                file_put_contents('godly.txt' , $get_req);
                $see_data_check = DB::table('data_plan')->where(['id' => $get_req])->get();
                return response()->json([
                    'status' => 'success',
                    'plan' => $see_data_check
                ])->setStatusCode(200);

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
                'message' => 'Hmm, Something Went Wrong'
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
            if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $get_req = $request->input('data.check_gold');
                $see_data_check = DB::table('cable_plan')->where(['id' => $get_req])->get();
                return response()->json([
                    'status' => 'success',
                    'plan' => $see_data_check
                ])->setStatusCode(200);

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
                'message' => 'Hmm, Something Went Wrong'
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

    public function GetCablePlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                    $get_req = $request->input('data.check_gold');
                    $see_data_check = DB::table('cable_plan')->where(['id' => $get_req])->get();
                    return response()->json([
                        'status' => 'success',
                        'plan' => $see_data_check
                    ])->setStatusCode(200);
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
                'message' => 'Hmm, Something Went Wrong'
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

    public function EditDataPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                $auth_user =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                })->first();
                if($godly_check->count() === 1){
                    //find data plan
                    $get_req = $request->input('data.check_gold');
                    if($request->plan_status === 'on'){
                        $plan_g = 0;
                    }
                    else{
                        $plan_g = 1;
                    }
                    $the_plan = DB::table('data_plan')->where(['id' => $get_req])->first();
                    if($the_plan){
                    $data = [
                        'network' => $request->network,
                        'plan_type' => $request->plan_type,
                        'plan_name' => $request->plan_name,
                        'plan_size' => $request->plan_size,
                        'plan_day' => $request->plan_day,
                        'pro' => $request->pro,
                        'awuf' => $request->awuf,
                        'special' => $request->special,
                        'agent' => $request->agent,
                        'api' => $request->api,
                        'gcoder1' => $request->gcoder1,
                        'gcoder2' => $request->gcoder2,
                        'gcoder3' => $request->gcoder3,
                        'gcoder4' => $request->gcoder4,
                        'gcoder5' => $request->gcoder5,
                        'adex1' => $request->adex1,
                        'adex2' => $request->adex2,
                        'adex3' => $request->adex3,
                        'adex4' => $request->adex4,
                        'adex5' => $request->adex5,
                        'msorg1' => $request->msorg1,
                        'msorg2' => $request->msorg2,
                        'msorg3' => $request->msorg3,
                        'msorg4' => $request->msorg4,
                        'msorg5' => $request->msorg5,
                        'virus1' => $request->virus1,
                        'virus2' => $request->virus2,
                        'virus3' => $request->virus3,
                        'virus4' => $request->virus4,
                        'virus5' => $request->virus5,
                        'simserver' => $request->simserver,
                        'simhosting' => $request->simhosting,
                        'smeplug' => $request->smeplug,
                        'msplug' => $request->msplug,
                        'ogdamns' => $request->ogdamns,
                        'free1' => $request->free1,
                        'free2' => $request->free2,
                        'free3' => $request->free3,
                        'free4' => $request->free4,
                        'free5' => $request->free5,
                        'megasub' => $request->megasub,
                        'megasubcloud' => $request->megasubcloud,
                        'easyaccess' => $request->easyaccess,
                         'added_by' => $auth_user->username,
                         'plan_status' => $plan_g,
                         'plan_id' => $the_plan->id,
                         'profit' => $request->profit
                       ];
                       DB::table('data_plan')->where(['id' => $the_plan->id])->update($data);
                       return response()->json([
                        'status' => 'success',
                        'message' => 'Data Plan Updated Successfully'
                       ])->setStatusCode(200);
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Data Plan Not Found, It May Have Been Deleted Already'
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
                    'message' => 'Hey,Sign In To Continue'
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

    public function EditBillPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                $auth_user =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                })->first();
                if($godly_check->count() === 1){
                    //find data plan
                    $get_req = $request->input('data.check_gold');
                    if($request->plan_status === 'on'){
                        $plan_g = 0;
                    }
                    else{
                        $plan_g = 1;
                    }
                    $the_plan = DB::table('bill_plan')->where(['id' => $get_req])->first();
                    if($the_plan){
                    $data = [
                        'disco_name' => $request->disco_name,
                        'gcoder1' => $request->gcoder1,
                        'gcoder2' => $request->gcoder2,
                        'gcoder3' => $request->gcoder3,
                        'gcoder4' => $request->gcoder4,
                        'gcoder5' => $request->gcoder5,
                        'adex1' => $request->adex1,
                        'adex2' => $request->adex2,
                        'vtpass' => $request->vtpass,
                         'added_by' => $auth_user->username,
                         'plan_status' => $plan_g,
                         'plan_id' => $the_plan->plan_id
                       ];
                       DB::table('bill_plan')->where(['id' => $the_plan->id])->update($data);
                       return response()->json([
                        'status' => 'success',
                        'message' => 'Bill Plan Updated Successfully'
                       ])->setStatusCode(200);
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Bill Plan Not Found, It May Have Been Deleted Already'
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
                    'message' => 'Hey,Sign In To Continue'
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


    public function EditCablePlan(Request $request)
{
    $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $allowed_origins)) {
        if (!empty($request->id)) {
            $godly_check = DB::table('users')
                ->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                ->where('type', 'ADMIN');

            $auth_user = $godly_check->first();

            if ($auth_user) {
                $get_req = $request->godly;
                $the_plan = DB::table('cable_plan')->where(['id' => $get_req])->first();
                file_put_contents('reqwest.txt',$request->plan_status);
                if($request->plan_status === 'on'){
                    $plan_g = 0;
                }
                else{
                    $plan_g = 1;
                }
                $data = [
                    'cable_name' => $request->cable_name,
                    'plan_price' => $request->plan_price,
                    'plan_name' => $request->plan_name,
                    'gcoder1' => $request->gcoder1,
                    'gcoder2' => $request->gcoder2,
                    'gcoder3' => $request->gcoder3,
                    'gcoder4' => $request->gcoder4,
                    'gcoder5' => $request->gcoder5,
                    'adex1' => $request->adex1,
                    'vtpass' => $request->vtpass,
                    'added_by' => $auth_user->username,
                    'plan_status' => $plan_g,
                ];

                if ($the_plan) {
                    DB::table('cable_plan')->where('id', $the_plan->id)->update($data);

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Cable Plan Updated'
                    ])->setStatusCode(200);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Cable Plan Cannot Be Found'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Hmm, Something Went Wrong'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Hey, Sign In To Continue'
            ])->setStatusCode(403);
        }
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}



    public function DeleteDataPlan(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where('type', 'ADMIN')->count();
                if ($godly_check === 1) {
                    $boss_g = $request->godly;
                    file_put_contents('godly.txt', $boss_g);
                    $checkg = DB::table('data_plan')->where('id', $boss_g)->first();

                    if ($checkg) {
                        DB::table('data_plan')->where('id', $boss_g)->delete();

                        return response()->json([
                            'status' => 'success',
                            'message' => 'Data Plan Deleted Successfully'
                        ])->setStatusCode(200);
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Data Plan Not Found, It May Have Been Deleted Already'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, Something Went Wrong'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, Sign In To Continue'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function DeleteBillPlan(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where('type', 'ADMIN')->count();
                if ($godly_check === 1) {
                    $boss_g = $request->godly;
                    file_put_contents('godly890.txt', $boss_g);
                    $checkg = DB::table('bill_plan')->where('id', $boss_g)->first();

                    if ($checkg) {
                        DB::table('bill_plan')->where('id', $boss_g)->delete();

                        return response()->json([
                            'status' => 'success',
                            'message' => 'Bill Plan Deleted Successfully'
                        ])->setStatusCode(200);
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Bill Plan Not Found, It May Have Been Deleted Already'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, Something Went Wrong'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, Sign In To Continue'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function DeleteCablePlan(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where('type', 'ADMIN')->count();
                if ($godly_check === 1) {
                    $boss_g = $request->godly;
                    file_put_contents('godly890.txt', $boss_g);
                    $checkg = DB::table('cable_plan')->where('id', $boss_g)->first();

                    if ($checkg) {
                        DB::table('cable_plan')->where('id', $boss_g)->delete();

                        return response()->json([
                            'status' => 'success',
                            'message' => 'Cable Plan Deleted Successfully'
                        ])->setStatusCode(200);
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Cable Plan Not Found, It May Have Been Deleted Already'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, Something Went Wrong'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, Sign In To Continue'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function GetUrl(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('web_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function GetDE(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('adex_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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
    public function GetGcoder(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('gcoders_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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


    public function GetMs(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('msorg_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function GetOther(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('other_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function GetVirus(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('virus_api')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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


    public function GetDataSel(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('data_sel')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function GetAirtimeSel(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('airtime_sel')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function GetBillSel(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                    if($godly_check === 1){
                       $set_g = DB::table('bill_sel')->get();
                       if($set_g){
                            return response()->json([
                                'status' => 'success',
                                'set' => $set_g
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

    public function OtherServices(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    return response()->json([
                        'status' => 'success',
                        'content' => DB::table('settings')->first()
                    ]);
                  }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But YOu Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }

    }
    public function SetOtherServices(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $godly_set = DB::table('settings')->first();
                    DB::table('settings')->update([
                        'allow_pin' => $request->allow_pin,
                        'monnify' => $request->monnify,
                        'wema' => $request->wema,
                        'sterling' => $request->sterling,
                        'bill' => $request->bill
                    ]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Updated Successfully'
                    ]);
                  }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But YOu Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }
    public function BillChargeGet(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){

                    return response()->json([
                        'status' => 'success',
                        'set' => DB::table('bill_charge')->get()
                    ]);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function BillChargeUpdate(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    if($request->direct === 'on'){
                        $plan_g = 0;
                    }
                    else{
                        $plan_g = 1;
                    }
                    $the_plan = DB::table('bill_charge')->first();
                    if($the_plan){
                    $data = [
                         'bill_max' => $request->bill_max,
                         'bill_min' => $request->bill_min,
                         'bill'  => $request->bill,
                         'direct' => $plan_g


                       ];
                       DB::table('bill_charge')->where(['id' => $the_plan->id])->update($data);
                       return response()->json([
                        'status' => 'success',
                        'message' => 'Bill Plan Updated Successfully'
                       ])->setStatusCode(200);
                    }

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Bill Charges Updated Successfully'
                    ]);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


    public function SetWallet(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $data = [
                        'btc' => $request->btc,
                        'ton' => $request->ton,
                        'usdt' => $request->usdt,
                        'sol' => $request->sol,
                        'eth' => $request->eth
                    ];
                    $fiest = DB::table('wallet')->first();
                    DB::table('wallet')->where(['id' => $fiest->id])->update($data);
                    return response()->json([ 'status' => 'success' , 'message' => 'Wallet Details Updated Successfully' ]);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }



    public function SetDollar(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $data = [
                        'bitcoin_limit' => $request->bitcoin_limit,
                        'bitcoin_price1' => $request->bitcoin_price1,
                        'bitcoin_price2' => $request->bitcoin_price2,
                        'bitcoin_price3' => $request->bitcoin_price3,
                        'bitcoin_block' => $request->bitcoin_block,
                        'usdt_limit' => $request->usdt_limit,
                        'usdt_price1' => $request->usdt_price1,
                        'usdt_price2' => $request->usdt_price2,
                        'usdt_price3' => $request->usdt_price3,
                        'usdt_block' => $request->usdt_block,
                        'ton_limit'  => $request->ton_limit,
                        'ton_price1' => $request->ton_price1,
                        'ton_price2' => $request->ton_price2,
                        'ton_price3' => $request->ton_price3,
                        'ton_block' => $request->ton_block,
                        'eth_limit' => $request->eth_limit,
                        'eth_price1' => $request->eth_price1,
                        'eth_price2' => $request->eth_price2,
                        'eth_price3' => $request->eth_price3,
                        'eth_block' => $request->eth_block,
                        'sol_limit' => $request->sol_limit,
                        'sol_price1' => $request->sol_price1,
                        'sol_price2' => $request->sol_price2,
                        'sol_price3' => $request->sol_price3,
                        'sol_block' => $request->sol_block,
                    ];
                    $fiest = DB::table('rate')->first();
                    DB::table('rate')->where(['id' => $fiest->id])->update($data);
                    return response()->json([ 'status' => 'success' , 'message' => 'Rate Details Updated Successfully' ]);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Sorry, But You Cant Perform This Function'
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }


}
