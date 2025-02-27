<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Apisending extends Controller
{

    public static function GcoderApi($data,$sending_data){
        try{
            $response = Http::withHeaders([
                "Authorization" => "Basic ".$data['accessToken']
            ])->post($data['website_url']."/api/user");
             }
             catch(\Exception $e){
                return ['status' => 'fail'];
             }

            $decode_g = (json_decode($response,true));
            if(!empty($decode_g)){
                if(isset($decode_g['AccessToken'])){
                 $endpoint = $data['endpoint'];
                $access_token = $decode_g['AccessToken'];
                // Send HTTP POST request
                file_put_contents('wise221',$sending_data);

                $g_response = Http::withHeaders([
                    "Authorization" => "Token $access_token",
                    "Content-Type" => "application/json"
                ])->post($data['endpoint'], $sending_data);
                file_put_contents('wise221',$g_response);

                 return json_decode($g_response,true);



                }
                else{
                    return ['status' => 'fail'];
                }
            }
            else{
                return ['status' => 'fail'];
            }
    }
    public static function AdexApi($data, $sending_data){
         try{
        $response = Http::withHeaders([
            "Authorization" => "Basic ".$data['accessToken']
        ])->post($data['website_url']."/api/user");
         }
         catch(\Exception $e){
            return ['status' => 'fail'];
         }

        $decode_g = (json_decode($response,true));
        if(!empty($decode_g)){
            if(isset($decode_g['AccessToken'])){
             $endpoint = $data['endpoint'];
            $access_token = $decode_g['AccessToken'];
            // Send HTTP POST request
            file_put_contents('wise221',$sending_data);

            $g_response = Http::withHeaders([
                "Authorization" => "Token $access_token",
                "Content-Type" => "application/json"
            ])->post($data['endpoint'], $sending_data);
            file_put_contents('wise221',$g_response);

             return json_decode($g_response,true);



            }
            else{
                return ['status' => 'fail'];
            }
        }
        else{
            return ['status' => 'fail'];
        }
    }



    public static function MSORG($endpoint, $data){
        $response = Http::withHeaders([
            'Authorization' => 'Token ' . $endpoint['token'],
            'Content-Type' => 'application/json',
        ])->post($endpoint['endpoint'], $data);
        return json_decode($response,true);
    }


        public static function VIRUSAPI($endpoint, $data) {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($endpoint['endpoint'], $data);

            $httpcode = $response->status();
            if ($httpcode == 200 || $httpcode == 201) {
                return  json_decode($response,true);
            } else {
                return ['status' => 'fail'];
            }
        }


        public static function OTHERAPI($endpoint, $payload, $headers) {
            $response = Http::withHeaders($headers)
                ->post($endpoint, $payload);
            $httpcode = $response->status();
            file_put_contents('status.txt', $httpcode);
            file_put_contents('message.txt', $response->body());
            return  json_decode($response,true);
        }
}
