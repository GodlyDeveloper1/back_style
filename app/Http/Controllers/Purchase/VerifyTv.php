<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerifyTv extends Controller
{
    
    public static function Vtpass($data){
        $other_api = DB::table('other_api')->first();
        $cable = DB::table('cable_id')->where('cable_name', $data['cable'])->first();
         if($cable->cable_name == 'STARTIME'){
            $cable_name = 'startimes';
         }else{
            $cable_name = strtolower($cable->cable_name);
         }
         $vtpass_token = base64_encode($other_api->vtpass_username.":".$other_api->vtpass_password);
         $postdata=array(
            'serviceID' => $cable_name,
            'billersCode' => $data['iuc'],
          );
         $ch = curl_init();
         curl_setopt($ch, CURLOPT_URL, "https://vtpass.com/api/merchant-verify");
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postdata));  //Post Fields
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         $headers = [
             'Authorization: Basic '.$vtpass_token.'',
             'Content-Type: application/json',
         ];
         curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
         $request = curl_exec($ch);
         curl_close($ch);
         $response=(json_decode($request, true));
        if(!empty($response)){
            if(!empty($response['content']['Customer_Name'])){
                return $response['content']['Customer_Name'];
            }
        }
    }
}
