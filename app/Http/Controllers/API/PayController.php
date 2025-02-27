<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use GuzzleHttp\Client;


class PayController extends Controller
{
    public function FundPaystack(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
                $godly_check = DB::table('users')->where(['id' => $this->verifytoken($request->id),'status' => 1])->get();
                if($godly_check){
                    $user = DB::table('users')->where(['id' => $this->verifytoken($request->id),'status' => 1])->first();
                    $gdev_key = DB::table('gdev_key')->first();
                    $transid = $this->purchase_ref('PAYSTACK_');
                    $godly_validator = Validator::make($request->all(), [
                        'amount' => "required|numeric|min:$gdev_key->min|max:$gdev_key->max",
                    ]);
                    if($godly_validator->fails()){
                        return response()->json([
                            'status' => 403,
                            'message' => $godly_validator->errors()->first()
                        ])->setStatusCode(403);
                    }
                    else{
                        if(DB::table('settings')->where('paystack', '1')->count() == 1){
                            $postdata = array(
                                "email" => $user->email,
                                "amount" => $request->amount * 100,
                                "currency" => "NGN",
                                "callback_url" => url('') . "/api/callback/paystack",
                                "metadata" => [
                                    "custom_fields" => [
                                        "display_name" => env('APP_NAME') . " Payment Gateway",
                                        "variable_name" => $user->email,
                                        "value" => $user->phone
                                    ]
                                ]
                            );
                            $check_response = Http::withHeaders([
                                "Authorization" => "Bearer " . $gdev_key->paystack_sk,
                                'Content-Type' => 'application/json',
                            ])->post('https://api.paystack.co/transaction/initialize', $postdata);
                            @file_put_contents('godly.txt', $check_response);
                            if ($check_response->status() >= 200 && $check_response->status() < 300) {
                                $responseData = $check_response->json();
                                if ($responseData['status'] === true) {
                                            $payment_ref = $responseData['data']['reference'];
                                            $data = [
                                                'username' => $user->username,
                                                'email' => $user->email,
                                                'amount' => $request->amount,
                                                'oldbal' => $user->bal,
                                                'newbal' => $user->bal,
                                                'wallet_type' => 'User Wallet',
                                                'type' => 'Paystack Funding',
                                                'credit_by' => 'Paystack',
                                                'status' => 0,
                                                'charges' => ($request->amount / 100) * 3,
                                                'transid' => $transid,
                                                'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                                                'monify_ref' => $payment_ref
                                            ];
                                            DB::table('deposit')->insert($data);

                                    $authorizationUrl = $responseData['data']['authorization_url'];
                                    return response()->json([
                                        'status' => 200,
                                        'authorization_url' => $authorizationUrl,
                                    ]);
                                } else {
                                    return response()->json([
                                        'status' => 403,
                                        'message' => 'Try Again Later',
                                    ])->setStatusCode(403);;
                                }
                            } else {
                                return response()->json([
                                    'status' => $check_response->status(),
                                    'message' => 'Try Again Later',
                                ])->setStatusCode(403);;
                            }
                        }
                        else{
                            return response()->json([
                                'status' => 403,
                                'message' => 'Paystack Gateway Is Currently Not Avaliable'
                            ])->setStatusCode(403);;
                        }
                    }
                }
                else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Not Authorized'
                        ])->setStatusCode(403);;
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmn, Something Went Wrong'
                ])->setStatusCode(403);;
            }
       }
       else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }
}

    public function PaystackCallBack(Request $request)
{
     if (isset($request->trxref)) {
        if (DB::table('deposit')->where(['monify_ref' => $request->trxref ,'status' => 0 ])->count() == 1) {
            $gdev_keys = DB::table('gdev_key')->first();
            $get_response = Http::withHeaders([
                "Authorization" => "Bearer " . $gdev_keys->paystack_sk,
                'Content-Type' => 'application/json',
            ])->get('https://api.paystack.co/transaction/verify/' . $request->trxref);
            $response = json_decode($get_response);
            if ($response) {
                if ('success' == $response->data->status) {
                    $deposit_trans = DB::table('deposit')->where(['monify_ref' =>  $request->trxref])->first();
                    $credit = $deposit_trans->amount - $deposit_trans->charges;
                    $user = DB::table('users')->where(['email' => $deposit_trans->email, 'status' => 1])->first();
                    DB::table('deposit')->where(['monify_ref' => $request->trxref, 'status' => 0])->update(['status' => 1, 'oldbal' => $user->bal, 'newbal' => $user->bal + $credit]);
                    DB::table('users')->where(['email' => $user->email, 'id' => $user->id])->update(['bal' => $user->bal + $credit]);
                    DB::table('notif')->insert([
                        'username' => $user->username,
                        'message' => 'Account Credited By Paystack ₦' . number_format($credit, 2),
                        'date' => $this->system_date()
                    ]);
                    DB::table('message')->insert([
                        'email' => $user->email,
                        'username' => $user->username,
                        'amount' => $credit,
                        'message' => 'Account Credited By Paystack ₦' . number_format($credit, 2),
                        'oldbal' => $user->bal,
                        'newbal' => $user->bal + $credit,
                        'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                        'plan_status' => 1,
                        'transid' => $deposit_trans->transid,
                        'role' => 'credit'
                    ]);
                    return redirect(env('APP_URL') . '/dashboard/overview');
                    return response()->json([
                        'status' => 200,
                        'message' => 'Naira Account Top-Up Successfully'
                    ]);
                } else {
                    DB::table('deposit')->where(['monify_ref' => $request->trxref, 'status' => 0])->update(['status' => 2]);
                    return redirect(env('APP_URL'));
                }
        }
        else{
            return redirect(env('ERROR_500'));
        }
    }
    else{
        return redirect(env('ERROR_500'));
    }

     }
     else{
        return redirect(env('ERROR_500'));
     }
    }

    public function AllBanks(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
                $godly_check = DB::table('users')->where(['id' => $this->verifytoken($request->id) , 'status' => 1 ]);
                if($godly_check->count() === 1)
                {
                    try{
                    $client = new Client();
                    $response = $client->get('https://api.paystack.co/bank');
                    $body = $response->getBody()->getContents();
                    $data = json_decode($body);
                    }
                    catch(\Exception $e)
                    {
                        @file_put_contents('godly.txt',$e);
                    }
                    return response()->json([
                        'status' => 200,
                        'all_banks' => $data
                    ]);

                }
                else{
                    return response()->json(['status' => 403,
                     'message' => 'You Cannot Perform This Function'
                     ])
                     ->SetStatusCode(403);
                }
            }
            else{
                return response()->json(['status' => 403 , 'message' =>'Hmm,Something Went Wrong'])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }

    }

    public function Payvessel(Request $request){
        $payvessel_signature = $request->header('PAYVESSEL_HTTP_SIGNATURE');
          $payload = $request->getContent();
        // Replace '162.246.254.36' with your allowed IP address(es)
        $ip_address = $request->ip();
        $secret = "";
        $hashkey = hash_hmac('sha512', $payload, $secret);
         if ($payvessel_signature == $hashkey && $ip_address == "162.246.254.36") {
            $data = json_decode($payload, true);
           $amount_paid = floatval($data['order']['amount']);
            $settlementAmount = floatval($data['order']['settlement_amount']);
            $fee = floatval($data['order']['fee']);
            $reference = $data['transaction']['reference'];
            $description = $data['order']['description'];
            $customer_email = $data['customer']['email'];
            if (!DB::table('deposit')->where('monify_ref', $reference)->exists()) {
                if(DB::table('users')->where(['email' => $customer_email, 'status' => 1])->exists()){
                     $user = DB::table('users')->where(['email' => $customer_email, 'status' => 1])->first();
                        $charges = 0;
                        $transid = $this->purchase_ref('AUTOMATED_');
                        $credit = $amount_paid - $charges;
                        DB::table('deposit')->insert([
                            'username' => $user->username,
                            'amount' => $amount_paid,
                            'oldbal' => $user->bal,
                            'newbal' => $user->bal + $credit,
                            'wallet_type' => 'User Wallet',
                            'type' => 'AutoMated Bank Transfer',
                            'credit_by' => '9SB Automated Bank Transfer',
                            'date' => $this->system_date(),
                            'status' => 1,
                            'transid' => $transid,
                            'charges' => $charges,
                            'monify_ref' => $reference
                        ]);
                        DB::table('users')->where(['id' => $user->id])->update(['bal' => $user->bal + $credit]);
                        DB::table('notif')->insert([
                            'username' => $user->username,
                            'message' => 'Account Credited By Automated Bank Transfer ₦' . number_format($credit, 2),
                            'date' => $this->system_date()
                        ]);
                        DB::table('message')->insert([
                            'username' => $user->username,
                            'amount' => $credit,
                            'message' => 'Account Credited By Automated Bank Transfer ₦' . number_format($credit, 2),
                            'oldbal' => $user->bal,
                            'newbal' => $user->bal + $credit,
                            'date' => $this->system_date(),
                            'plan_status' => 1,
                            'transid' => $transid,
                            'role' => 'credit'
                        ]);

                        // referral
                        if ($this->core()->referral == 1) {
                            if ($user->ref) {
                                if (DB::table('deposit')->where(['username' => $user->username, 'status' => 1])->count() == 1) {
                                    if (DB::table('users')->where(['username' => $user->ref, 'status' => 1])->count() == 1) {
                                        $user_ref = DB::table('users')->where(['username' => $user->ref, 'status' => 1])->first();
                                        $credit_ref = ($credit / 100) * $this->core()->referral_price;
                                        DB::table('users')->where(['username' => $user->ref, 'status' => 1])->update(['refbal' => $user_ref->refbal + $credit_ref]);
                                        DB::table('message')->insert([
                                            'username' => $user_ref->username,
                                            'amount' => $credit_ref,
                                            'message' => 'Referral Earning From ' . ucfirst($user->username),
                                            'oldbal' => $user_ref->refbal,
                                            'newbal' => $user_ref->refbal + $credit_ref,
                                            'date' => $this->system_date(),
                                            'plan_status' => 1,
                                            'transid' => $this->purchase_ref('EARNING_'),
                                            'role' => 'credit'
                                        ]);
                                        DB::table('notif')->insert([
                                            'username' => $user_ref->username,
                                            'message' => 'Referral Earning From ' . ucfirst($user->username),
                                            'date' => $this->system_date(),

                                        ]);
                                    }
                                }
                            }
                        }

                    return response()->json('ok');
                }
                return response()->json('User NOT FOUND',403);
             }
             return response()->json('Transaction Refereence Exits',403);
         }
         return response()->json('invalid',403);
}


}


