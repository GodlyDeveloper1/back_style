<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PurchaseBill extends Controller
{
   public function GodlyBill(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_validator = Validator::make($request->all(), [
            'disco' => 'required',
            'meter_number' => 'required',
            'bypass' => 'required',
            'meter_type' => 'required',
            'amount' => 'required|numeric|integer|not_in:0|gt:0'
        ]);
        $system = env('APP_NAME');
        $transid = $this->purchase_ref('BILL_');
        $id = $request->id;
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
        $godly_validator = Validator::make($request->all(), [
            'disco' => 'required',
            'meter_number' => 'required',
            'bypass' => 'required',
            'meter_type' => 'required',
            'amount' => 'required|numeric|integer|not_in:0|gt:0'

        ]);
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
            $user_check = DB::table('users')->where(['api_key' => $accessToken, 'status' => 1]);
            $user = $user_check->first();
            if (DB::table('block')->where(['number' => $request->meter_number])->count() == 0) {
                if (DB::table('bill')->where('transid', $transid)->count() == 0 and DB::table('message')->where('transid', $transid)->count() == 0) {
                    if (DB::table('bill_plan')->where(['plan_id' => $request->disco,  'plan_status' => 1])->count() == 1) {
                        $bill_plan = DB::table('bill_plan')->where(['plan_id' => $request->disco,  'plan_status' => 1])->first();
                        if(DB::table('settings')->where('bill', '1')->count() == 1){
                            //user daily Limit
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
                                if (is_numeric($user->bal)) {
                                    if ((is_numeric($request->amount)) && $request->amount > 0) {
                                        $godly_bill = DB::table('bill_charge')->first();
                                        if($godly_bill->bill_max >= $request->amount){
                                            if ($request->amount >= $godly_bill->bill_min) {
                                                if ($godly_bill->direct == 1) {
                                                    $charges = $godly_bill->bill;
                                                } else {
                                                    $charges = ($request->amount / 100) * $godly_bill->bill;
                                                }
                                                $total_amount = $charges + $request->amount;
                                                if ($user->bal >= $total_amount) {
                                                    $debit = $user->bal - $total_amount;
                                                    $refund = $debit + $total_amount;
                                                    $bill_sel = DB::table('bill_sel')->first();
                                                    $humble_godly = new MeterSend();
                                                    $check_now = $bill_sel->bill;
                                                    $sending_data = [
                                                        'disco' => $request->disco,
                                                        'meter_type' => strtolower($request->meter_type),
                                                        'meter_number' => strtolower($request->meter_number)
                                                    ];
                                                    $customer_name = $humble_godly->$check_now($sending_data);
                                                    if ((empty($customer_name)) && ($request->bypass == false || $request->bypass == 'false')) {
                                                        return response()->json([
                                                            'status' => 'fail',
                                                            'message' => 'Invalid Electricity Meter Number'
                                                        ])->setStatusCode(403);
                                                    }
                                                    else{
                                                        if (DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $debit])) {
                                                            DB::commit();
                                                            $g_history = [
                                                                'username' => $user->username,
                                                                'amount' => $total_amount,
                                                                'message' => 'Transaction on process ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to ' . $request->meter_number,
                                                                'oldbal' => $user->bal,
                                                                'newbal' => $debit,
                                                                'date' => $this->system_date(),
                                                                'plan_status' => 0,
                                                                'transid' => $transid,
                                                                'role' => 'bill'
                                                            ];
                                                            $bill_trans = [
                                                                'username' => $user->username,
                                                                'amount' => $request->amount,
                                                                'disco_name' => $bill_plan->disco_name,
                                                                'meter_number' => $request->meter_number,
                                                                'meter_type' => strtoupper($request->meter_type),
                                                                'charges' => $charges,
                                                                'newbal' => $debit,
                                                                'oldbal' => $user->bal,
                                                                'customer_name' => $customer_name,
                                                                'system' => $system,
                                                                'plan_status' => 0,
                                                                'plan_date' => $this->system_date(),
                                                                'transid' => $transid
                                                            ];
                                                            if ($this->inserting_data('message', $g_history) && $this->inserting_data('bill', $bill_trans)) {
                                                                $billvend = new GodlyBillBuy();
                                                                $bill_data = [
                                                                    'username' => $user->username,
                                                                    'plan_id' => $request->disco,
                                                                    'transid' => $transid
                                                                ];
                                                                $response = $billvend->$check_now($bill_data);
                                                                if (!empty($response)) {
                                                                    if ($response == 'success') {
                                                                        DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1, 'message' => 'Transaction successful ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to ' . $request->meter_number]);
                                                                        DB::table('bill')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 1]);
                                                                        $first_godly_bill = DB::table('bill')->where('transid', $transid)->first();
                                                                        return response()->json([
                                                                            'disco_name' => strtoupper($bill_plan->disco_name),
                                                                            'request-id' => $transid,
                                                                            'amount' => $request->amount,
                                                                            'charges' => $charges,
                                                                            'transid' => $transid,
                                                                            'status' => 'success',
                                                                            'message' => 'Transaction  successful ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to ' . $request->meter_number,
                                                                            'meter_number' => $request->meter_number,
                                                                            'meter_type' => strtoupper($request->meter_type),
                                                                            'oldbal' => $user->bal,
                                                                            'newbal' => $debit,
                                                                            'system' => $system,
                                                                            'token' => $first_godly_bill->token,
                                                                            'wallet_vending' => 'wallet',
                                                                        ]);
                                                                    }
                                                                    else if ($response == 'fail'){
                                                                        DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund]);
                                                                        DB::table('message')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'newbal' => $refund, 'message' => 'Failed Transaction : ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to Meter Number : ' . $request->meter_number]);
                                                                        DB::table('bill')->where(['username' => $user->username, 'transid' => $transid])->update(['plan_status' => 2, 'newbal' => $refund]);
                                                                        return response()->json([
                                                                            'disco_name' => strtoupper($bill_plan->disco_name),
                                                                            'request-id' => $transid,
                                                                            'amount' => $request->amount,
                                                                            'charges' => $charges,
                                                                            'status' => 'fail',
                                                                            'message' => 'Failed Transaction : ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to meter number : ' . $request->meter_number,
                                                                            'meter_number' => $request->meter_number,
                                                                            'meter_type' => strtoupper($request->meter_type),
                                                                            'oldbal' => $user->bal,
                                                                            'newbal' => $refund,
                                                                            'system' => $system,
                                                                            'wallet_vending' => 'wallet'
                                                                        ]);

                                                                    }
                                                                    else {
                                                                        return response()->json([
                                                                            'disco_name' => strtoupper($bill_plan->disco_name),
                                                                            'request-id' => $transid,
                                                                            'amount' => $request->amount,
                                                                            'charges' => $charges,
                                                                            'status' => 'process',
                                                                            'message' => 'Transaction on process ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to ' . $request->meter_number,
                                                                            'meter_number' => $request->meter_number,
                                                                            'meter_type' => strtoupper($request->meter_type),
                                                                            'oldbal' => $user->bal,
                                                                            'newbal' => $debit,
                                                                            'system' => $system
                                                                        ]);
                                                                    }

                                                                }
                                                                else{
                                                                    return response()->json([
                                                                        'disco_name' => strtoupper($bill_plan->disco_name),
                                                                        'request-id' => $transid,
                                                                        'amount' => $request->amount,
                                                                        'charges' => $charges,
                                                                        'status' => 'process',
                                                                        'message' => 'Transaction on process ' . strtoupper($bill_plan->disco_name) . ' ' . strtoupper($request->meter_type) . ' ₦' . $request->amount . ' to ' . $request->meter_number,
                                                                        'meter_number' => $request->meter_number,
                                                                        'meter_type' => strtoupper($request->meter_type),
                                                                        'oldbal' => $user->bal,
                                                                        'newbal' => $debit,
                                                                        'system' => $system,

                                                                    ]);
                                                                }





                                                            }
                                                            else{
                                                                DB::table('users')->where(['username' => $user->username, 'id' => $user->id])->update(['bal' => $refund]);
                                                                DB::table('message')->where('transid', $transid)->delete();
                                                                DB::table('bill')->where('transid', $transid)->delete();
                                                                return response()->json([
                                                                    'status' => 'fail',
                                                                    'message' => 'Unable To Save Transaction'
                                                                ])->setStatusCode(403);
                                                            }

                                                        }
                                                        else{
                                                            return response()-json([
                                                                'status' => 'fail',
                                                                'messsage' => 'Unable To Debit Wallet'
                                                            ])->setStatusCode(403);
                                                        }
                                                    }

                                                }
                                                else{
                                                    return response()->json([
                                                        'status' => 'fail',
                                                        'message' => 'Insufficient Wallet Balance, Your Current Balance is  ₦' . number_format($user->bal, 2)
                                                    ])->setStatusCode(403);
                                                }

                                            }
                                            else{
                                                return response()->json([
                                                    'status' => 'fail',
                                                    'message' => 'Minimum Electricity Purchase for this account is ₦' . number_format($godly_bill->bill_min, 2)
                                                ])->setStatusCode(403);
                                            }
                                        }
                                        else{
                                            return response()->json([
                                                'status' => 'fail',
                                                'message' => 'Maximum Electricity Purchase for this account is  ₦' . number_format($godly_bill->bill_max, 2)
                                            ])->setStatusCode(403);
                                        }
                                    }
                                    else{
                                        return response()->json([
                                            'status' => 'fail',
                                            'message' => 'Amount Not Dectected'
                                        ])->setStatusCode(403);
                                    }
                                }
                                else{
                                    return response()->json([
                                        'status' => 'fail',
                                        'message' => 'Invalid Wallet Balance Or Balance Not Detected'
                                    ])->setStatusCode(403);
                                }
                            }
                            else{
                                return response()->json([
                                    'status' => 'fail',
                                    'message' => 'You have Reach Daily Transaction Limit,Kindly Message the Admin To Upgrade Your Account'
                                ])->setStatusCode(403);
                            }


                        }
                        else{
                            return response()->json([
                                'status' => 'fail',
                                'message' => 'Electricity Bill Service Is Currently Not Availaible,Try Again Later'
                            ])->setStatusCode(403);
                        }

                    }
                    else{
                        return response()->json([
                            'status' => 'fail',
                            'message' => 'Disco ID Invalid Or Plan Might Have Been De-Activated, Check Details And Try Again'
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
                    'message' => 'Meter Number : ' . $request->meter_number . ',Has Been Blocked From Purchasing ' .env('APP_NAME') .' Services'
                ])->setStatusCode(403);
            }
        }
    }
    else{
     return response()->json([
         'status' => 'false',
         'message' => 'The AccessToken Is Required'
     ])->setStatusCode(403);
    }
   }


}
