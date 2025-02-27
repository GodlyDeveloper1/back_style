<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GodlyBillBuy extends Controller
{
    public static function Gcoder1($data){
        if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
          $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
          $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
          $api_website = DB::table('web_api')->first();
          $gcoder_api = DB::table('gcoder_api')->first();
          $accessToken = base64_encode($gcoder_api->gcoder1_username.":".$gcoder_api->gcoder1_password);
          $paypload = array(
               'disco' => $bill_plan->gcoder1,
               'meter_number' => $sendRequest->meter_number,
               'meter_type' => strtolower($sendRequest->meter_type),
               'amount' => $sendRequest->amount,
               'bypass' => true,
               'request-id' => $data['transid']);

          $admin_details = [
              'website_url' => $api_website->gcoder_website1,
              'endpoint' => $api_website->gcoder_website1."/api/bill/",
              'accessToken' => $accessToken
          ];
            $response = ApiSending::GcoderApi($admin_details, $paypload);
            if(!empty($response)){
              if($response['status'] == 'success'){
                  if((isset($response['token'])) && !empty($response['token'])){
       DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                  }
                  $plan_status = 'success';
              }else if($response['status'] == 'fail'){
                  $plan_status = 'fail';
              }else if($response['status'] == 'process'){
                  $plan_status = 'process';
              }else{
                  $plan_status = 'process';
              }
             }else{
            $plan_status = null;
             }
            return $plan_status;
              }else{
                  return 'fail';
              }
          }

          public static function Gcoder2($data){
            if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
              $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
              $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
              $api_website = DB::table('web_api')->first();
              $gcoder_api = DB::table('gcoder_api')->first();
              $accessToken = base64_encode($gcoder_api->gcoder1_username.":".$gcoder_api->gcoder1_password);
              $paypload = array(
                   'disco' => $bill_plan->gcoder1,
                   'meter_number' => $sendRequest->meter_number,
                   'meter_type' => strtolower($sendRequest->meter_type),
                   'amount' => $sendRequest->amount,
                   'bypass' => true,
                   'request-id' => $data['transid']);

              $admin_details = [
                  'website_url' => $api_website->gcoder_website1,
                  'endpoint' => $api_website->gcoder_website1."/api/bill/",
                  'accessToken' => $accessToken
              ];
                $response = ApiSending::GcoderApi($admin_details, $paypload);
                if(!empty($response)){
                  if($response['status'] == 'success'){
                      if((isset($response['token'])) && !empty($response['token'])){
           DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                      }
                      $plan_status = 'success';
                  }else if($response['status'] == 'fail'){
                      $plan_status = 'fail';
                  }else if($response['status'] == 'process'){
                      $plan_status = 'process';
                  }else{
                      $plan_status = 'process';
                  }
                 }else{
                $plan_status = null;
                 }
                return $plan_status;
                  }else{
                      return 'fail';
                  }
              }

              public static function Gcoder3($data){
                if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
                  $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
                  $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
                  $api_website = DB::table('web_api')->first();
                  $gcoder_api = DB::table('gcoder_api')->first();
                  $accessToken = base64_encode($gcoder_api->gcoder3_username.":".$gcoder_api->gcoder3_password);
                  $paypload = array(
                       'disco' => $bill_plan->gcoder3,
                       'meter_number' => $sendRequest->meter_number,
                       'meter_type' => strtolower($sendRequest->meter_type),
                       'amount' => $sendRequest->amount,
                       'bypass' => true,
                       'request-id' => $data['transid']);

                  $admin_details = [
                      'website_url' => $api_website->gcoder_website3,
                      'endpoint' => $api_website->gcoder_website3."/api/bill/",
                      'accessToken' => $accessToken
                  ];
                    $response = ApiSending::GcoderApi($admin_details, $paypload);
                    if(!empty($response)){
                      if($response['status'] == 'success'){
                          if((isset($response['token'])) && !empty($response['token'])){
               DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                          }
                          $plan_status = 'success';
                      }else if($response['status'] == 'fail'){
                          $plan_status = 'fail';
                      }else if($response['status'] == 'process'){
                          $plan_status = 'process';
                      }else{
                          $plan_status = 'process';
                      }
                     }else{
                    $plan_status = null;
                     }
                    return $plan_status;
                      }else{
                          return 'fail';
                      }
                  }

                  public static function Gcoder4($data){
                    if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
                      $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
                      $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
                      $api_website = DB::table('web_api')->first();
                      $gcoder_api = DB::table('gcoder_api')->first();
                      $accessToken = base64_encode($gcoder_api->gcoder4_username.":".$gcoder_api->gcoder4_password);
                      $paypload = array(
                           'disco' => $bill_plan->gcoder4,
                           'meter_number' => $sendRequest->meter_number,
                           'meter_type' => strtolower($sendRequest->meter_type),
                           'amount' => $sendRequest->amount,
                           'bypass' => true,
                           'request-id' => $data['transid']);

                      $admin_details = [
                          'website_url' => $api_website->gcoder_website4,
                          'endpoint' => $api_website->gcoder_website4."/api/bill/",
                          'accessToken' => $accessToken
                      ];
                        $response = ApiSending::GcoderApi($admin_details, $paypload);
                        if(!empty($response)){
                          if($response['status'] == 'success'){
                              if((isset($response['token'])) && !empty($response['token'])){
                   DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                              }
                              $plan_status = 'success';
                          }else if($response['status'] == 'fail'){
                              $plan_status = 'fail';
                          }else if($response['status'] == 'process'){
                              $plan_status = 'process';
                          }else{
                              $plan_status = 'process';
                          }
                         }else{
                        $plan_status = null;
                         }
                        return $plan_status;
                          }else{
                              return 'fail';
                          }
                      }

                      public static function Gcoder5($data){
                        if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
                          $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
                          $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
                          $api_website = DB::table('web_api')->first();
                          $gcoder_api = DB::table('gcoder_api')->first();
                          $accessToken = base64_encode($gcoder_api->gcoder5_username.":".$gcoder_api->gcoder5_password);
                          $paypload = array(
                               'disco' => $bill_plan->gcoder5,
                               'meter_number' => $sendRequest->meter_number,
                               'meter_type' => strtolower($sendRequest->meter_type),
                               'amount' => $sendRequest->amount,
                               'bypass' => true,
                               'request-id' => $data['transid']);

                          $admin_details = [
                              'website_url' => $api_website->gcoder_website5,
                              'endpoint' => $api_website->gcoder_website45."/api/bill/",
                              'accessToken' => $accessToken
                          ];
                            $response = ApiSending::GcoderApi($admin_details, $paypload);
                            if(!empty($response)){
                              if($response['status'] == 'success'){
                                  if((isset($response['token'])) && !empty($response['token'])){
                       DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                                  }
                                  $plan_status = 'success';
                              }else if($response['status'] == 'fail'){
                                  $plan_status = 'fail';
                              }else if($response['status'] == 'process'){
                                  $plan_status = 'process';
                              }else{
                                  $plan_status = 'process';
                              }
                             }else{
                            $plan_status = null;
                             }
                            return $plan_status;
                              }else{
                                  return 'fail';
                              }
                          }



    public static function Adex1($data){
        if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
          $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
          $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
          $api_website = DB::table('web_api')->first();
          $adex_api = DB::table('adex_api')->first();
          $accessToken = base64_encode($adex_api->adex1_username.":".$adex_api->adex1_password);
          $paypload = array(
               'disco' => $bill_plan->adex1,
               'meter_number' => $sendRequest->meter_number,
               'meter_type' => strtolower($sendRequest->meter_type),
               'amount' => $sendRequest->amount,
               'bypass' => true,
               'request-id' => $data['transid']);

          $admin_details = [
              'website_url' => $api_website->adex_website1,
              'endpoint' => $api_website->adex_website1."/api/bill/",
              'accessToken' => $accessToken
          ];
            $response = ApiSending::AdexApi($admin_details, $paypload);
            if(!empty($response)){
              if($response['status'] == 'success'){
                  if((isset($response['token'])) && !empty($response['token'])){
       DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                  }
                  $plan_status = 'success';
              }else if($response['status'] == 'fail'){
                  $plan_status = 'fail';
              }else if($response['status'] == 'process'){
                  $plan_status = 'process';
              }else{
                  $plan_status = 'process';
              }
             }else{
            $plan_status = null;
             }
            return $plan_status;
              }else{
                  return 'fail';
              }
          }


          public static function Adex2($data){
            if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
              $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
              $bill_plan = DB::table('bill_plan')->where('plan_id',$data['plan_id'])->first();
              $api_website = DB::table('web_api')->first();
              $adex_api = DB::table('adex_api')->first();
              $accessToken = base64_encode($adex_api->adex2_username.":".$adex_api->adex2_password);
              $paypload = array(
                   'disco' => $bill_plan->adex2,
                   'meter_number' => $sendRequest->meter_number,
                   'meter_type' => strtolower($sendRequest->meter_type),
                   'amount' => $sendRequest->amount,
                   'bypass' => true,
                   'request-id' => $data['transid']);

              $admin_details = [
                  'website_url' => $api_website->adex_website2,
                  'endpoint' => $api_website->adex_website2."/api/bill/",
                  'accessToken' => $accessToken
              ];
                $response = ApiSending::AdexApi($admin_details, $paypload);
                if(!empty($response)){
                  if($response['status'] == 'success'){
                      if((isset($response['token'])) && !empty($response['token'])){
           DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['token']]);
                      }
                      $plan_status = 'success';
                  }else if($response['status'] == 'fail'){
                      $plan_status = 'fail';
                  }else if($response['status'] == 'process'){
                      $plan_status = 'process';
                  }else{
                      $plan_status = 'process';
                  }
                 }else{
                $plan_status = null;
                 }
                return $plan_status;
                  }else{
                      return 'fail';
                  }
              }

              public function Vtpass($data){
                if(DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->count() == 1){
                    $sendRequest = DB::table('bill')->where(['username' => $data['username'], 'transid' => $data['transid']])->first();
                    $bill_plan = DB::table('bill_plan')->where(['plan_id' => $data['plan_id']])->first();
                    $other_api = DB::table('other_api')->first();
                    $system = DB::table('general')->first();

                    $paypload = array(
                        'serviceID' => $bill_plan->vtpass,
                         'billersCode' => $sendRequest->meter_number,
                         'variation_code' => strtolower($sendRequest->meter_type),
                         'phone' => $system->app_phone,
                         'amount' => $sendRequest->amount,
                         'request_id' => Carbon::parse($this->system_date())->formatLocalized("%Y%m%d%H%M%S").'_'.$data['transid']
                        );
                    $endpoints = "https://vtpass.com/api/pay";
                    $headers =  [
                        "Authorization: Basic ".base64_encode($other_api->vtpass_username.":".$other_api->vtpass_password),
                             'Content-Type: application/json'
                   ];
                      $response = ApiSending::OTHERAPI($endpoints, $paypload, $headers);
                      // declare plan status
                      if(!empty($response)){
                        if(isset($response['code'])){
                        if($response['code'] == 000){
                            if((isset($response['purchased_code'])) && !empty($response['purchased_code'])){
                                DB::table('bill')->where(['username' => $sendRequest->username, 'transid' => $sendRequest->transid])->update(['token' => $response['purchased_code']]);
                                           }
                            $plan_status = 'success';
                        }else if($response['response_description'] !=  'TRANSACTION SUCCESSFUL'){
                            $plan_status = 'fail';
                        }else{
                            $plan_status = 'process';
                        }
                    }else{
                        $plan_status = null;
                    }
                 }else{
                      $plan_status = null;
                       }

                      return $plan_status;
                        }else{
                            return 'fail';
                        }
            }
}
