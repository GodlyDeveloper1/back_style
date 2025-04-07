<?php

namespace App\Http\Controllers\APP;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MailController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class G extends Controller
{
     public function Login(Request $request){
        if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            $godly_validator = Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required',
            ], [
                'username.required' => 'Your Username Is Required',
            ]);

            if($godly_validator->fails()){
                return response()->json([
                    'status' => 'fail',
                    'message' => $godly_validator->errors()->first()
                ])->setStatusCode(403);
            }
            else{
                $godly_check = DB::table('users')->where(['username' => $request->username]);
                if ($godly_check->count() == 1) {
                    $user = $godly_check->get()[0];
                    $this->getaccount($user->username);
                    $user = DB::table('users')->where(['id' => $user->id])->first();
                    $user_details = [
                        'username' => $user->username,
                        'name'  => $user->name,
                        'phone' => $user->phone,
                        'email' => $user->email,
                        'bal' => number_format($user->bal, 2),
                        'coin_bal' => number_format($user->coin_bal, 2),
                        'ref_bal' => number_format($user->ref_bal, 2),
                        'kyc' => $user->kyc,
                        'type' => $user->type,
                        'pin' => $user->pin,
                        'image' => $user->image,
                        'sterlen' => $user->sterlen,
                        'fed' => $user->fed,
                        'wema' => $user->wema,
                        'rolex' => $user->rolex,
                        'api_key' => $user->api_key,
                        'acc_name' => $user->acc_name,
                        'acc_bank' => $user->acc_bank
                    ];
                    $hash = substr(sha1(md5($request->password)), 3, 10);
                    $mdpass = md5($request->password);
                    if (password_verify($request->password, $user->password)) {
                        if ($user->status == 1) {
                            if ($user->app_token == null && DB::table('users')->where(['app_token' => $request->app_token])->count() == 0) {
                                DB::table('users')->where(['id' => $user->id])->update(['app_token' => $request->app_token]);
                            }
                            return response()->json([
                                'status' => 'success',
                                'message' => 'Login successfully',
                                'user' => $user_details,
                                'token' => $this->generateapptoken($user->id),
                                'setting' => DB::table('settings')->first()
                            ]);
                        } else if ($user->status == 2) {
                            return response()->json([
                                'status' => 403,
                                'message' => $user->username . ' Your Account Has Been Banned'
                            ])->setStatusCode(403);
                        } else if ($user->status == 3) {
                            return response()->json([
                                'status' => 403,
                                'message' => $user->username . ' Your Account Has Been Deactivated'
                            ])->setStatusCode(403);
                        } else if ($user->status == 0) {
                            return response()->json([
                                'status' => 'unverify',
                                'message' => $user->username . ' Your Account Not Yet verified',
                                'user' => $user_details,
                                'token' => $this->generateapptoken($user->id),
                            ]);
                        } else {
                            return response()->json([
                                'status' => 403,
                                'message' => 'System is unable to verify user'
                            ])->setStatusCode(403);
                        }
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Invalid Password Note Password is Case Sensitive'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Invalid Username and Password'
                    ])->setStatusCode(403);
                }
            }

        }
        else{
            return response()->json([ 'status' => 'fail' , 'message' => 'Invalid Request'])->setStatusCode(403);
        }
     }


    public function RegisterG(Request $request){
        if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')){
             $godly_validator = Validator::make($request->all(), [
                 'name' => 'required|min:8|max:199',
                 'username' => 'required|min:5|max:12|unique:users|string|alpha_num',
                 'phone' => 'required|numeric|unique:users,phone|digits:11',
                 'password' => 'required|min:8',
                 'email' => 'required|unique:users,email|max:255|email',
             ]);
             if ($request->ref != null) {
                $check_ref = DB::table('users')
                    ->where('username', '=', $request->ref)
                    ->count();
            }
             if($godly_validator->fails()) {
                 return response()->json([
                     'status' => 403,
                     'message' => $godly_validator->errors()->first()
                 ])->setStatusCode(403);
             }else
             if ($request->ref != null && $check_ref == 0) {
                  return response()->json([
                      'message' => 'Invalid Referral Username You can Leave the referral Box Empty',
                      'status' => '403'
                  ])->setStatusCode(403);

             } elseif(substr($request->phone, 0, 1) != '0') {
                 return response()->json([
                     'message' => 'Invalid Phone Number',
                     'status' => 403
                 ])->setStatusCode(403);
              }

              if ($request->confirm !== $request->password) {
                return response()->json([
                    'message' => 'Password Mismatch, Confirm Password And Try Again',
                    'status' => 403
                ])->setStatusCode(403);
             }
            
            
              else {
                 $user = new User();
                 $user->name = $request->input('name');
                 $user->username = $request->input('username');
                 $user->phone = $request->input('phone');
                 $user->password = Hash::make($request->password);
                 $user->pin = $request->input('pin');
                 $user->email = $request->input('email');
                 $user->bal  = "0.00";
                 $user->coin_bal  = "0.00";
                 $user->status  = "1";
                 $user->ref = $request->ref;
                 $user->role_as = "0";
                 $user->type = "PRO";
                 $user->godly_limit = "5000";
                 $user->api_key =  bin2hex(openssl_random_pseudo_bytes(30));
                 $user->save();
                 if($user != NULL){
                    $this->getaccount($user->username);
                 }
                 $token = $this->generateapptoken($user->id);
                 $godly_details = [
                    "username" => $user->username,
                    "name"  => $user->name,
                    "phone" => $user->phone,
                    "email" => $user->email,
                    "bal" => number_format($user->bal, 2),
                    "pin" => $user->pin,
                    "type" => $user->type
                ];
                 return response()->json([
                     'status' => 200,
                     'user' => $godly_details,
                     'token' => $token,
                     'setting' => DB::table('settings')->first(),
                     'message' => 'Registered Successfully, Welcome To FlyFi.'
                 ])->setStatusCode(200);
             }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }


    public function GetData(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->first();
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
        if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->first();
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





    public function GetCoin(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
            if (!empty($request->id)) {
                if($godly_check === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->first();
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




public function AirtimePlans(Request $request){
    if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            if(!empty($request->network)){
             $now_get = DB::table('network')->where(['network' => $request->network])->first();
             if($now_get){
                 $godly_details = [
                  'vtu' => $now_get->network_vtu,
                  'sns' => $now_get->network_sns,
                 ];
                 return response()->json([
                    'status' => 'success',
                    'type' => $godly_details
                 ])->setStatusCode(200);
             }
             else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Failed To Fetch Network'
                ])->setStatusCode(403);
             }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Failed To Fetch Data Plan'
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





 public function AirtimeDiscount(Request $request){
     if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
                if($godly_check === 1){
                     if(!empty($request->network)){
                        $network = $request->network;
                        $godly =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->first();
                        if ($godly->type == 'PRO') {
                            $user_type = strtolower($godly->type);
                        } else if ($godly->type == 'AGENT') {
                            $user_type = strtolower($godly->type);
                        } else if ($godly->type == 'AWUF') {
                            $user_type = strtolower($godly->type);
                        } else if ($godly->type == 'API') {
                            $user_type = strtolower($godly->type);
                        } else {
                            $user_type = 'special';
                        }
                        if ($network === '9MOBILE') {
                            $real_network = 'mobile9';
                        } else {
                            $real_network = $request->network;
                        }
                        $check_for_vtu = strtolower($real_network) . "_vtu_" . $user_type;
                        $check_for_sns = strtolower($real_network) . "_sns_" . $user_type;
                        $airtime_discount = DB::table('airtime_discount')->first();
                        return response()->json([
                            'status' => 'success',
                            'network' => $network,
                            'price_vtu' => $airtime_discount->$check_for_vtu,
                            'price_sns' => $airtime_discount->$check_for_sns
                        ]);
                     }
                     else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Select Network First.'
                        ])->setStatusCode(403);
                     }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Not sure You Can Do this.'
                    ])->setStatusCode(403);
                }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Reload YOur Browser'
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



 public function  Rate(Request $request){
    if ($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
            if($godly_check === 1){
                $naira = $request->naira;
                $set = DB::table('settings')->first();
                $amount = $set->coin_rate;
                $charge = $set->coin_charge;
                return response()->json([
                    'status' => 'success',
                    'rate' => $amount,
                    'Charge' => $charge
                ])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }


  }




  public function FindUserApp(Request $request){
    if($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        if(!empty($request->id)){
            // Verify the token and check if the user with the given ID exists and is active
            $user_id = $this->verifyapptoken($request->id);
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $user_id]);

            // If the user exists, proceed with the search
            if($godly_check->count() === 1){
                // Extract search query from the request
                $search_query = $request->user;

                // Search for users based on email, name, or username containing the search query
                $users = DB::table('users')
                ->where('status', 1)
                ->where(function ($query) use ($search_query) {
                    $query->where('email', 'LIKE', "%{$search_query}%")
                          ->orWhere('name', 'LIKE', "%{$search_query}%")
                          ->orWhere('username', 'LIKE', "%{$search_query}%");
                })
                ->select('id', 'name', 'username','email') // Only select necessary fields
                ->get();

                // Return the found users
                return response()->json([
                    'status' => 200,
                    'message' => 'Users found',
                    'users' => $users
                ]);
            } else {
                // If the user is not found, return an error response
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
                ])->setStatusCode(403);
            }
        } else {
            // If the ID is missing in the request, return an error response
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Refresh Page To Continue'
            ])->setStatusCode(403);
        }
    } else {
        // If the request origin is not allowed, return an error response
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}


public function GetBillPlan(Request $request){
    if($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->count();
        if (!empty($request->id)) {
            if($godly_check === 1){
                $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])->first();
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



}
