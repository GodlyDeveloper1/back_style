<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;




class MeterSend extends Controller
{

    public function Gcoder1($data){
    $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();
    $api_website = DB::table('web_api')->first();
    $url = $api_website->gcoder_website1 . "/api/bill/validate";
    $params = [
        'meter_type' => $data['meter_type'],
        'meter_number' => $data['meter_number'],
        'disco' => $bill_plan->gcoder1,
    ];
    $response = Http::withHeaders([
        'User-Agent' => 'Gcoder',
    ])->post($url, $params);

    $responseData = $response->json();
    if ($response->successful() && !empty($responseData['name'])) {
        return $responseData['name'];
    }
    return null;
  }

  public function Gcoder2($data){
      $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();
      $api_website = DB::table('web_api')->first();
      $url = $api_website->gcoder_website2 . "/api/bill/validate";
      $queryParams = [
          'meter_type' => $data['meter_type'],
          'meter_number' => $data['meter_number'],
          'disco' => $bill_plan->gcoder2,
      ];
      $response = Http::get($url, $queryParams);
      $responseData = $response->json();
      if (!empty($responseData['name'])) {
          return $responseData['name'];
      }
      return null;
  }

  public function Gcoder3($data){
    $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();
    $api_website = DB::table('web_api')->first();
    $url = $api_website->gcoder_website3 . "/api/bill/validate";
    $queryParams = [
        'meter_type' => $data['meter_type'],
        'meter_number' => $data['meter_number'],
        'disco' => $bill_plan->gcoder3,
    ];
    $response = Http::get($url, $queryParams);
    $responseData = $response->json();
    if (!empty($responseData['name'])) {
        return $responseData['name'];
    }
    return null;
}

public function Gcoder4($data){
    $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();
    $api_website = DB::table('web_api')->first();
    $url = $api_website->gcoder_website4 . "/api/bill/validate";
    $queryParams = [
        'meter_type' => $data['meter_type'],
        'meter_number' => $data['meter_number'],
        'disco' => $bill_plan->gcoder4,
    ];
    $response = Http::get($url, $queryParams);
    $responseData = $response->json();
    if (!empty($responseData['name'])) {
        return $responseData['name'];
    }
    return null;
}

public function Gcoder5($data){
    $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();
    $api_website = DB::table('web_api')->first();
    $url = $api_website->gcoder_website5 . "/api/bill/validate";
    $queryParams = [
        'meter_type' => $data['meter_type'],
        'meter_number' => $data['meter_number'],
        'disco' => $bill_plan->gcoder5,
    ];
    $response = Http::get($url, $queryParams);
    $responseData = $response->json();
    if (!empty($responseData['name'])) {
        return $responseData['name'];
    }
    return null;
}





public static function Adex1($data)
{
      // Retrieve the bill plan
      $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();

      // Retrieve the API website information
      $api_website = DB::table('web_api')->first();

      // Construct the API URL with query parameters
      $url = $api_website->adex_website1 . "/api/bill/bill-validation";

      // Set up the query parameters
      $queryParams = [
          'meter_type' => $data['meter_type'],
          'meter_number' => $data['meter_number'],
          'disco' => $bill_plan->adex1,
      ];

      // Make the GET request with the custom user agent
      $response = Http::withHeaders([
          'User-Agent' => 'gcoder',
      ])->get($url, $queryParams);

      // Decode the JSON response
      $responseData = $response->json();

      // Check if the response contains a 'name' and return it
      if ($response->successful() && !empty($responseData['name'])) {
          return $responseData['name'];
      }

      // Optionally, you can handle errors here or return a default value
      return null;
}
public static function Adex2($data)
{
    // Retrieve the bill plan
    $bill_plan = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();

    // Retrieve the API website information
    $api_website = DB::table('web_api')->first();

    // Construct the API URL
    $url = $api_website->adex_website2 . "/api/bill/bill-validation";

    // Set up the parameters for the request
    $params = [
        'meter_type' => $data['meter_type'],
        'meter_number' => $data['meter_number'],
        'disco' => $bill_plan->adex2,
    ];

    // Make the POST request with the custom user agent
    $response = Http::withHeaders([
        'User-Agent' => 'Gcoder',
    ])->get($url, $params);

    // Decode the JSON response
    $responseData = $response->json();

    // Check if the response contains a 'name' and return it
    if (!empty($responseData['name'])) {
        return $responseData['name'];
    }

    // Optionally, you can handle errors here or return a default value
    return null;
}



public static function Vtpass($data)
{
    // Retrieve API credentials and bill plan information
    $other_api = DB::table('other_api')->first();
    $bill = DB::table('bill_plan')->where('plan_id', $data['disco'])->first();

    // Encode the Vtpass username and password for Basic Auth
    $vtpass_token = base64_encode($other_api->vtpass_username . ":" . $other_api->vtpass_password);

    // Set up the POST data
    $postdata = [
        'serviceID' => $bill->vtpass,
        'billersCode' => $data['meter_number'],
        'type' => $data['meter_type'],
    ];

    // Make the POST request with the required headers
    $response = Http::withHeaders([
        'Authorization' => 'Basic ' . $vtpass_token,
        'Content-Type' => 'application/json',
    ])->post("https://vtpass.com/api/merchant-verify", $postdata);

    // Decode the JSON response
    $responseData = $response->json();

    // Check if the response contains the 'Customer_Name' and return it
    if (!empty($responseData['content']['Customer_Name'])) {
        return $responseData['content']['Customer_Name'];
    }

    // Optionally, you can handle errors here or return a default value
    return null;
}

}
