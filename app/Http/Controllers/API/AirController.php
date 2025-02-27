<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AirController extends Controller
{
  public function GridAirtime(Request $request){
    $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
    if (in_array($request->headers->get('origin'), $godlyurl)){
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        })->count();
        if($godly_check === 1){
            DB::table('network')->where(['id' => 1])->update([
                'network_vtu' => $request->mtn_vtu,
                'network_sns' => $request->mtn_sns,
            ]);
            DB::table('network')->where(['id' => 2])->update([
                'network_vtu' => $request->glo_vtu,
                'network_sns' => $request->glo_sns,
            ]);
            DB::table('network')->where(['id' => 3])->update([
                'network_vtu' => $request->airtel_vtu,
                'network_sns' => $request->airtel_sns,
            ]);
            DB::table('network')->where(['id' => 4])->update([
                'network_vtu' => $request->mobile9_vtu,
                'network_sns' => $request->mobile9_sns
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'Saved Successfully'
            ])->setStatusCode(200);
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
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

public function HunterAirtime(Request $request){
    $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
    if (in_array($request->headers->get('origin'), $godlyurl)){
        if(!empty($request->id)){
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        })->count();
        if($godly_check === 1){
            $master_boi =   DB::table('network')->where(['id' => 1])->first();
               $mtn_vtu = $master_boi->network_vtu;
               $mtn_sns = $master_boi->network_sns;
            $master_boi1 =  DB::table('network')->where(['id' => 2])->first();
                $glo_vtu = $master_boi1->network_vtu;
                $glo_sns = $master_boi1->network_sns;
            $master_boi2  =  DB::table('network')->where(['id' => 3])->first();
            $airtel_vtu = $master_boi2->network_vtu;
            $airtel_sns = $master_boi2->network_sns;

            $master_boi3 =  DB::table('network')->where(['id' => 4])->first();
            $mobile9_vtu = $master_boi3->network_vtu;
            $mobile9_sns = $master_boi3->network_sns;
            $godly_details = [
                'mtn_vtu' => $mtn_vtu,
                'mtn_sns' => $mtn_sns,
                'glo_vtu' => $glo_vtu,
                'glo_sns' => $glo_sns,
                'airtel_vtu' => $airtel_vtu,
                'airtel_sns' => $airtel_sns,
                'mobile9_vtu' => $mobile9_vtu,
                'mobile9_sns' => $mobile9_sns,
            ];
            return response()->json([
                'status' => 'success',
                'set' => $godly_details
            ])->setStatusCode(200);

        }

        else{
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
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
    else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}

public function FindAir(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        })->count();
        if (!empty($request->id)) {
                if($godly_check === 1){
                   $set_g = DB::table('airtime_discount')->get();
                   if($set_g){
                        return response()->json([
                            'status' => 'success',
                            'set' => $set_g
                        ])->setStatusCode(200);
                   }
                   else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Cannot fetch Data'
                        ])->setStatusCode(403);
                   }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, Something Went Wrong'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, Sign In To Continue'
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

public function SubmitAir(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if (!empty($request->id)) {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master_boi = DB::table('airtime_discount')->first();
                $data = [

                    "mtn_vtu_pro" =>$request->mtn_vtu_pro,
                    "mtn_vtu_awuf" =>$request->mtn_vtu_awuf,
                    "mtn_vtu_agent" =>$request->mtn_vtu_agent,
                    "mtn_vtu_api" =>$request->mtn_vtu_api,
                    "mtn_vtu_special" =>$request->mtn_vtu_special,

                    "airtel_vtu_pro" =>$request->airtel_vtu_pro,
                    "airtel_vtu_awuf" =>$request->airtel_vtu_awuf,
                    "airtel_vtu_agent" =>$request->airtel_vtu_agent,
                    "airtel_vtu_api" =>$request->airtel_vtu_api,
                    "glo_vtu_special" =>$request->glo_vtu_special,

                    "glo_vtu_pro" =>$request->glo_vtu_pro,
                    "glo_vtu_awuf" =>$request->glo_vtu_awuf,
                    "glo_vtu_agent" =>$request->glo_vtu_agent,
                    "glo_vtu_api" =>$request->glo_vtu_api,
                    "glo_vtu_special" =>$request->glo_vtu_special,

                    "mobile9_vtu_pro" =>$request->mobile9_vtu_pro,
                    "mobile9_vtu_awuf" =>$request->mobile9_vtu_awuf,
                    "mobile9_vtu_agent" =>$request->mobile9_vtu_agent,
                    "mobile9_vtu_api" =>$request->mobile9_vtu_api,
                    "mobile9_vtu_special" => $request->mobile9_vtu_special,

                "mtn_sns_pro" =>$request->mtn_sns_pro,
                "mtn_sns_awuf" =>$request->mtn_sns_awuf,
                "mtn_sns_agent" =>$request->mtn_sns_agent,
                "mtn_sns_api" =>$request->mtn_sns_api,
                "mtn_sns_special" =>$request->mtn_sns_special,

                "airtel_sns_pro" =>$request->airtel_sns_pro,
                "airtel_sns_awuf" =>$request->airtel_sns_awuf,
                "airtel_sns_agent" =>$request->airtel_sns_agent,
                "airtel_sns_api" =>$request->airtel_sns_api,
                "glo_sns_special" =>$request->glo_sns_special,

                "glo_sns_pro" =>$request->glo_sns_pro,
                "glo_sns_awuf" =>$request->glo_sns_awuf,
                "glo_sns_agent" =>$request->glo_sns_agent,
                "glo_sns_api" =>$request->glo_sns_api,
                "glo_sns_special" =>$request->glo_sns_special,

                "mobile9_sns_pro" =>$request->mobile9_sns_pro,
                "mobile9_sns_awuf" =>$request->mobile9_sns_awuf,
                "mobile9_sns_agent" =>$request->mobile9_sns_agent,
                "mobile9_sns_api" =>$request->mobile9_sns_api,
                "mobile9_sns_special" => $request->mobile9_sns_special,
                "min_airtime" => $request->min_airtime,
                "max_airtime" => $request->max_airtime
                ];

                DB::table('airtime_discount')->where(['id' => $master_boi->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Airtime Discounts Changes Saved Successfully'
                ])->setStatusCode(200);

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Hmm,Not Sure You Can Do This'
                ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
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

public function GonAvaAir(Request $request){
    $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
    if (in_array($request->headers->get('origin'), $godlyurl)){
            if(!empty($request->selectedNetwork)){
             $now_get = DB::table('network')->where(['network' => $request->selectedNetwork])->first();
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


 public function TapAirBoy(Request $request){
    $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
    if (in_array($request->headers->get('origin'), $godlyurl)){
        if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
                if($godly_check === 1){
                     if(!empty($request->network)){
                        $network = $request->network;
                        $godly =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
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

 public function AllSpecialPlan(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        })->count();
        if (!empty($request->id)) {
                if($godly_check === 1){
                   $set_g = DB::table('special_plan')->get();
                   $set2g = DB::table('special_plan')->where(['plan_status' => 1])->get();
                   $set3g = DB::table('special_plan')->where(['plan_status' => 0])->get();
                   $fail = DB::table('special_plan')->where(['plan_status' => 2])->get();
                   if($set_g){
                        return response()->json([
                            'status' => 'success',
                            'set' => $set_g,
                            'active' => $set2g,
                            'de' => $set3g,
                            'fail' => $fail
                        ])->setStatusCode(200);
                   }
                   else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Cannot fetch Data'
                        ])->setStatusCode(403);
                   }
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, Something Went Wrong'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Hey, Sign In To Continue'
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

public function GridCable(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        });
        if($godly_check->count() == 1){
            if (!empty($request->id)) {
                DB::table('cable_sel')->update([
                        'dstv' => $request->dstv,
                        'startime' => $request->startime,
                        'gotv' => $request->gotv
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Cable Vending Details Uploaded Successfully'
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Reload Your Browser'
                ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Sign In To Continue'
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
