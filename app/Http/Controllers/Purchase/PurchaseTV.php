<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurchaseTV extends Controller
{
    public function PurchaseTvG(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_validator = Validator::make($request->all(), [
            'cable_name' => 'required',
            'cable_plan' => 'required',
            'iuc' => 'required',
            'bypass' => 'required'
        ]);
        $system = env('APP_NAME');
        $id  = $request->id;
        $transid = $this->purchase_ref('TV_');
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

        $system = "API";
        $id = "request-id";
        $transid = $request->$id;
        $godly_token = $request->header('Authorization');
        $accessToken = trim(str_replace("Token", "", $godly_token));
    }

    if(!empty($accessToken)){
        if($godly_validator->fails()){
            return response()->json([
                'message' => $godly_validator->errors()->first(),
                'status' => 'fail'
            ])->setStatusCode(403);
        }
        else{
            $godly_check = DB::table('users')->where(['api_key' => $accessToken, 'status' => 1]);
            $user = $godly_check->first();
            if (DB::table('block')->where(['number' => $request->iuc ])->count() == 0) {
                if (DB::table('cable')->where('transid', $transid)->count() == 0 and DB::table('message')->where('transid', $transid)->count() == 0) {
                    if (DB::table('cable_plan')->where(['cable_name' => $request->cable_name,  'plan_status' => 1])->count() > 0) {
                        $cable = DB::table('cable_plan')->where(['plan_status' => 1, 'cable_name' => $request->cable_name, 'plan_name' => $request->cable_name])->first();
                        if(DB::table('settings')->where('cable', '1')->count() == 1){
                            $all_limit = DB::table('message')->where(['username' => $user->username])->where(function ($query) {
                                $query->where('role', '!=', 'credit');
                                $query->where('role', '!=', 'debit');
                                $query->where('role', '!=', 'upgrade');
                                $query->where('role', '!=' , 'crpyto');
                                $query->where('role', '!=' , 'naira2coin');
                                $query->where('role', '!=' , 'coin2naira');
                                $query->where('plan_status', '!=', 2);
                            })->whereDate('date',  Carbon::now("Africa/Lagos"))->sum('amount');
                            if ($this->core()->allow_limit == 1){
                                if ($all_limit + $request->amount <= $user->godly_limit){
                                    $godly_success_move = true;
                                }
                                else{
                                    $godly_success_move = false;
                                }
                            }
                            else{
                                $godly_success_move = true;
                            }
                            DB::beginTransaction();
                            $user = DB::table('users')->where(['id' => $user->id])->lockForUpdate()->first();
                            if($godly_success_move == true){
                               $small_string = strtolower($request->cable_name);
                               $lock =DB::table('services')->first();
                               if($lock->$small_string == 1){
                                if (!empty($cable->plan_price)) {
                                    $cable_setting = DB::table('cable_charge')->first();
                                    if ($cable_setting->direct == 1) {
                                        $charges = $cable_setting->$cable_name;
                                    } else {
                                        $charges = ($cable->plan_price / 100) * $cable_setting->$cable_name;
                                    }
                                    $total_amount = $charges + $cable->plan_price;
                                    if ($user->bal >= $total_amount) {
                                        if(is_numeric($user->bal)){
                                            $cable_sel = DB::table('cable_sel')->first();
                                            $adm = new VerifyTv();
                                            $check_now = $cable_sel->$cable_name;
                                            $sending_data = [
                                                'iuc' => $request->iuc,
                                                'cable' => $request->cable_name
                                            ];
                                            $customer_name = $adm->$check_now($sending_data);
                                          if ((empty($customer_name))){
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'Invalid IUC Number'
                                            ])->setStatusCode(403);
                                          }
                                          else{
                                            $debit = $user->bal - $total_amount;
                                            $refund = $debit + $total_amount;
                                            if (DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $debit])) {
                                                DB::commit();
                                                $trans_history = [
                                                    'username' => $user->username,
                                                    'amount' => $total_amount,
                                                    'message' => 'Transaction on process ' . strtoupper($request->cable_name) . ' ' . $cable->plan_name . ' ₦' . $cable->plan_price . ' to ' . $request->iuc,
                                                    'oldbal' => $user->bal,
                                                    'newbal' => $debit,
                                                    'adex_date' => $this->system_date(),
                                                    'plan_status' => 0,
                                                    'transid' => $transid,
                                                    'role' => 'cable'
                                                ];
                                                $cable_trans = [
                                                    'username' => $user->username,
                                                    'amount' => $cable->plan_price,
                                                    'charges' => $charges,
                                                    'cable_name' => strtoupper($cable_name),
                                                    'cable_plan' => $cable->plan_name,
                                                    'plan_status' => 0,
                                                    'iuc' => $request->iuc,
                                                    'plan_date' => $this->system_date(),
                                                    'transid' => $transid,
                                                    'customer_name' => $customer_name,
                                                    'system' => $system,
                                                    'oldbal' => $user->bal,
                                                    'newbal' => $debit,
                                                ];
                                                if ($this->inserting_data('message', $trans_history) && $this->inserting_data('cable', $cable_trans)) {
                                                    $sender = new TvSend();
                                                    $user_info = [
                                                        'username' => $user->username,
                                                        'transid' => $transid,
                                                        'plan_id' => $request->cable_plan
                                                    ];
                                                    $response = $sender->$check_now($user_info);
                                                    if (!empty($response)) {
                                                        if ($response == 'success') {
                                                            DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1, 'message' => 'successfully purchase ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc]);
                                                            DB::table('cable')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1]);
                                                            return response()->json([
                                                                'cabl_name' => strtoupper($cable_name),
                                                                'request-id' => $transid,
                                                                'amount' => $cable_plan->plan_price,
                                                                'charges' => $charges,
                                                                'status' => 'success',
                                                                'transid' => $transid,
                                                                'message' => 'successfully purchase ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc,
                                                                'iuc' => $request->iuc,
                                                                'oldbal' => $user->bal,
                                                                'newbal' => $debit,
                                                                'system' => $system,
                                                                'wallet_vending' => 'wallet',
                                                                'plan_name' => $cable_plan->plan_name,
                                                            ]);
                                                        } else if ($response == 'process') {
                                                            return response()->json([
                                                                'cabl_name' => strtoupper($cable_name),
                                                                'request-id' => $transid,
                                                                'amount' => $cable_plan->plan_price,
                                                                'charges' => $charges,
                                                                'status' => 'process',
                                                                'message' => 'Transaction on process ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc,
                                                                'iuc' => $request->iuc,
                                                                'oldbal' => $user->bal,
                                                                'newbal' => $debit,
                                                                'system' => $system,
                                                                'wallet_vending' => 'wallet',
                                                                'plan_name' => $cable_plan->plan_name,
                                                            ]);
                                                        } else if ($response == 'fail') {
                                                            DB::table('user')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund]);
                                                            DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'newbal' => $refund,  'message' => 'Transaction fail ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc]);
                                                            DB::table('cable')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'newbal' => $refund]);
                                                            return response()->json([
                                                                'cabl_name' => strtoupper($cable_name),
                                                                'request-id' => $transid,
                                                                'amount' => $cable_plan->plan_price,
                                                                'charges' => $charges,
                                                                'status' => 'fail',
                                                                'message' => 'Transaction fail ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc,
                                                                'iuc' => $request->iuc,
                                                                'oldbal' => $user->bal,
                                                                'newbal' => $refund,
                                                                'system' => $system,
                                                                'wallet_vending' => 'wallet',
                                                                'plan_name' => $cable_plan->plan_name,
                                                            ]);
                                                        } else {
                                                            return response()->json([
                                                                'cabl_name' => strtoupper($cable_name),
                                                                'request-id' => $transid,
                                                                'amount' => $cable_plan->plan_price,
                                                                'charges' => $charges,
                                                                'status' => 'process',
                                                                'message' => 'Transaction on process ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc,
                                                                'iuc' => $request->iuc,
                                                                'oldbal' => $user->bal,
                                                                'newbal' => $debit,
                                                                'system' => $system,
                                                                'wallet_vending' => 'wallet',
                                                                'plan_name' => $cable_plan->plan_name,
                                                            ]);
                                                        }
                                                    } else {
                                                        return response()->json([
                                                            'cabl_name' => strtoupper($cable_name),
                                                            'request-id' => $transid,
                                                            'amount' => $cable_plan->plan_price,
                                                            'charges' => $charges,
                                                            'status' => 'process',
                                                            'message' => 'Transaction on process ' . strtoupper($cable_name) . ' ' . $cable_plan->plan_name . ' ₦' . $cable_plan->plan_price . ' to ' . $request->iuc,
                                                            'iuc' => $request->iuc,
                                                            'oldbal' => $user->bal,
                                                            'newbal' => $debit,
                                                            'system' => $system,
                                                            'wallet_vending' => 'wallet',
                                                            'plan_name' => $cable_plan->plan_name,
                                                        ]);
                                                    }
                                                } else {
                                                    DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund]);
                                                    DB::table('message')->where('transid', $transid)->delete();
                                                    DB::table('cable')->where('transid', $transid)->delete();
                                                    return response()->json([
                                                        'status' => 'fail',
                                                        'message' => 'Unable To Save Transaction Details'
                                                    ])->setStatusCode(403);
                                                }
                                            } else {
                                                return response()->json([
                                                    'status' => 'fail',
                                                    'message' => 'Unable To Deduct From Wallet'
                                                ])->setStatusCode(403);
                                            }
                                          }
                                        }
                                        else{
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'Invalid Wallet Balance'
                                            ])->setStatusCode(403);
                                        }
                                    }
                                    else{
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'Insufficient Wallet Balance, Fund Your Account To Continue'
                                        ])->setStatusCode(403);
                                    }
                                }
                                else{
                                    return response()->json([
                                        'status' => 'fail',
                                        'message' => 'Unable To Detect Price Of The Package'
                                    ])->setStatusCode(403);
                                }

                               }
                               else{
                                return response()->json([
                                    'status' => 'fail',
                                    'message' => $request->cable_name .' Is Currently Unavailiaable, Try Again Later'
                                ])->setStatusCode(403);
                               }
                            }
                            else{
                                return response()->json([
                                    'status' => 'fail',
                                    'message' => 'You have Reached Daily Transaction Limit,Kindly Message the Admin To Upgrade Your Account'
                                ])->setStatusCode(403);
                            }
                        }
                        else{
                            return response()->json([
                                'status' => 'fail',
                                'message' => 'Cable Tv Service Is Currently Unavailiable right now.'
                            ])->setStatusCode(403);
                        }
                    }
                    else{
                        return response()->json([
                            'status' => 'fail',
                            'message' => 'Tv Plan ID Invalid Or Plan Might Have Been De-Activated, Check Details And Try Again'
                         ])->setStatusCode(403);;
                    }
                }
                else{
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'Duplicate Transaction'
                     ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 'fail',
                    'message' => 'Iuc Number : ' . $request->iuc . ',Has Been Blocked From Purchasing ' .env('APP_NAME') .' Services'
                ])->setStatusCode(403);
            }

        }
    }
    else{
        return response()->json([
            'status' => 'false',
            'message' => 'Invalid Authentication Details, AccessToken Is Required'
        ])->setStatusCode(403);
    }
  }


}
