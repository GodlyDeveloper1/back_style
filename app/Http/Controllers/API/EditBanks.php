<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EditBanks extends Controller
{
    public function GetBanks(Request $request)
    {
        $allowedOrigins = explode(',', env('GODLY_UDA_KEY'));

        if (in_array($request->headers->get('origin'), $allowedOrigins) || $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
            if (!empty($request->id)) {
                $auth_user = DB::table('users')
                    ->where(['status' => 1, 'id' => $this->verifytoken($request->id)])
                    ->orWhere(['status' => 1 , 'id' => $this->verifyapptoken($request->id)])
                    ->first();

                if (!$auth_user) {
                    return response()->json(['status' => 'fail', 'message' => 'User not found or inactive'])->setStatusCode(404);
                }

                $setting = DB::table('settings')->first();
                $banks_array = [];

                $banks_array[] = [
                    "name" => "PALMPAY1",
                    "account" => "errr",
                    'charges' => "23",
                ];
                $banks_array[] = [
                    "name" => "PALMPAY2",
                    "account" => "errr",
                    'charges' => "23",
                ];

                // Check and add bank accounts to the response
                if (!is_null($auth_user->palmpay)) {
                    $banks_array[] = [
                        "name" => "PALMPAY",
                        "account" => $auth_user->palmpay,
                        'charges' => $setting->charges,
                    ];
                }


                if (!is_null($auth_user->rolex)) {
                    $banks_array[] = [
                        "name" => "MONIEPOINT",
                        "account" => $auth_user->rolex,
                        'charges' => $setting->charges,
                    ];
                }

                if (!is_null($auth_user->wema)) {
                    $banks_array[] = [
                        "name" => "WEMA",
                        "account" => $auth_user->wema,
                        'charges' => $setting->charges,
                    ];
                }

                if (!is_null($auth_user->sterlen)) {
                    $banks_array[] = [
                        "name" => "STERLING",
                        "account" => $auth_user->sterlen,
                        'charges' => $setting->charges,
                    ];
                }

                return response()->json(['status' => 'success', 'banks' => $banks_array]);
            } else {
                return response()->json(['status' => 'fail', 'message' => 'Login to continue'])->setStatusCode(403);
            }
        } else {
            return response()->json(['status' => 'fail', 'message' => 'Invalid origin'])->setStatusCode(403);
        }
    }
}
