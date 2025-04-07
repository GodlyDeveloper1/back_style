<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;


class PurchaseAirtime extends Controller
{
    public function BuyAirtime(Request $request)
    {
     $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_validator = Validator::make($request->all(), [
            'network' => 'required',
            'phone' => 'required|numeric|digits:11',
            'plan_type' => 'required',
            'amount' => 'required|numeric|integer|not_in:0|gt:0'
        ], [
            'network.required' => 'Network Id Required',
            'phone.required' => 'Phone Number Required',
            'phone.digits' => 'Phone Number Digits Must Be 11',
        ]);
        $system = env('APP_NAME');
        $transid = $this->purchase_ref('AIRTIME_');
        $id  = $request->input('id');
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
    elseif($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')){
        $godly_validator = Validator::make($request->all(), [
            'network' => 'required',
            'phone' => 'required|numeric|digits:11',
            'plan_type' => 'required',
            'amount' => 'required|numeric|integer|not_in:0|gt:0'
        ], [
            'network.required' => 'Network Id Required',
            'phone.required' => 'Phone Number Required',
            'phone.digits' => 'Phone Number Digits Must Be 11',
        ]);
        $id = $request->token;
        $pin = $request->pin;
        $system = "APP";
        $transid = $this->purchase_ref('AIRTIME_');     
        if ($this->core()->allow_pin == 1) {
            $check = DB::table('users')->where(['id' => $this->verifyapptoken($id), 'pin' => $request->pin]);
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
            $check = DB::table('users')->where(['id' => $this->verifyapptoken($id)]);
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
        $godly_validator = Validator::make($request->all(), [
            'network' => 'required',
            'phone' => 'required|numeric|digits:11',
            'bypass' => 'required',
            'plan_type' => 'required',
            'request-id' => 'required|unique:airtime,transid'
        ]);
        $system = "API";
        $id = "request-id";
        $transid = $request->$id;
        $godly_token = $request->header('Authorization');
        $accessToken = trim(str_replace("Token", "", $godly_token));
    }

    if(!empty($accessToken)){
        $first_check = DB::table('users')->where(['api_key' => $accessToken, 'status' => 1]);
        if($first_check->count() === 1){
            $user = $first_check->first();
            if ($user->type == 'PRO') {
                $user_type = 'pro';
            } else if ($user->type == 'AGENT') {
                $user_type = 'agent';
            } else if ($user->type == 'AWUF') {
                $user_type = 'awuf';
            } else if ($user->type == 'API') {
                $user_type = 'api';
            } else {
                $user_type = 'special';
            }
            if(DB::table('block')->where(['number' => $request->phone])->count() == 0){
                if ($godly_validator->fails()) {
                    return response()->json([
                        'message' => $godly_validator->errors()->first(),
                        'status' => 'fail'
                    ])->setStatusCode(403);
                } else {
                    if (DB::table('airtime')->where('transid', $transid)->count() == 0 and DB::table('message')->where('transid', $transid)->count() == 0) {
                        if ($request->bypass === 'on') {
                            $bypass = true;
                        } else {
                            $bypass = false;
                        }
                        //all
                        $network = $request->network;
                        $plan_type = strtolower($request->plan_type);
                        $phone = $request->phone;
                        $amount = $request->amount;
                        if(DB::table('network')->where(['network' => $network])->count() === 1){
                            $network_d = DB::table('network')->where(['network' => $network])->first();
                            if ($plan_type == 'vtu' || $plan_type == 'sns') {
                                if($plan_type == 'vtu'){
                                    $gcoder_lock = 'network_vtu';
                                }
                                else{
                                    $gcoder_lock = 'network_sns';
                                }
                                //check the number
                                if ($bypass == false || $request->bypass == 'false') {
                                    $validate = substr($phone, 0, 4);
                                    if ($network_d->network == "MTN") {
                                        if (strpos(" 0702 0703 0713 0704 0706 0716 0707 0802 0803 0806 0810 0813 0814 0816 0903 0913 0906 0916 0804 ", $validate) == FALSE || strlen($phone) != 11) {
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'This is not a MTN Number => ' . $phone
                                            ])->setStatusCode(403);
                                        } else {
                                            $gcoder_pass = true;
                                        }
                                    } else if ($network_d->network == "GLO") {
                                        if (strpos(" 0805 0705 0905 0807 0907 0707 0817 0917 0717 0715 0815 0915 0811 0711 0911 ", $validate) == FALSE || strlen($phone) != 11) {
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'This is not a GLO Number =>' . $phone
                                            ])->setStatusCode(403);
                                        } else {
                                            $gcoder_pass = true;
                                        }
                                    } else if ($network_d->network == "AIRTEL") {
                                        if (strpos(" 0904 0802 0902 0702 0808 0908 0708 0918 0818 0718 0812 0912 0712 0801 0701 0901 0907 0917 ", $validate) == FALSE || strlen($phone) != 11) {
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'This is not a AIRTEL Number => ' . $phone
                                            ])->setStatusCode(403);
                                        } else {
                                            $gcoder_pass = true;
                                        }
                                    } else if ($network_d->network == "9MOBILE") {
                                        if (strpos(" 0809 0909 0709 0819 0919 0719 0817 0917 0717 0718 0918 0818 0808 0708 0908 ", $validate) == FALSE || strlen($phone) != 11) {
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'This is not a 9MOBILE Number => ' . $phone
                                            ])->setStatusCode(403);
                                        } else {
                                            $gcoder_pass = true;
                                        }
                                    } else {
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'Unable to get Network Name'
                                        ])->setStatusCode(403);
                                    }
                                } else {
                                    $gcoder_pass = true;
                                }
                                if (substr($phone, 0, 1) == 0) {
                                          // if bypassed
                                         if ($gcoder_pass == true) {
                                            // check user daily limit
                                            $all_limit = DB::table('message')->where(['username' => $user->username])->where(function ($query) {
                                                $query->where('role', '!=', 'credit');
                                                $query->where('role', '!=', 'debit');
                                                $query->where('role', '!=', 'upgrade');
                                                $query->where('role', '!=' , 'crpyto');
                                                $query->where('role', '!=' , 'naira2coin');
                                                $query->where('role', '!=' , 'coin2naira');
                                                $query->where('plan_status', '!=', 2);
                                            })->whereDate('date',  Carbon::now("Africa/Lagos"))->sum('amount');
                                            if ($this->core()->allow_limit == 1) {
                                                if ($all_limit + $request->amount <= $user->godly_limit) {
                                                    $go_with_g = true;
                                                } else {
                                                    $go_with_g = false;
                                                }
                                            } else {
                                                $go_with_g = true;
                                            }
                                            if($go_with_g == true){
                                                if ($plan_type == 'sns') {
                                                    $type = 'sns';
                                                } else {
                                                    $type = $plan_type;
                                                }
                                                if ($network_d->network == '9MOBILE') {
                                                    $real_network = 'mobile9';
                                                } else {
                                                    $real_network = $network_d->network;
                                                }
                                                $check_for_me = strtolower($real_network) . "_" . strtolower($type) . "_" . strtolower($user_type);
                                                $discount = DB::table('airtime_discount')->first();
                                                DB::beginTransaction();
                                                $user = DB::table('users')->where(['id' => $user->id])->lockForUpdate()->first();
                                                if ($network_d->$gcoder_lock == 1) {
                                                    if (is_numeric($user->bal)) {
                                                        if ($amount > 0) {
                                                            $discount_amount = ($request->amount / 100) * $discount->$check_for_me;
                                                            // maximmum
                                                               if ($discount->max_airtime >= $amount) {
                                                                if ($amount >= $discount->min_airtime) {
                                                                    $debit = $user->bal - $discount_amount;

                                                                    if($user->bal >= $discount_amount){
                                                                    $refund = $debit + $discount_amount;
                                                                    $trans_history = [
                                                                        'username' => $user->username,
                                                                        'amount' => $amount,
                                                                        'message' => 'Transaction on process ' . $network_d->network . ' ' . strtoupper($plan_type) . ' to ' . $phone,
                                                                        'oldbal' => $user->bal,
                                                                        'newbal' => $debit,
                                                                        'date' => $this->system_date(),
                                                                        'plan_status' => 0,
                                                                        'transid' => $transid,
                                                                        'role' => 'airtime'
                                                                    ];
                                                                    $airtime_history = [
                                                                        'username' => $user->username,
                                                                        'network' => $network_d->network,
                                                                        'network_type' => strtoupper($plan_type),
                                                                        'amount' => $amount,
                                                                        'oldbal' => $user->bal,
                                                                        'newbal' => $debit,
                                                                        'discount' => $discount_amount,
                                                                        'transid' => $transid,
                                                                        'plan_date' => $this->system_date(),
                                                                        'plan_status' => 0,
                                                                        'plan_phone' => $phone,
                                                                        'system' => $system
                                                                    ];
                                                                        if(DB::table('users')->where(['id' => $user->id])->update(['bal' => $debit])) {
                                                                            DB::commit();
                                                                            if ($this->inserting_data('message', $trans_history) and $this->inserting_data('airtime', $airtime_history)) {
                                                                                $sending_data = [
                                                                                    'transid' => $transid,
                                                                                    'username' => $user->username
                                                                                ];
                                                                                $gcoder1 = new AirtimeSend();
                                                                                $airtime_sel = DB::table('airtime_sel')->first();
                                                                                $vending = strtolower($real_network) . "_" . strtolower($type);
                                                                                $check_now = $airtime_sel->$vending;
                                                                                $response = $gcoder1->$check_now($sending_data);
                                                                                if(!empty($response)){
                                                                                    if ($response == 'success') {
                                                                                     // state success transaction
                                                                                     DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1, 'message' => 'successfully purchase ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone . ' , ₦' . $amount]);
                                                                                     DB::table('airtime')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1]);
                                                                                     return response()->json([
                                                                                         'network' => $network_d->network,
                                                                                         'request-id' => $transid,
                                                                                         'amount' => $amount,
                                                                                         'transid' => $transid,
                                                                                         'discount' => $discount_amount,
                                                                                         'status' => 'success',
                                                                                         'message' => sprintf(
                                                                                            'You have successfully purchased %s %s for the phone number %s with an amount of ₦%s.',
                                                                                            $network_d->network,
                                                                                            strtoupper($type),
                                                                                            $phone,
                                                                                            $amount
                                                                                         ),

                                                                                         'phone_number' => $phone,
                                                                                         'oldbal' => $user->bal,
                                                                                         'newbal' => $debit,
                                                                                         'system' => $system,
                                                                                         'plan_type' => strtoupper($plan_type),
                                                                                         'wallet_vending' => "wallet"
                                                                                     ]);
                                                                                    }
                                                                                    elseif($response == 'process') {
                                                                                        return response()->json([
                                                                                            'network' => $network_d->network,
                                                                                            'request-id' => $transid,
                                                                                            'amount' => $amount,
                                                                                            'discount' => $discount_amount,
                                                                                            'status' => 'process',
                                                                                            'message' => 'Transaction on process ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone,
                                                                                            'phone_number' => $phone,
                                                                                            'oldbal' => $user->bal,
                                                                                            'newbal' => $debit,
                                                                                            'system' => $system,
                                                                                            'wallet_vending' => 'wallet',
                                                                                            'plan_type' => strtoupper($plan_type),
                                                                                        ]);
                                                                                    }
                                                                                    elseif($response == 'fail') {
                                                                                            // refund user
                                                                                            DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund,]);
                                                                                            DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'message' => 'Transaction fail ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone . ' , ₦' . $amount, 'newbal' => $refund]);
                                                                                            DB::table('airtime')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'newbal' => $refund]);
                                                                                            return response()->json([
                                                                                                'network' => $network_d->network,
                                                                                                'request-id' => $transid,
                                                                                                'amount' => $amount,
                                                                                                'discount' => $discount_amount,
                                                                                                'status' => 'fail',
                                                                                                'message' => 'Transaction fail ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone . ' , ₦' . $amount,
                                                                                                'phone_number' => $phone,
                                                                                                'oldbal' => $user->bal,
                                                                                                'newbal' => $refund,
                                                                                                'system' => $system,
                                                                                                'plan_type' => strtoupper($plan_type),
                                                                                                'wallet_vending' => "wallet"
                                                                                            ]);
                                                                                    }
                                                                                    else{
                                                                                        return response()->json([
                                                                                            'network' => $network_d->network,
                                                                                            'request-id' => $transid,
                                                                                            'amount' => $amount,
                                                                                            'discount' => $discount_amount,
                                                                                            'status' => 'process',
                                                                                            'message' => 'Transaction on process ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone,
                                                                                            'phone_number' => $phone,
                                                                                            'oldbal' => $user->bal,
                                                                                            'newbal' => $debit,
                                                                                            'system' => $system,
                                                                                            'wallet_vending' => 'wallet',
                                                                                            'plan_type' => strtoupper($plan_type),
                                                                                        ]);
                                                                                    }



                                                                                }
                                                                                else{
                                                                                    return response()->json([
                                                                                        'network' => $network_d->network,
                                                                                        'request-id' => $transid,
                                                                                        'amount' => $amount,
                                                                                        'discount' => $discount_amount,
                                                                                        'status' => 'process',
                                                                                        'message' => 'Transaction on process ' . $network_d->network . ' ' . strtoupper($type) . ' to ' . $phone,
                                                                                        'phone_number' => $phone,
                                                                                        'oldbal' => $user->bal,
                                                                                        'newbal' => $debit,
                                                                                        'system' => $system,
                                                                                        'wallet_vending' => 'wallet',
                                                                                        'plan_type' => strtoupper($plan_type),
                                                                                    ]);
                                                                                }
                                                                            }
                                                                            else {
                                                                                // refund user here
                                                                                DB::table('message')->where('transid', $transid)->delete();
                                                                                DB::table('airtime')->where('transid', $transid)->delete();
                                                                                DB::table('user')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund]);
                                                                                return response()->json([
                                                                                    'status' => 'fail',
                                                                                    'message' => 'Kindly Re-Try Later some mins'
                                                                                ])->setStatusCode(403);
                                                                            }


                                                                        } else {
                                                                            return response()->json([
                                                                                'status' => 'fail',
                                                                                'message' => 'Cannot Debit User Right Now'
                                                                            ])->setStatusCode(403);
                                                                        }
                                                                }
                                                                else{
                                                                    return response()->json([
                                                                        'status' => 'fail',
                                                                        'message' => 'Insufficient Account Balance,Use Any Of Our Payment Methods To Fund Your Account'
                                                                    ])->setStatusCode(403);
                                                                }



                                                                } else {
                                                                    return response()->json([
                                                                        'status' => 'fail',
                                                                        'message' => 'Minimum Airtime Purchase for this account is => ₦' . number_format($discount->min_airtime, 2)
                                                                    ])->setStatusCode(403);
                                                                }
                                                                } else {
                                                                    return response()->json([
                                                                        'status' => 'fail',
                                                                        'message' => 'Maximum Airtime Purchase for this account is => ₦' . number_format($discount->max_airtime, 2)
                                                                    ])->setStatusCode(403);
                                                                }
                                                        } else {
                                                            return response()->json([
                                                                'status' => 'fail',
                                                                'message' => 'Invalid amount'
                                                            ])->setStatusCode(403);
                                                        }

                                                    } else {
                                                        return response()->json([
                                                            'status' => 'fail',
                                                            'message' => 'Unknown Account Balance'
                                                        ])->setStatusCode(403);
                                                    }
                                                }
                                                else{
                                                    return response()->json([
                                                        'status' => 'fail',
                                                        'message' => $network_d->network . ' ' . strtoupper($plan_type) . ' is not available right now'
                                                    ])->setStatusCode(403);
                                                }
                                            }
                                            else{
                                                return response()->json([
                                                    'status' => 'fail',
                                                    'message' => 'Sorry,But You Have Reached Daily Transaction Limit.'
                                                ])->setStatusCode(403);
                                            }
                                        }
                                        else{
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'Phone Number Bypass Failed'
                                            ])->setStatusCode(403);
                                        }

                                } else {
                                    return response()->json([
                                        'status' => 'fail',
                                        'message' => 'Invalid Phone Number => ' . $phone
                                    ])->setStatusCode(403);
                                }

                            }
                            else{
                                return response()->json([
                                    'status' => 'fail',
                                    'message' => 'Invalid Network Plantype'
                                ])->setStatusCode(403);
                            }

                        }
                        else{
                            return response()->json([
                                'status' => 'fail',
                                'message' => 'Invalid Network Name'
                            ])->setStatusCode(403);
                        }

                    }
                    else{
                        return response()->json([
                            'status' => 'fail',
                            'message' => 'The Transaction Id Exists Before'
                        ])->setStatusCode(403);
                    }
                }
            }
            else{
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Sorry, but the number ' . $request->phone . ' has been blocked from purchasing ' . env('APP_NAME') . ' services.'
                ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 'fail',
                'message' => 'Access Denial Or Invalid Token'
            ])->setStatusCode(403);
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
