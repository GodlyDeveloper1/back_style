<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MailController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $validator = Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required'
            ], [
                'username.required' => 'Your Username Is Required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 403,
                    'message' => $validator->errors()->first()
                ])->setStatusCode(403);
            } else {
                $check_system = User::where('username', $request->username);
                if ($check_system->count() == 1) {
                    $user = $check_system->get()[0];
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
                    if ((password_verify($request->password, $user->password)) xor ($request->password == $user->password) xor ($hash == $user->password) xor ($mdpass == $user->password)) {

                        if ($user->status == 1) {
                            return response()->json([
                                'status' => 'success',
                                'message' => 'Login successfully',
                                'user' => $user_details,
                                'token' => $this->generatetoken($user->id),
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
                                'status' => 'verify',
                                'message' => $user->username . ' Your Account Not Yet verified',
                                'user' => $user_details,
                                'token' => $this->generatetoken($user->id),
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
                            'message' => 'Wrong Password, Password is sensitive to casing'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Invalid Username and Password'
                    ])->setStatusCode(403);
                }
            }
        } else {
            return redirect(env('ERROR_500'));
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    }

    public function register(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
             $godly_validator = Validator::make($request->all(), [
                 'name' => 'required|min:8|max:199',
                 'username' => 'required|min:5|max:12|unique:users|string|alpha_num',
                 'phone' => 'required|numeric|unique:users,phone|digits:11',
                 'password' => 'required|min:8',
                 'pin' => 'required|numeric|digits:4',
                 'email' => 'required|unique:users,email|max:255|email',
             ]);
             if ($request->ref != null) {
                $check_ref = DB::table('user')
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
             } else {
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
                 $token = $this->generateToken($user->id);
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
                     'setting' => DB::table('settings')->first()
                 ])->setStatusCode(200);
             }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }

    public function account(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $user_token = $request->id;
            $real_token = $this->verifytoken($user_token);
            if (!is_null($real_token)) {
                $move_g = DB::table('users')->where('id', $real_token);
                if ($move_g->count() == 1) {
                    $user = $move_g->get()[0];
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
                        'sterlen' => $user->sterlen,
                        'fed' => $user->fed,
                        'wema' => $user->wema,
                        'rolex' => $user->rolex,
                        'acc_name' => $user->acc_name,
                        'acc_bank' => $user->acc_bank,
                        'api_key' => $user->api_key

                    ];

                    if ($user->status == 0) {
                        return response()->json([
                            'status' => 'verify',
                            'message' => 'Account Not Yet Verified',
                            'user' => $user_details
                        ]);
                    } else if ($user->status == 1) {
                        //set up the user over here
                        return response()->json([
                            'status' => 200,
                            'message' => 'account verified',
                            'user' => $user_details,
                            'setting' => DB::table('settings')->first()

                        ]);
                    } else if ($user->status == '2') {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Account Banned'
                        ])->setStatusCode(403);
                    } elseif ($user->status == '3') {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Account Deactivated'
                        ])->setStatusCode(403);
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Unable to Get User'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Not Allowed',
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'AccessToken Expired'
                ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }


    public function ForgotPass(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $find_user = $request->email;
            $godly_find = DB::table('users')->where(['email' => $find_user])->first();
            if($godly_find)
            {
                if($godly_find->status === 1) {
                    $otp = random_int(100000, 999999);
                    $godly_find->otp = $otp;
                    $data = [
                       'otp' => $otp,
                    ];
                   $tableid = [
                       'username' => $godly_find->username
                   ];
                   $this->updateData($data, 'users', $tableid);

                   $email_data = [
                       'name' => $godly_find->name,
                       'email' => $godly_find->email,
                       'username' => $godly_find->username,
                       'title' => 'Passowrd Reset OTP.',
                       'sender_mail' => env('MAIL_FROM_ADDRESS'),
                       'app_name' => env('APP_NAME'),
                       'otp' => $otp
                   ];
                   MailController::send_mail($email_data, 'emails.resetpass');
                   $confam = $godly_find->email;

                   return response()->json([
                    'status' => 'success',

                ])->setStatusCode(200);

                }
                elseif($godlyfind->status === 2){
                    return response()->json([
                        'status' => 403,
                        'message' => "$find_user Account Has Been Banned."
                    ])->setStatusCode(403);
                }
                else{
                return response()->json([
                    'status' => 403,
                    'message' => "$find_user is not a verified Account.Verify Your Account To Continue"
                ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => "Account With Email $find_user Does Not Exist In Our Records."
                ])->setStatusCode(403);
            }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }

    public function Reset(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_ot = $request->otp;
            $auth_password = Hash::make($request->password);
            $confirm_g = $request->newpassword;
            $godly_check = DB::table('users')->where(['otp' => $godly_ot])->first();
            if($godly_check){
                 if($request->password != $request->newpassword)
                 {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Password Confirmation Mismatch.'
                    ])->setStatusCode(403);
                 }
                 else{
                    DB::table('users')->where(['otp' => $godly_ot])->update([
                        'password' => $auth_password,
                        'otp' => null
                    ]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Password Changed Successfully'
                    ])->setStatusCode(200);
                 }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Incorrect or invalid OTP. OTP must be correct before password change.'
                ])->setStatusCode(403);
            }
         }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }

    public function GetNotif(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $user_token = $request->id;
            $real_token = $this->verifytoken($user_token);
            if (!is_null($real_token)) {
                $move_g = DB::table('users')->where('id', $real_token)->first();
                $get = DB::table('notif')->where(['username' => $move_g->username])->get();
                return response()->json([
                    'status' => 'success',
                    'get' => $get
                ])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'AccessToken Expired'
                ])->setStatusCode(403);
            }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }

    public function DelNotif(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $user_token = $request->id;
            $real_token = $this->verifytoken($user_token);
            if (!is_null($real_token)) {
                $move_g = DB::table('users')->where('id', $real_token)->first();
                $get = DB::table('notif')->where(['username' => $move_g->username])->delete();
                return response()->json([
                    'status' => 'success',
                    'message' => 'All Notifcations Viewed'
                ])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'AccessToken Expired'
                ])->setStatusCode(403);
            }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid System Request'
            ])->setStatusCode(403);
        }
    }
}
