<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GetUser extends Controller
{
    public function GodlyDevNenUser(Request $request)
    {
        $auth_token = $request->header('Authorization');
        $see_gdev = trim(str_replace("Basic", "", $auth_token));
        $good_boy = base64_decode($see_gdev);
        $decode_user = explode(':', trim($good_boy, '{}'));

        $user_username = trim($decode_user[0]);
        $user_password = trim($decode_user[1]);
        $hash =  substr(sha1(md5($user_password)), 3, 10);
        $mdpass = md5($user_password);
        if (DB::table('users')->where(['username' => $user_username])->count() == 1) {
            $user = DB::table('users')->where(['username' => $user_username])->first();
            if ((password_verify($user_password, $user->password)) xor ($request->password == $user->password) xor ($hash == $user->password) xor ($mdpass == $user->password)) {
                if ($user->status == 1) {
                    return response()->json([
                        'status' => 'success',
                        'username' => $user->username,
                        'phone' => $user->phone,
                        'Api Token' => $user->api_key,
                        'balance' => number_format($user->bal, 2),
                        'app_name' => env('APP_NAME')
                    ]);
                } else if ($user->status == 0) {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'Account not yet verified'
                    ])->setStatusCode(403);
                } else if ($user->status == 2) {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'Account Banned'
                    ])->setStatusCode(403);
                } else if ($user->status == 3) {
                    return response()->json([
                        'status' => 'fail',
                        'message' => 'Account not yet Deactivated'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 'fail',
                    'message' => 'invalid username and password note password is sensitive'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 'fail',
                'message' => 'Invalid username and password'
            ])->setStatusCode(403);
        }
    }
}
