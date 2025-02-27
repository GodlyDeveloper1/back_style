<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Http;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public  function core()
    {
        $sets = DB::table('settings');
        if ($sets->count() == 1) {
            return $sets->first();
        } else {
            return null;
        }
    }

    public  function  gdev_key()
    {
        $sets = DB::table('gdev_key');
        if ($sets->count() == 1) {
            return $sets->first();
        } else {
            return null;
        }
    }

    public  function  general()
    {
        $sets = DB::table('general');
        if ($sets->count() == 1) {
            return $sets->first();
        } else {
            return null;
        }
    }

    public function feature()
    {
        return  DB::table('feature')->get();
    }


    public  function updateData($data, $tablename, $tableid)
    {
        return  DB::table($tablename)
            ->where($tableid)
            ->update($data);
    }


    public  function generatetoken($req)
    {
        if (DB::table('users')->where('id', $req)->count() == 1) {
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $pin =  mt_rand(1000000, 9999999)
                . mt_rand(1000000, 9999999)
                . $characters[rand(0, strlen($characters) - 1)];
            $secure_key = str_shuffle($pin);
            DB::table('users')->where('id', $req)->update(['godly_key' => $secure_key]);
            return $secure_key;
        } else {
            return null;
        }
    }

    

    public function generateapptoken($key)
    {
        if (DB::table('users')->where('id', $key)->count() == 1) {
            $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $pin =  mt_rand(1000000, 9999999)
                . mt_rand(1000000, 9999999)
                . $characters[rand(0, strlen($characters) - 1)];
            $secure_key = str_shuffle($pin);
            DB::table('users')->where('id', $key)->update(['app_key' => $secure_key]);
            return $secure_key;
        } else {
            return null;
        }
    }
    public function verifyapptoken($key)
    {
        if (DB::table('users')->where('app_key', $key)->count() == 1) {
            $user = DB::table('users')->where('app_key', $key)->first();
            return $user->id;
        } else {
            return null;
        }
    }

    public  function verifytoken($request)
    {
        if (DB::table('users')->where('godly_key', $request)->count() == 1) {
            $user = DB::table('users')->where('godly_key', $request)->first();
            return $user->id;
        } else {
            return null;
        }
    }


    public  function generate_ref($title)
    {
        $code = random_int(100000, 999999);
        $me = random_int(1000, 9999);
        $app_name = env('APP_NAME');
        $ref = "|$app_name|$title|$code|Gccoder-dev-$me";
        return $ref;
    }
    public function purchase_ref($d)
    {
        return uniqid($d);
    }
    public function inserting_data($table, $data)
       {
          return DB::table($table)->insert($data);
        }



    public function system_date()
    {
        return  Carbon::now("Africa/Lagos")->toDateTimeString();
    }

    public function getaccount($username){
        $this_Controller =   new Controller;
        $godly_first = DB::table('users')->where('username', $username);
        if($godly_first->count() == 1){
            $godly_user = DB::table('users')->where('username', $username)->first();
            $setting = DB::table('settings')->first();
            $gdev_key = DB::table('gdev_key')->first();
            if($setting->pay === 1){
                  // creation of 9sb
            if($godly_user->pay == null){
                $headers = [
               'api-key' => '',
               'api-secret' => 'Bearer ',
               'Content-Type' => 'application/json',
               ];
           $data = [
               'email' =>  $godly_user->email,
               'name' => $godly_user->name,
               'phoneNumber' => $godly_user->phone,
               'bankcode' => ['120001'],
               'businessid' => '',
           ];

           $response = Http::withHeaders($headers)
               ->post('https://api.payvessel.com/api/external/request/customerReservedAccount/', $data);
               if ($response->successful()) {
                 $responseData = $response->json();
                 DB::table('user')->where('id', $godly_user->id)->update(['pay' => $responseData['banks'][0]['accountNumber']]);
               }
               }
            }
            if($setting->monnify == 1){
                try{
                $g_monnify = base64_encode("{$gdev_key->mon_app_key}:{$gdev_key->mon_sk_key}");
                if (empty($godly_user->wema) || empty($godly_user->rolex) || empty($godly_user->autofund) || $godly_user->check_fund != 'ACTIVE') {
                    $accessToken = null;
                    $g_response = Http::withHeaders(["Authorization" => "Basic $g_monnify"])->post('https://api.monnify.com/api/v1/auth/login');
                    @file_put_contents('godlymon.json',json_encode($g_response));
                    $accessToken = $g_response['responseBody']['accessToken'] ?? null;
                    if($accessToken){
                        $ref = $this_Controller->generate_ref('MONNIFY');
                        $url = 'https://api.monnify.com/api/v2/bank-transfer/reserved-accounts';
                        $data = [
                            'accountReference' => $ref,
                            'accountName' => $godly_user->username,
                            'currencyCode' => 'NGN',
                            'contractCode' => $godly_key->mon_con_num,
                            'customerEmail' => $godly_user->email,
                            'bvn' => $godly_key->mon_bvn,
                            'customerName' => $godly_user->username,
                            'getAllAvailableBanks' => false,
                            'preferredBanks' => ["50515", "035", "232"],
                        ];
                        $headers = [
                            "Authorization" => "Bearer $accessToken",
                            "Content-Type" => "application/json",
                        ];

                        $response = Http::withHeaders($headers)->post($url, $data);
                        $value = $response->json();
                        file_put_contents('monnify_response.json', json_encode($value));
                        if ($value["requestSuccessful"] ?? false) {
                            $accounts = $value["responseBody"]["accounts"] ?? [];

                            foreach ($accounts as $account) {
                                switch ($account["bankCode"]) {
                                    case "035":
                                        $wema = $account["accountNumber"];
                                        break;

                                    case "50515":
                                        $rolex = $account["accountNumber"];
                                        break;
                                    case "232":
                                        $str = $account["accountNumber"];
                                        break;
                                }
                            }
                            if($godly_user->wema === null){
                                DB::table('users')->where('id', $godly_user->id)->update([
                                    'wema' => $wema
                                ]);
                            }
                            if($godly_user->rolex === null){
                                DB::table('users')->where('id', $godly_user->id)->update([
                                    'rolex' => $rolex
                                ]);
                            }
                            if($godly_user->sterlen === null){
                                DB::table('users')->where('id', $godly_user->id)->update([
                                    'sterlen' => $sterlen
                                ]);
                            }
                        }
                    }
                }
              }
              catch(\Exception $e){
                file_put_contents('godlymon.txt',$e);
              }
            }
        }
    }




    public function convertToHighestUnit($value, $unit, $highestUnit)
    {
        $unit = strtoupper($unit); // Ensure the unit is in uppercase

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
        $unit = strtoupper($unit); // Ensure the unit is in uppercase

        switch ($unit) {
            case 'TB':
                return $value; // Already in TB
            case 'GB':
                return $value / 1024; // Convert GB to TB
            case 'MB':
                return $value / (1024 * 1024); // Convert MB to TB
            default:
                Log::error('Unknown unit in convertToTB: ' . $unit); // Log unknown unit
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

    public function convertToGB($value, $unit)
    {
        $unit = strtoupper($unit); // Ensure the unit is in uppercase

        switch ($unit) {
            case 'TB':
                return $value * 1024; // Convert TB to GB
            case 'GB':
                return $value; // Already in GB
            case 'MB':
                return $value / 1024; // Convert MB to GB
            default:
                Log::error('Unknown unit in convertToGB: ' . $unit); // Log unknown unit
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

    public function convertToMB($value, $unit)
    {
        $unit = strtoupper($unit); // Ensure the unit is in uppercase

        switch ($unit) {
            case 'TB':
                return $value * 1024 * 1024; // Convert TB to MB
            case 'GB':
                return $value * 1024; // Convert GB to MB
            case 'MB':
                return $value; // Already in MB
            default:
                Log::error('Unknown unit in convertToMB: ' . $unit); // Log unknown unit
                throw new Exception('Unknown unit: ' . $unit);
        }
    }

}
