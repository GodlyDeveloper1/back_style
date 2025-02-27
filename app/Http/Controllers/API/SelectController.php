<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;


class SelectController extends Controller
{
    public function GetRequest(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $godly_selection = DB::table('sel')
                    ->select('name', 'key')
                    ->where('cable', 1)
                    ->orderBy('id', 'DESC')
                    ->get();
                     $godly_sel = DB::table('cable_sel')->first();
                    return response()->json([
                        'status' => 'success',
                        'set' => $godly_selection,
                        'get' => $godly_sel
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

    public function CableSelect(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $godly_selection = DB::table('cable_id')->get();
                    return response()->json([
                        'status' => 'success',
                        'set' => $godly_selection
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

    public function WalletData(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $godly_selection = DB::table('wallet')->get();
                    return response()->json([
                        'status' => 'success',
                        'set' => $godly_selection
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



    public function FetchDollar(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $godly_selection = DB::table('rate')->get();
                    return response()->json([
                        'status' => 'success',
                        'set' => $godly_selection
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

     public function CoinGecko(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $response = Http::get('https://api.coingecko.com/api/v3/simple/price', [
                'ids' => 'bitcoin,ethereum,solana,tether,toncoin',
                'vs_currencies' => 'usd',
            ]);
            if ($response->successful()) {
                return $response->json();
            }
            return [];

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
     }

     public function FetchCrypto(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                $name_of_stuff = DB::table('wallet')->first();
                $anoda = DB::table('rate')->first();
                return response()->json([
                    'status' => 'sucess',
                    'set' => $name_of_stuff,
                    'rate' => $anoda
                ]);
            }else{
                return response()->json(['status' => 403, 'message' => 'Reload Your Broswer' ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
     }


     public function CableSelectUser(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $godly_selection = DB::table('cable_id')->get();
                    return response()->json([
                        'status' => 'success',
                        'set' => $godly_selection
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


    public function GetAllTv(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
                if($godly_check->count() === 1){
                   $cable =  $request->cable;
                   return response()->json([
                    'status' => 'success',
                    'set' => DB::table('cable_plan')->where(['cable_name' => $cable,'plan_status' => 1])->get()
                   ]);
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
                    'message' => 'Reload The Browser'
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
