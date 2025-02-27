<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\MailController;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class ActionController extends Controller
{

    public function AllSendEmail(Request $request){
        $godlyurl = explode(',', env('GODLY_UDA_KEY'));
        if (!in_array($request->headers->get('origin'), $godlyurl)) {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }
    
        if (empty($request->id)) {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    
        $godly_check = DB::table('users')
            ->where(['status' => 1, 'id' => $this->verifytoken($request->id)])
            ->where('type', 'ADMIN')
            ->count();
    
        if ($godly_check !== 1) {
            return response()->json([
                'status' => 403,
                'message' => 'Sorry, You Can’t Perform This Function'
            ])->setStatusCode(403);
        }
    
        $users = DB::table('users')->where(['status' => 1])->get();
        $mess = is_string($request->message) ? $request->message : json_encode($request->message);
        $imageUrl = null;
    
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/crypto'), $imageName);
            $imagepath = 'uploads/crypto/' . $imageName; // Corrected path
        }
    
        foreach ($users as $user) {
            $email_data = [
                'username' => (string) $user->username,
                'email' => (string) $user->email,
                'message1' => (string) $mess,
                'date' => Carbon::now()->toDateTimeString(),
                'image' => $imagepath,
                'title' => (string) $request->title,
                'sender_mail' => env('MAIL_FROM_ADDRESS'),
                'app_name' => env('APP_NAME'),
                'sender_email' => env('MAIL_FROM_ADDRESS'),
            ];
    
            try {
                MailController::send_mail($email_data, 'emails.notif1');
            } catch (\Exception $e) {
                Log::error('Error sending email to ' . $user->email . ': ' . $e->getMessage());
            }
        }
    
        return response()->json([
            'status' => 200,
            'message' => 'Notification Sent Successfully'
        ]);
    }
    
    //godly_dev
    public function GetSettings(Request $request){
    $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
    if (in_array($request->headers->get('origin'), $godlyurl)){
        if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
               $first = DB::table('a_gco_data')->first();
               $mtn = $first->mtn;
               $airtel =  $first->airtel;
               $glo = $first->glo;
               $mobile9 = $first->mobile9;
               $get_mtn = DB::table('network')->where(['id' => 1])->first();
               $mtn_sme = $get_mtn->network_sme;
               $mtn_cg = $get_mtn->network_cg;
               $mtn_g = $get_mtn->network_g;
               $get_glo = DB::table('network')->where(['id' => 2])->first();
               $glo_sme = $get_glo->network_sme;
               $glo_cg = $get_glo->network_cg;
               $glo_g = $get_glo->network_g;
               $get_airtel = DB::table('network')->where(['id' => 3])->first();
               $airtel_sme = $get_airtel->network_sme;
               $airtel_cg = $get_airtel->network_cg;
               $airtel_g = $get_airtel->network_g;
               $get_mobile9 = DB::table('network')->where(['id' => 4])->first();
               $mobile9_sme = $get_mobile9->network_sme;
               $mobile9_cg = $get_mobile9->network_cg;
               $mobile9_g = $get_mobile9->network_g;
               $first = DB::table('settings')->first();
               $pin = $first->allow_pin;

                $godly_details = [
                    'mtn' => $mtn,
                    'airtel' => $airtel,
                    'glo' => $glo,
                    'mobile9' => $mobile9,
                    'mtn_sme' => $mtn_sme,
                    'mtn_cg' => $mtn_cg,
                    'mtn_g' => $mtn_g,
                    'glo_sme' => $glo_sme,
                    'glo_cg' => $glo_cg,
                    'glo_g' => $glo_g,
                    'airtel_sme' => $airtel_sme,
                    'airtel_cg' => $airtel_cg,
                    'airtel_g' =>  $airtel_g,
                    'mobile9_sme' => $mobile9_sme,
                    'mobile9_cg' => $mobile9_cg,
                    'mobile9_g' => $mobile9_g,
                    'pin' => $pin
                ];

               return response()->json([
                 'status' => 'success',
                 'set' => $godly_details
                ])->setStatusCode(200);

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

     public function GonData(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl) || $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')){
                if(!empty($request->selectedNetwork)){
                 $now_get = DB::table('network')->where(['network' => $request->selectedNetwork])->first();
                 if($now_get){
                     $godly_details = [
                      'sme' => $now_get->network_sme,
                      'cg' => $now_get->network_cg,
                      'g' => $now_get->network_g,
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
     public function KilluaData(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl) || $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')){
            $auth_user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
            if(!empty($request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER'))){
                $auth_user = DB::table('users')->where(['status' => 1, 'id' => $this->verifyapptoken($request->id)])->first();
            }
            if($auth_user){
            if(!empty($request->network))
            {
               if(!empty($request->planType)){
                    $get_oo = DB::table('data_plan')->where(['network' => $request->network, 'plan_type' => $request->planType,'plan_status' => 1 ]);
                    if ($auth_user->type == 'PRO') {
                        $user_type = strtolower($auth_user->type);
                    } else if ($auth_user->type == 'AGENT') {
                        $user_type = strtolower($auth_user->type);
                    } else if ($auth_user->type == 'AWUF') {
                        $user_type = strtolower($auth_user->type);
                    } else if ($auth_user->type == 'API') {
                        $user_type = strtolower($auth_user->type);
                    } else {
                        $user_type = 'special';
                    }
                    if ($get_oo->count() > 0) {
                        foreach ($get_oo->get() as $auth_user => $plan) {
                            $data_plan[] =  ['name' => $plan->plan_name . $plan->plan_size . ' ' . $plan->plan_type . ' = ₦' . number_format($plan->$user_type, 2) . ' ' . $plan->plan_day, 'plan_id' => $plan->plan_id, 'amount' => $plan->$user_type];;
                        }
                    } else {
                        $data_plan = [];
                    }
                    return response()->json([
                        'status' => 'success',
                        'plan' => $data_plan
                    ]);
               }
               else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Get DataPlan'
                ])->setStatusCode(403);
               }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Locate Network'
                ])->setStatusCode(403);
            }
        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Login And Try Again'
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

     public function HunterSetWeb(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('web_api')->first();
                $data = [
                    "gcoder_website1" => $request->gcoder_website1,
                    "gcoder_website2" => $request->gcoder_website2,
                    "gcoder_website3" => $request->gcoder_website3,
                    "gcoder_website4" => $request->gcoder_website4,
                    "gcoder_website5" => $request->gcoder_website5,
                    "adex_website1" => $request->adex_website1,
                    "adex_website2" => $request->adex_website2,
                    "adex_website3" => $request->adex_website3,
                    "adex_website4" => $request->adex_website4,
                    "adex_website5" => $request->adex_website5,
                    "msorg_website1" => $request->msorg_website1,
                    "msorg_website2" => $request->msorg_website2,
                    "msorg_website3" => $request->msorg_website3,
                    "msorg_website4" => $request->msorg_website4,
                    "msorg_website5" => $request->msorg_website5,
                    "virus_website1" => $request->virus_website1,
                    "virus_website2" => $request->virus_website2,
                    "virus_website3" => $request->virus_website3,
                    "virus_website4" => $request->virus_website4,
                    "virus_website5" => $request->virus_website5,
                ];
                DB::table('web_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Web Urls Saved Successfully'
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

    public function MasterG(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('adex_api')->first();
                $data = [
                    "adex1_username" => $request->adex1_username,
                    "adex1_password" => $request->adex1_password,
                    "adex2_username" => $request->adex2_username,
                    "adex2_password" => $request->adex2_password,
                    "adex3_username" => $request->adex3_username,
                    "adex3_password" => $request->adex3_password,
                    "adex4_username" => $request->adex4_username,
                    "adex4_password" => $request->adex4_password,
                    "adex5_username" => $request->adex5_username,
                    "adex5_password" => $request->adex5_password
                ];
                DB::table('adex_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Changes Saved Successfully'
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

    public function GridGodly(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('gcoders_api')->first();
                $data = [
                    "gcoder1_username" => $request->gcoder1_username,
                    "gcoder1_password" => $request->gcoder1_password,
                    "gcoder2_username" => $request->gcoder2_username,
                    "gcoder2_password" => $request->gcoder2_password,
                    "gcoder3_username" => $request->gcoder3_username,
                    "gcoder3_password" => $request->gcoder3_password,
                    "gcoder4_username" => $request->gcoder4_username,
                    "gcoder4_password" => $request->gcoder4_password,
                    "gcoder5_username" => $request->gcoder5_username,
                    "gcoder5_password" => $request->gcoder5_password
                ];
                DB::table('gcoders_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Gcoder Site Intergration Changes Saved Successfully'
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

    public function GridMsorg(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('msorg_api')->first();
                $data = [
                    "msorg1" => $request->msorg1,
                    "msorg2" => $request->msorg2,
                    "msorg3" => $request->msorg3,
                    "msorg4" => $request->msorg4,
                    "msorg5" => $request->msorg5,

                ];
                DB::table('msorg_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Msorg Site Intergration Changes Saved Successfully'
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

    public function GridOther(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('other_api')->first();
                $data = [
                    "simserver" => $request->simserver,
                    "simhosting" => $request->simhosting,
                    "smeplug" => $request->smeplug,
                    "msplug" => $request->msplug,
                    "ogdamns" => $request->ogdamns,
                    "vtpass_username" => $request->vtpass_username,
                    "vtpass_password" => $request->vtpass_password,
                    "hollatag_username" => $request->hollatag_username,
                    "hollatag_password" => $request->hollatag_password,
                    "easy_access" => $request->easy_access,
                    "megasub" => $request->megasub,
                    "megasubcloud" => $request->megasubcloud

                ];
                DB::table('other_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Other Site Intergration Changes Saved Successfully'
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

    public function GridVirus(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('virus_api')->first();
                $data = [
                    "virus1" => $request->virus1,
                    "virus2" => $request->virus2,
                    "virus3" => $request->virus3,
                    "virus4" => $request->virus4,
                    "virus5" => $request->virus5
                ];
                DB::table('virus_api')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Virus Site Intergration Changes Saved Successfully'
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

    public function GridDataSel(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('data_sel')->first();
                $data = [
                    "mtn_sme" => $request->mtn_sme,
                    "airtel_sme" => $request->airtel_sme,
                    "glo_sme" => $request->glo_sme,
                    "mobile9_sme" => $request->mobile9_sme,
                    "mtn_g" => $request->mtn_g,
                    "airtel_g" => $request->airtel_g,
                    "glo_g" => $request->glo_g,
                    "mobile9_g" => $request->mobile9_g,
                    "mtn_cg" => $request->mtn_cg,
                    "airtel_cg" => $request->airtel_cg,
                    "glo_cg" => $request->glo_cg,
                    "mobile9_cg" => $request->mobile9_cg

                ];
                DB::table('data_sel')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Vending Selection Saved Successfully'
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

    public function GridAirtimeSel(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('airtime_sel')->first();
                $data = [
                    "mtn_vtu" => $request->mtn_vtu,
                    "airtel_vtu" => $request->airtel_vtu,
                    "glo_vtu" => $request->glo_vtu,
                    "mobile9_vtu" => $request->mobile9_vtu,
                    "mtn_sns" => $request->mtn_sns,
                    "airtel_sns" => $request->airtel_sns,
                    "glo_sns" => $request->glo_sns,
                    "mobile9_sns" => $request->mobile9_sns,
                ];
                DB::table('airtime_sel')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Airtime Vending Selection Saved Successfully'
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
    public function GridBillSel(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->count();
            if($godly_check === 1){
                $master = DB::table('bill_sel')->first();
                $data = [
                    "bill" => $request->bill
                ];
                DB::table('bill_sel')->where(['id' => $master->id])->update($data);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Bill Vending Selection Saved Successfully'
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

    public function PostSpecial(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                })->count();
                $user = DB::table('users')->where(['status' => 1, 'id' => $this->verifytoken($request->id)])->first();
                if($godly_check === 1){
                    if ($request->plan_status == 'on') {
                        $plan_boy = 0;
                    } else {
                        $plan_boy = 1;
                    }
                    $data = [
                        'network' => $request->network,
                        'plan_type' => $request->plan_type,
                        'plan_name' => $request->plan_name,
                        'plan_size' => $request->plan_size,
                        'plan_day' => $request->plan_day,
                        'amount' => $request->amount,
                        'plan_status' => $plan_boy,
                        'added_by' => $user->username
                    ];
                    DB::table('special_plan')->insert($data);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Special Data Plan Created  Successfully'
                    ])->setStatusCode(200);


                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'You Cannot Perform This Function'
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

    public function DelSpecialPlan(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                })->count();
                if ($godly_check === 1) {
                    $boss_g = $request->godly;
                    file_put_contents('godly.txt', $boss_g);
                    $checkg = DB::table('special_plan')->where('id', $boss_g)->first();

                    if ($checkg) {
                        DB::table('special_plan')->where('id', $boss_g)->delete();

                        return response()->json([
                            'status' => 'success',
                            'message' => 'Data Plan Deleted Successfully'
                        ])->setStatusCode(200);
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Data Plan Not Found, It May Have Been Deleted Already'
                        ])->setStatusCode(403);
                    }
                } else {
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

    public function GetSpecialPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if(!empty($request->id))
            {
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $get_req = $request->input('data.check_gold');
                $see_data_check = DB::table('special_plan')->where(['id' => $get_req])->get();
                return response()->json([
                    'status' => 'success',
                    'plan' => $see_data_check
                ])->setStatusCode(200);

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
                'message' => 'Hmm, Something Went Wrong'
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


    public function EditSpecialPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                $auth_user =  DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                })->first();
                if($godly_check->count() === 1){
                    //find data plan
                    $get_req = $request->input('data.check_gold');
                    if($request->plan_status === 'on'){
                        $plan_g = 0;
                    }
                    else{
                        $plan_g = 1;
                    }
                    $the_plan = DB::table('special_plan')->where(['id' => $get_req])->first();
                    if($the_plan){
                    $data = [
                        'network' => $request->network,
                        'plan_type' => $request->plan_type,
                        'plan_name' => $request->plan_name,
                        'plan_size' => $request->plan_size,
                        'plan_day' => $request->plan_day,
                        'amount' => $request->amount,
                        'added_by' => $auth_user->username,
                        'plan_status' => $plan_g

                       ];
                       DB::table('special_plan')->where(['id' => $the_plan->id])->update($data);
                       return response()->json([
                        'status' => 'success',
                        'message' => 'Special Data Plan Updated Successfully'
                       ])->setStatusCode(200);
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Data Plan Not Found, It May Have Been Deleted Already'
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
                    'message' => 'Hey,Sign In To Continue'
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

    public function UserSpecialPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->count();
            if($godly_check === 1){
                $network = $request->godly;
                $master = DB::table('special_plan')->where(['network' => $network ,'plan_status' => 1])->get();

                if ($master->count() > 0) {
                    foreach ($master as  $plan) {
                        $data_plan[] =  ['name' => $plan->plan_name . $plan->plan_size . ' ' . $plan->plan_type . ' = ₦' . number_format($plan->amount, 2) . ' ' . $plan->plan_day, 'plan_id' => $plan->id, 'amount' => $plan->amount];;
                    }
                } else {
                    $data_plan = [];
                }
                return response()->json([
                    'status' => 'sucess',
                    'set' => $data_plan
                ])->setStatusCode(200);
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
                'message' => 'Invalid Request'
            ])->setStatusCode(403);
        }

    }



    public function BoyGetSpecial(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                if($godly_check->count() === 1){

                    $the_plan = DB::table('special')->get();
                    $second = DB::table('special')->where(['plan_status' => 1])->get();
                    $third = DB::table('special')->where(['plan_status' => 2])->get();
                    $process = DB::table('special')->where(['plan_status' => 0])->get();
                    return response()->json([
                        'status' => 'success',
                        'set' => $the_plan,
                        'de' => $process,
                        'active' => $second,
                        'fail' => $third
                    ])->setStatusCode(200);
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
                    'message' => 'Hey,Sign In To Continue'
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


    public function DeleteSpecialPlan(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                if($godly_check->count() === 1){
                    $id = $request->godly;
                    if(  $find_plan = DB::table('special')->where(['id' => $id])->count() == 1){
                    $find_plan = DB::table('special')->where(['id' => $id])->delete();
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Deleted Suucesfully'
                    ])->setStatusCode(200);
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message'=> 'This Transaction Has been Deleted Already or cannnot be found'
                        ])->SetStatusCode(403);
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
                    'message' => 'Hey,Sign In To Continue'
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

    public function TheOneBuy(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)){
            if(!empty($request->id)){
                $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                    $query->where('type','ADMIN');
                });
                if($godly_check->count() === 1){
                   $the_plan = $request->check_gold;
                   file_put_contents('343.txt',$the_plan);
                   if(DB::table('special')->where(['id' => $the_plan])->count() == 1){
                           $masterboy = DB::table('special')->where('id',$the_plan)->get();
                     return response()->json([
                        'status' => 'success',
                        'set' => $masterboy
                     ])->setStatusCode(200);

                   }
                   else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Hmm, This Dataplan Cannot Be Found'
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
                    'message' => 'Hey,Sign In To Continue'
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

    public function SuccessPlan(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')
                    ->where(['status' => 1, 'id' => $this->verifytoken($request->id), 'role_as' => 1])
                    ->where('type', 'ADMIN');

                if ($godly_check->count() === 1) {
                    $the_plan = $request->check_gold;

                    // Check if the special data plan exists
                    if (DB::table('special')->where('id', $the_plan)->exists()) {
                        // Check if the special data plan has already been approved
                        if (DB::table('special')->where(['id' => $the_plan, 'plan_status' => 1])->exists()) {
                            return response()->json([
                                'status' => 403,
                                'message' => 'Transaction has already been approved.'
                            ])->setStatusCode(403);
                        } else {
                            // Update the plan status to approved

                            // Retrieve the approved plan details
                            $masterboy = DB::table('special')->where('id', $the_plan)->first();

                            // Retrieve user details associated with the plan
                            $user = DB::table('users')->where('username', $masterboy->username)->first();

                            // Retrieve admin details
                            $godly_boss = DB::table('users')
                                ->where(['status' => 1, 'role_as' => 1])
                                ->where('type', 'ADMIN')
                                ->get();
                                 try{
                                    $email_data = [
                                        'user1' => $user->username,
                                        'network' => $masterboy->network,
                                        'plan_name' => $masterboy->plan_name,
                                        'plan_day' => $masterboy->plan_day,
                                        'plan_phone' => $masterboy->plan_phone,
                                        'amount' => $masterboy->amount,
                                        'email' => $user->email,
                                        'username' => $user->username,
                                        'title' => 'Special Data Plan Purchase Approved',
                                        'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                        'app_name' => env('APP_NAME'),
                                        'sender_email' => env('MAIL_FROM_ADDRESS')
                                    ];
                                    MailController::send_mail($email_data, 'emails.max');
                                }
                                catch(Exception $e){
                                   file_put_contents('olu.txt',$e);
                                }
                                try{
                                // Send email notifications to admin
                                foreach ($godly_boss as $GODLYBOSS) {
                                    $email_data = [
                                        'user1' => $GODLYBOSS->username,
                                        'email' => $GODLYBOSS->email,
                                        'user1' => $masterboy->username,
                                        'network' => $masterboy->network,
                                        'plan_name' => $masterboy->plan_name,
                                        'plan_day' => $masterboy->plan_day,
                                        'oldbal' => $masterboy->oldbal,
                                        'newbal' => $masterboy->newbal,
                                        'plan_phone' => $masterboy->plan_phone,
                                        'amount' => $masterboy->amount,
                                        'username' => $masterboy->username,
                                        'title' => 'Special Data Plan Purchase Approved By ' . $GODLYBOSS->username,
                                        'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                        'app_name' => env('APP_NAME'),
                                        'sender_email' => env('MAIL_FROM_ADDRESS')
                                    ];
                                    MailController::send_mail($email_data, 'emails.maxadmin');
                                }
                            }
                                catch(Exception $e){
                                    file_put_contents('olu.txt',$e);
                                }
                                DB::table('special')->where('id', $the_plan)->update([
                                    'plan_status' => 1,
                                ]);
                                $message = "You Have Successfully Sent " . $masterboy->plan_name . " Data Of " . $masterboy->network . " To " . $masterboy->plan_phone;
                                DB::table('message')->where(['username' => $user->username, 'transid' => $masterboy->trans_id])->update(['plan_status' => 1, 'message' => $message]);

                            return response()->json([
                                'status' => 'success',
                                'message' => 'Special Data Transaction Approved Successfully'
                            ])->setStatusCode(200);
                        }
                    } else {
                        return response()->json([
                            'status' => 403,
                            'message' => 'Transaction not found.'
                        ])->setStatusCode(403);
                    }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Unauthorized access.'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Please sign in to continue.'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid request.'
            ])->setStatusCode(403);
        }
    }

    public function FailPlan(Request $request)
    {
        $allowed_origins = explode(',', env('GODLY_UDA_KEY'));

        if (!in_array($request->headers->get('origin'), $allowed_origins)) {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid request.'
            ])->setStatusCode(403);
        }

        if (empty($request->id)) {
            return response()->json([
                'status' => 403,
                'message' => 'Please sign in to continue.'
            ])->setStatusCode(403);
        }

        $userId = $this->verifytoken($request->id);
        $adminCheck = DB::table('users')
            ->where([
                'status' => 1,
                'id' => $userId,
                'role_as' => 1,
                'type' => 'ADMIN'
            ])
            ->count();

        if ($adminCheck !== 1) {
            return response()->json([
                'status' => 403,
                'message' => 'Unauthorized access.'
            ])->setStatusCode(403);
        }

        $planId = $request->check_gold;
        $specialPlan = DB::table('special')->where('id', $planId)->first();

        if (!$specialPlan) {
            return response()->json([
                'status' => 403,
                'message' => 'Transaction not found.'
            ])->setStatusCode(403);
        }

        if ($specialPlan->plan_status == 2) {
            return response()->json([
                'status' => 403,
                'message' => 'Transaction has already been failed.'
            ])->setStatusCode(403);
        }

        $user = DB::table('users')->where('username', $specialPlan->username)->first();
        $admins = DB::table('users')
            ->where([
                'status' => 1,
                'role_as' => 1,
                'type' => 'ADMIN'
            ])
            ->get();

        try {
            $emailData = [
                'user1' => $user->username,
                 'username' => $user->username,
                'network' => $specialPlan->network,
                'plan_name' => $specialPlan->plan_name,
                'plan_day' => $specialPlan->plan_day,
                'plan_phone' => $specialPlan->plan_phone,
                'amount' => $specialPlan->amount,
                'email' => $user->email,
                'title' => 'Special Data Plan Purchase Failed',
                'sender_mail' => env('MAIL_FROM_ADDRESS'),
                'app_name' => env('APP_NAME')
            ];
            MailController::send_mail($emailData, 'emails.xam');
        } catch (Exception $e) {
            file_put_contents('file.txt', $e);
        }

        try {
            foreach ($admins as $admin) {
                $emailData = [
                    'user1' => $admin->username,
                    'email' => $admin->email,
                    'network' => $specialPlan->network,
                    'plan_name' => $specialPlan->plan_name,
                    'plan_day' => $specialPlan->plan_day,
                    'oldbal' => $specialPlan->oldbal,
                    'newbal' => $specialPlan->newbal,
                    'plan_phone' => $specialPlan->plan_phone,
                    'amount' => $specialPlan->amount,
                    'username' => $specialPlan->username,
                    'title' => 'Special Data Plan Purchase Failed By ' . $admin->username,
                    'sender_mail' => env('MAIL_FROM_ADDRESS'),
                    'app_name' => env('APP_NAME')
                ];
                MailController::send_mail($emailData, 'emails.xamadmin');
            }
        } catch (Exception $e) {
            file_put_contents('olu.txt', $e->getMessage());
        }

        DB::table('special')->where('id', $planId)->update(['plan_status' => 2]);

        $newBalance = $user->bal + $specialPlan->amount;
        DB::table('users')->where('username', $user->username)->update(['bal' => $newBalance]);
        $message = "Transaction Failed, " . $specialPlan->plan_name . " Data Of " . $specialPlan->network . " To " . $specialPlan->plan_phone;
        DB::table('message')->where(['username' => $user->username, 'transid' => $specialPlan->trans_id])->update(['plan_status' => 2, 'message' => $message]);

        return response()->json([
            'status' => 'success',
            'message' => 'Special Data Transaction Failed Successfully'
        ])->setStatusCode(200);
    }





    public function UserDataBuy(Request $request)
    {
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            if (!empty($request->id)) {
                $godly_check = DB::table('users')->where(['id' => $this->verifytoken($request->id), 'status' => 1]);
                if ($godly_check->count() === 1) {
                    $user = $godly_check->first();
                    $g = DB::table('gdev_key')->first();
                    $specialData = DB::table('special')
                    ->where('username', $user->username)
                    ->where('plan_status', 1)
                    ->whereDate('plan_date', Carbon::today("Africa/Lagos"))
                    ->get();

                        $dataData = DB::table('data')
                            ->where('username', $user->username)
                            ->where('plan_status', 1)
                            ->whereDate('plan_date', Carbon::today("Africa/Lagos"))
                            ->get();

                        // Merge the two collections
                        $userData = $specialData->merge($dataData);


                    // Determine the highest unit
                    $highestUnit = 'MB';
                    foreach ($userData as $data) {
                        Log::info("Checking plan_name: " . $data->plan_name);
                        preg_match('/([\d.]+)([A-Za-z]+)/', $data->plan_name, $matches);
                        if ($matches) {
                            $value = floatval($matches[1]);
                            $unit = strtoupper($matches[2]);
                            Log::info("Found value: $value and unit: $unit in plan_name: {$data->plan_name}");
                            if ($unit === 'TB') {
                                $highestUnit = 'TB';
                                break;
                            } elseif ($unit === 'GB' && $highestUnit !== 'TB') {
                                $highestUnit = 'GB';
                            }
                        } else {
                            Log::warning("Regex did not match for plan_name: " . $data->plan_name);
                        }
                    }

                    Log::info("Highest unit determined: $highestUnit");

                    $totalInHighestUnit = 0;

                    foreach ($userData as $data) {
                        preg_match('/([\d.]+)([A-Za-z]+)/', $data->plan_name, $matches);
                        if ($matches) {
                            $value = floatval($matches[1]);
                            $unit = strtoupper($matches[2]);
                            $convertedValue = $this->convertToHighestUnit($value, $unit, $highestUnit);
                            Log::info("Converting $value $unit to $highestUnit: $convertedValue");
                            $totalInHighestUnit += $convertedValue;
                        } else {
                            Log::warning("Regex did not match for plan_name: " . $data->plan_name);
                        }
                    }

                    $totalReadable = round($totalInHighestUnit, 2) . ' ' . $highestUnit;

                    return response()->json([
                        'status' => 200,
                        'all_data_bought' => $totalReadable,
                        'message' => $g->message
                    ]);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Reload Your Browser.'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'message' => 'Reload Your Browser',
                    'status' => 403
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Invalid request.'
            ])->setStatusCode(403);
        }
    }

    public function convertToHighestUnit($value, $unit, $highestUnit)
    {
        Log::info("Converting $value $unit to $highestUnit");

        switch ($highestUnit) {
            case 'TB':
                return $this->convertToTB($value, $unit);
            case 'GB':
                return $this->convertToGB($value, $unit);
            case 'MB':
            default:
                return $this->convertToMB($value, $unit);
        }
    }

    public function convertToTB($value, $unit)
    {
        Log::info("convertToTB: $value $unit");

        switch (strtoupper($unit)) {
            case 'TB':
                return $value;
            case 'GB':
                return $value / 1024;
            case 'MB':
                return $value / (1024 * 1024);
            default:
                Log::error('Unknown unit in convertToTB: ' . $unit);
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

    public function convertToGB($value, $unit)
    {
        Log::info("convertToGB: $value $unit");

        switch (strtoupper($unit)) {
            case 'TB':
                return $value * 1024;
            case 'GB':
                return $value;
            case 'MB':
                return $value / 1024;
            default:
                Log::error('Unknown unit in convertToGB: ' . $unit);
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

    public function convertToMB($value, $unit)
    {
        Log::info("convertToMB: $value $unit");

        switch (strtoupper($unit)) {
            case 'TB':
                return $value * 1024 * 1024;
            case 'GB':
                return $value * 1024;
            case 'MB':
                return $value;
            default:
                Log::error('Unknown unit in convertToMB: ' . $unit);
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

    public function PasswordChange(Request $request){
        $explode_url = explode(',', env('GODLY_UDA_KEY'));
        if (in_array($request->headers->get('origin'), $explode_url)) {
            $godly_check = DB::table('users')->where(['id' => $this->verifytoken($request->id), 'status' => 1]);
            if ($godly_check->count() === 1) {
                $user = $godly_check->first();
                if($user){

                        $otp = random_int(100000, 999999);
                        $user->otp = $otp;
                        $data = [
                           'otp' => $otp,
                        ];
                       $tableid = [
                           'username' => $user->username
                       ];
                       $this->updateData($data, 'users', $tableid);
                       try{

                       $email_data = [
                           'name' => $user->name,
                           'email' => $user->email,
                           'username' => $user->username,
                           'title' => 'Pin Reset OTP.',
                           'sender_mail' => env('MAIL_FROM_ADDRESS'),
                           'app_name' => env('APP_NAME'),
                           'otp' => $otp
                       ];
                       MailController::send_mail($email_data, 'emails.resetpin');
                    }
                    catch(Exception $e){
                        file_put_contents('godlyU.txt', $e);
                    }


                       return response()->json([
                        'status' => 'success',
                        'message' => 'Password Change O.T.P Sent Successfully'
                        ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'message' => 'Soory But You Cannot Perform This Function',
                        'status' => 403
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'message' => 'Reload Your Browser',
                    'status' => 403
                ])->setStatusCode(403);
            }

        }
        else{
            return response()->json([
                'status' => 403,
                'message' => 'Invalid request.'
            ])->setStatusCode(403);
        }
    }


    public function ResetPin(Request $request){
        $godlyurl = explode(',',(env('GODLY_UDA_KEY')));
        if (in_array($request->headers->get('origin'), $godlyurl)){
            $godly_ot = $request->otp;
            $auth_pin =$request->pin;
            $confirm_g = $request->newpin;
            $godly_check = DB::table('users')->where(['otp' => $godly_ot])->first();
            if($godly_check){
                 if($request->pin != $request->newpin)
                 {
                    return response()->json([
                        'status' => 403,
                        'message' => 'Pin Confirmation Mismatch.'
                    ])->setStatusCode(403);
                 }
                 else{
                    DB::table('users')->where(['otp' => $godly_ot])->update([
                        'pin' => $auth_pin,
                        'otp' => null
                    ]);
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Pin Changed Successfully'
                    ])->setStatusCode(200);
                 }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Incorrect or invalid OTP. OTP must be correct before pin change.'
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
