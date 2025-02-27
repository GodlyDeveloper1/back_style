<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\MailController;

class Special extends Controller
{
    public function Special(Request $request){

         $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_validator = Validator::make($request->all(), [
                'network' => 'required',
                'phone' => 'required|numeric|digits:11',
                'data_plan' => 'required'
            ], [
                'network.required' => 'Network Id Required',
                'phone.required' => 'Phone Number Required',
                'phone.digits' => 'Phone Number Digits Must Be 11',
                'data_plan.required' => 'Data Plan  Required'
            ]);
            $system = env('APP_NAME');
            $id  = $request->input('id');
            $trans_id = $this->purchase_ref('SPECIALDATA_');
            if ($this->core()->allow_pin == 1) {
                $check = DB::table('users')->where(['id' => $this->verifytoken($id), 'pin' => $request->pin]);
                if ($check->count() == 1) {
                    $det = $check->first();
                    $accessToken =  $det->api_key;
                } else {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'Invalid Transaction Pin'
                    ])->setStatusCode(403);
                }
            } else {
                $check = DB::table('users')->where(['id' => $this->verifytoken($id)]);
                if ($check->count() == 1) {
                    $det = $check->first();
                    $accessToken =  $det->api_key;
                } else {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'An Error Occured'
                    ])->setStatusCode(403);
                }
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid system request'
            ])->setStatusCode(403);;
        }
        if($accessToken){
            if($godly_validator->fails()){
                return response()->json([
                    'status' => 'false',
                    'message' => $godly_validator->errors()->first()
                ])->setStatusCode(403);
            }
            else{
                $user = DB::table('users')->where(['api_key' => $accessToken,'status' => 1])->first();
                if(DB::table('block')->where(['number' => $request->phone])->count() == 0){
                if (DB::table('special')->where('trans_id', $trans_id)->count() == 0 && DB::table('message')->where('transid', $trans_id)->count() == 0) {
                    $network = $request->network;
                    $phone = $request->phone;
                    $plan = $request->data_plan;
                    if (DB::table('network')->where('network', $network)->count() == 1) {
                        if(DB::table('special_plan')->where(['id' => $plan])->count() == 1){
                            $good_plan = DB::table('special_plan')->where(['id' => $plan])->first();
                            if ($request->bypass === 'on') {
                                $bypass = true;
                            } else {
                                $bypass = false;
                            }
                            if ($bypass == false) {
                                $validate = substr($phone, 0, 4);
                                if ($good_plan->network == "MTN") {
                                    if (strpos(" 0702 0703 0713 0704 0706 0716 0802 0803 0806 0810 0813 0814 0816 0903 0913 0906 0916 0804 ", $validate) == FALSE || strlen($phone) != 11) {
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'This is not a MTN Number => ' . $phone
                                        ])->setStatusCode(403);
                                    } else {
                                        $godly_pass = true;
                                    }
                                } else if ($good_plan->network == "GLO") {
                                    if (strpos(" 0805 0705 0905 0807 0907 0707 0817 0917 0717 0715 0815 0915 0811 0711 0911 ", $validate) == FALSE || strlen($phone) != 11) {
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'This is not a GLO Number =>' . $phone
                                        ])->setStatusCode(403);
                                    } else {
                                        $godly_pass = true;
                                    }
                                } else if ($good_plan->network == "AIRTEL") {
                                    if (strpos(" 0904 0802 0902 0702 0808 0908 0708 0918 0818 0718 0812 0912 0712 0801 0701 0901 0907 0917 ", $validate) == FALSE || strlen($phone) != 11) {
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'This is not a AIRTEL Number => ' . $phone
                                        ])->setStatusCode(403);
                                    } else {
                                        $godly_pass = true;
                                    }
                                } else if ($good_plan->network == "9MOBILE") {
                                    if (strpos(" 0809 0909 0709 0819 0919 0719 0817 0917 0717 0718 0918 0818 0808 0708 0908 ", $validate) == FALSE || strlen($phone) != 11) {
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'This is not a 9MOBILE Number => ' . $phone
                                        ])->setStatusCode(403);
                                    } else {
                                        $godly_pass = true;
                                    }
                                } else {
                                    return response()->json([
                                        'status' => 'fail',
                                        'message' => 'Unable to get Network Name'
                                    ])->setStatusCode(403);
                                }
                            } else {
                                $godly_pass = true;
                            }
                            DB::beginTransaction();
                            $user = DB::table('users')->where(['id' => $user->id])->lockForUpdate()->first();
                            if($godly_pass = true){

                                $bal = $user->bal;
                                $bossboy = DB::table('users')->where(['role_as' => 1 , 'status' => 1])->where(function ($query) {
                                    $query->where('type','ADMIN');
                                })->get();
                                      //trying to debit user
                                      $user_balance = $user->bal;
                                      $debit = $user_balance - $good_plan->amount;
                                      if (!empty($good_plan->amount)){
                                         if (is_numeric($user_balance)) {
                                            $debit = $user_balance - $good_plan->amount;
                                          if($user_balance >= $good_plan->amount){
                                            $trans_history = [
                                                'username' => $user->username,
                                                'amount' => $good_plan->amount,
                                                'message' => 'Transaction on process ' . $good_plan->network . ' ' . $good_plan->plan_type . ' ' . $good_plan->plan_name . $good_plan->plan_size . ' to ' . $phone,
                                                'oldbal' => $user_balance,
                                                'newbal' => $debit,
                                                'date' => $this->system_date(),
                                                'plan_status' => 0,
                                                'transid' => $trans_id,
                                                'role' => 'special_data'
                                            ];
                                            $data_trans = [
                                                'username' => $user->username,
                                                'network' => $good_plan->network,
                                                'plan_name' => $good_plan->plan_name . $good_plan->plan_size,
                                                'amount' => $good_plan->amount,
                                                'plan_status' => 0,
                                                'trans_id' => $trans_id,
                                                'plan_phone' => $phone,
                                                'plan_date' => $this->system_date(),
                                                'oldbal' => $user_balance,
                                                'newbal' => $debit,
                                                'system' => $system,
                                                'plan_day' => $good_plan->plan_day
                                            ];
                                            if ($this->inserting_data('message', $trans_history) and $this->inserting_data('special', $data_trans)) {
                                                $godly_debit = DB::table('users')->where('id', $user->id)->update(['bal' => $debit]);
                                                if($godly_debit){
                                                    DB::commit();
                                                    try{
                                                    foreach($bossboy as $bossboy){
                                                        $email_data = [
                                                            'checkuser' => $user->name,
                                                            'user1' => $bossboy->username,
                                                            'network' => $good_plan->network,
                                                            'planname' => $good_plan->plan_name,
                                                            'plan_size' => $good_plan->plan_size,
                                                            'amount' => $good_plan->amount,
                                                            'email' => $bossboy->email,
                                                            'username' => strtoupper($user->username),
                                                            'title' => 'Special Plan Pending Purchase',
                                                            'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                                            'app_name' => env('APP_NAME'),
                                                            'sender_email' => env('MAIL_FROM_ADDRESS')
                                                        ];
                                                        MailController::send_mail($email_data, 'emails.special');
                                                    }

                                                  }
                                                  catch(\Exception $e)
                                                  {
                                                      @file_put_contents('godly.txt',$e);
                                                  }
                                                  return response()->json([
                                                    'message' => 'You Have Successfully Booked '. $good_plan->plan_name . $good_plan->plan_size .' at ' .$good_plan->amount.' For '.$phone,
                                                    'status' => 'success'
                                                ])->setStatusCode(200);


                                                }
                                                else{
                                                    return response()->json([
                                                        'status' => 'false',
                                                        'message' => 'Sorry,We Were Unable To Debit You.'
                                                    ])->setStatusCode(403);
                                                }

                                            }
                                            else{
                                                return response()->json([
                                                    'status' => 'false',
                                                    'message' => 'Unable To Save Transaction.'
                                                ])->setStatusCode(403);
                                            }

                                          }
                                          else{
                                            return response()->json([
                                                'status' => 'false',
                                                'message' => 'Insufficient Balance.'
                                            ])->setStatusCode(403);
                                          }
                                        }
                                        else{
                                            return response()->json([
                                                'status' => 'false',
                                                'message' => 'Invalid Account Balance.'
                                            ])->setStatusCode(403);
                                        }
                                    }
                                    else{
                                        return response()->json([
                                            'status' => 'false',
                                            'message' => 'Unable To Get Amount Of The Data Plan.'
                                        ])->setStatusCode(403);
                                    }
                            }
                            else{
                                return response()->json([
                                    'status' => 'false',
                                    'message' => 'Check The Number And Try Again.'
                                ])->setStatusCode(403);
                            }
                        }
                        else{
                            return response()->json([
                                'status' => 'false',
                                'message' => 'The Special DataPlan Doesnt  Exist.'
                            ])->setStatusCode(403);
                        }

                    }
                    else{
                        return response()->json([
                            'status' => 'false',
                            'message' => 'The Network ID is Invalid'
                        ])->setStatusCode(403);
                    }
                }
                else{
                    return response()->json([
                        'status' => 'false',
                        'message' => 'The Transaction Id Exists Before'
                    ])->setStatusCode(403);
                }
            }else{
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Sorry, but the number ' . $request->phone . ' has been blocked from purchasing ' . env('APP_NAME') . ' services.'
                ])->setStatusCode(403);
            }
            }
        }
        else{
            return response()->json([
                'status' => 'fail',
                'message' => 'The AccessToken Is Required'
            ])->setStatusCode(403);
        }

    }



}
