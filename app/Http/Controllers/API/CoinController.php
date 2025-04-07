<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\MailController;

class CoinController extends Controller
{
  public function  GetCoinRate(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                $naira = $request->naira;
                $set = DB::table('settings')->first();
                $amount = ($naira / $set->coin_rate) * 1;
                return response()->json([
                    'status' => 'success',
                    'set' => $amount
                ])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }
  }
  public function  GetNairaRate(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                $naira = $request->naira1;
                $set = DB::table('settings')->first();
                $amount = ($naira * $set->coin_rate) / 1;
                return response()->json([
                    'status' => 'success',
                    'set' => $amount
                ])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }
  }
  public function  Rate(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                $naira = $request->naira;
                $set = DB::table('settings')->first();
                $amount = $set->coin_rate;
                $charge = $set->coin_charge;
                return response()->json([
                    'status' => 'success',
                    'rate' => $amount,
                    'Charge' => $charge
                ])->setStatusCode(200);

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }


  }



  public function  ConvertToCoin(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url) ||  $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')
            ->where('status', 1)
            ->where('id', $this->verifytoken($request->id))
            ->orWhere(function ($query) use ($request) {
                $query->where('status', 1)
                      ->where('id', $this->verifyapptoken($request->id));
            });
            if($godly_check->count() == 1){
                $user =  $godly_check->first();
                $naira = $request->naira;
                $coin = $request->coin;
                $set = DB::table('settings')->first();
                $charge = $set->coin_charge;

                $cal_bal = $naira + $charge;
                if(is_numeric($user->bal)){
                 if($user->bal >= $cal_bal ){
                    $transid = $this->purchase_ref('EX2COIN_');
                    if(DB::table('message')->where(['transid' => $transid])->exists()){
                        return response()->json([
                            'status' => 403,
                            'message' => 'Duplicate Transaction.'
                        ])->setStatusCode(403);
                    }
                $old_bal = $user->bal;
                $real = $user->bal - $cal_bal;
                $fui = $user->coin_bal;
                $first =  ($naira / $set->coin_rate) * 1;

                $get_coin =  $first + $fui;

                DB::beginTransaction();
                $user = DB::table('users')->where(['status' => 1 , 'id' => $user->id])->lockForUpdate()->first();
                DB::table('users')->where('id',$user->id)->update(['bal' => $real]);
                DB::table('users')->where('id',$user->id)->update(['coin_bal' => $get_coin]);
                DB::commit();
                DB::table('notif')->insert([
                    'username' => $user->username,
                    'message' => $first . ' ' . env('COIN_NAME') . ' Has Been Credited To Your ' . env('COIN_NAME') . ' wallet',
                    'date' => $this->system_date()
                ]);
                DB::table('message')->insert([
                    'email' => $user->email,
                    'username' => $user->username,
                    'amount' => $cal_bal,
                    'message' => $first . ' ' . env('COIN_NAME') . ' Has Been Credited To Your ' . env('COIN_NAME') . ' wallet',
                    'oldbal' => $old_bal,
                    'newbal' => $real,
                    'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                    'plan_status' => 1,
                    'transid' => $transid,
                    'role' => 'naira2coin'
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => $first . ' ' . env('COIN_NAME') . ' Has Been Credited To Your ' . env('COIN_NAME') . ' wallet'
                ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Insufficient Naira Wallet Balance'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Invalid Naira Wallet Balance'
                ])->setStatusCode(403);
            }

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);;
       }


  }


  public function  ConvertToNaira(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url) || $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')
            ->where('status', 1)
            ->where('id', $this->verifytoken($request->id))
            ->orWhere(function ($query) use ($request) {
                $query->where('status', 1)
                      ->where('id', $this->verifyapptoken($request->id));
            });
            if($godly_check->count() === 1){
                $user = $godly_check->first();
                $naira = $request->naira;
                $coin = $request->coin;
                $set = DB::table('settings')->first();
                $charge = $set->coin_charge;
                //first convert charge  to coin
                $first_charge =  ($charge / $set->coin_rate) * 1;

                $cal_bal = $coin + $first_charge;
                if(is_numeric($user->coin_bal)){
                 if($user->coin_bal >= $cal_bal ){
                    $transid = $this->purchase_ref('EX2NAIRA_');
                    if(DB::table('message')->where(['transid' => $transid])->exists()){
                        return response()->json([
                            'status' => 403,
                            'message' => 'Duplicate Transaction.'
                        ])->setStatusCode(403);
                    }

                    $old_bal = $user->coin_bal;
                $real = $user->coin_bal - $cal_bal;
                $fui = $user->bal;
                $first =  ($coin * $set->coin_rate) / 1;

                $get_coin =  $first + $fui;
                DB::beginTransaction();
                $user = DB::table('users')->where(['status' => 1 , 'id' => $user->id])->lockForUpdate()->first();
                DB::table('users')->where('id',$user->id)->update(['coin_bal' => $real]);
                DB::table('users')->where('id',$user->id)->update(['bal' => $get_coin]);
                DB::commit();
                DB::table('notif')->insert([
                    'username' => $user->username,
                    'message' => $first . ' Naira Has Been Credited To Your Naira wallet',
                    'date' => $this->system_date()
                ]);
                DB::table('message')->insert([
                    'email' => $user->email,
                    'username' => $user->username,
                    'amount' => $first,
                    'message' => $first . ' Naira Has Been Credited To Your Naira wallet',
                    'oldbal' => $user->coin_bal,
                    'newbal' => $real,
                    'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                    'plan_status' => 1,
                    'transid' => $transid,
                    'role' => 'coin2naira'
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => $first . ' Naira Has Been Credited To Your Naira wallet'
                ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Insufficient ' . env('COIN_NAME') . '  Wallet Balance'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Invalid ' . env('COIN_NAME') . '  Wallet Balance'
                ])->setStatusCode(403);
            }

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
       }


  }

  public function FindUser(Request $request){
    // Get the allowed origins from environment variables
    $allowed_origins = explode(',', env('GODLY_UDA_KEY'));

    // Check if the request origin is in the allowed origins list
    if (in_array($request->headers->get('origin'), $allowed_origins)) {

        // Check if the request contains a valid ID
        if(!empty($request->id)){
            // Verify the token and check if the user with the given ID exists and is active
            $user_id = $this->verifytoken($request->id);
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $user_id]);

            // If the user exists, proceed with the search
            if($godly_check->count() === 1){
                // Extract search query from the request
                $search_query = $request->input('search', '');

                $users = DB::table('users')
                ->where('status', 1)
                ->where(function ($query) use ($search_query) {
                    $query->where('email', 'LIKE', "%{$search_query}%")
                          ->orWhere('name', 'LIKE', "%{$search_query}%")
                          ->orWhere('username', 'LIKE', "%{$search_query}%");
                })
                ->select('id', 'name', 'username') // Only select necessary fields
                ->get();
     

                // Return the found users
                return response()->json([
                    'status' => 200,
                    'message' => 'Users found',
                    'users' => $users
                ]);
            } else {
                // If the user is not found, return an error response
                return response()->json([
                    'status' => 403,
                    'message' => 'Try Again Later'
                ])->setStatusCode(403);
            }
        } else {
            // If the ID is missing in the request, return an error response
            return response()->json([
                'status' => 403,
                'message' => 'Hey, Refresh Page To Continue'
            ])->setStatusCode(403);
        }
    } else {
        // If the request origin is not allowed, return an error response
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function TransferCoin(Request $request)
{
    $allowed_origins = explode(',', env('GODLY_UDA_KEY'));

    // Check if the request origin is in the allowed origins list
    if (in_array($request->headers->get('origin'), $allowed_origins) || $request->header('Authorization') == 'Bearer ' . env('GODLY_STAR_X_HEADER')) {
       if (!empty($request->id)) {
        if(isset($request->pin)){
            $user = DB::table('users')->where(['id' => $this->verifyapptoken($request->id)])->first();
            if ($request->pin != $user->pin) {
               return response()->json([
                   'status' => 403,
                   'message' => 'Invalid Transaction Pin'
               ])->setStatusCode(403);
            }
          }

          $sender = DB::table('users')
            ->where(function ($query) use ($request) {
                $query->where('status', 1)
                    ->where('id', $this->verifytoken($request->id))
                    ->orWhere(function ($query) use ($request) {
                        $query->where('status', 1)
                                ->where('id', $this->verifyapptoken($request->id));
                    });
            })
            ->lockForUpdate() // 🔒 Prevents multiple transactions from modifying the same row
            ->first();
            if($sender){

           $receiver_username = $request->receiverUsername;
    
           $amount = $request->amount;
           $set = DB::table('settings')->first();
   
                if ($amount > $set->least) {
                    $receiver = DB::table('users')->where(['status' => 1, 'username' => $receiver_username])->lockForUpdate()->first();
                         if ($receiver) {
                                  if ($sender->username === $receiver->username) {
                                        return response()->json([
                                            'status' => 403,
                                            'message' => 'Transfer To Yourself Is Not Allowed.'
                                        ])->setStatusCode(403);
                                    }
                                    else{
                                              if (is_numeric($sender->coin_bal)) {
                                                          if(is_numeric($request->amount)){
                                                                $transid = $this->purchase_ref('TRANSFER_');
                                                                if(DB::table('transfer')->where(['transid' => $transid])->exists()){
                                                                    return response()->json([
                                                                        'status' => 403,
                                                                        'message' => 'Duplicate Transaction.'
                                                                    ])->setStatusCode(403);
                                                                }
                                                                else{
                                                                        $set = DB::table('settings')->first();
                                                                        $fake_charge = $set->coin_charge;
                                                                        //covert charge to coin
                                                                        $charge = ($fake_charge / $set->coin_rate) * 1;
                                                                        $total = $amount + $charge;
                                                                        if ($sender->coin_bal < $total) {
                                                                            return response()->json([
                                                                                'status' => 403,
                                                                                'message' => 'Insufficient ' . env('COIN_NAME') . ' Balance '
                                                                            ])->setStatusCode(403);
                                                                        }
                                                                        DB::table('transfer')->insert([
                                                                            'amount' => $amount,
                                                                            'sender' => $sender->username,
                                                                            'reciever' => $receiver->username,
                                                                            'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                                                                            'sender_old_bal' => number_format($sender->coin_bal,2),
                                                                            'sender_new_bal' => number_format($sender->coin_bal - $total,2),
                                                                            'reciever_old_bal' => number_format($receiver->coin_bal, 2),
                                                                            'reciever_new_bal' => number_format($receiver->coin_bal + $amount, 2),
                                                                            'transid' => $transid,
                                                                    
                                                                        ]);
                                                                    
                                                                        // Update balances
                                                                        
                                                                        DB::table('users')->where('id', $receiver->id)->update(['coin_bal' => $receiver->coin_bal + $amount]);
                                                                        DB::table('notif')->insert([
                                                                            'username' => $receiver->username,
                                                                            'message' => $sender->username . ' just sent you ' . $amount . ' ' . env('COIN_NAME') . '. It has been credited in your ' . env('COIN_NAME') . ' wallet.',
                                                                            'date' => $this->system_date()
                                                                        ]);
                                                                    
                                                                        DB::table('users')->where('id', $sender->id)->lockForUpdate()->update(['coin_bal' => $sender->coin_bal - $total]);
                                                                        DB::commit();
                                                                        DB::table('notif')->insert([
                                                                            'username' => $sender->username,
                                                                            'message' => 'You just sent ' . $receiver_username . ' ' . $amount . ' ' . env('COIN_NAME') . '. Your ' . env('COIN_NAME') . ' wallet has been debited successfully.',
                                                                            'date' => $this->system_date()
                                                                        ]);
                                                                    
                                                                    
                                                                    
                                                                    
                                                                        // Notify sender
                                                                        $email_data = [
                                                                            'checkuser' => $receiver->username,
                                                                            'user1' => $sender->username,
                                                                            'amount' => $amount,
                                                                            'email' => $sender->email,
                                                                            'username' => $sender->username,
                                                                            'coinName' => env('COIN_NAME'),
                                                                            'title' => 'Transfer Successful',
                                                                            'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                                                            'app_name' => env('APP_NAME'),
                                                                            'sender_email' => env('MAIL_FROM_ADDRESS')
                                                                        ];
                                                                    
                                                                        try {
                                                                            MailController::send_mail($email_data, 'emails.success');
                                                                        } catch (\Exception $e) {
                                                                            file_put_contents('check.txt', $e);
                                                                        }
                                                                    
                                                                        // Notify receiver
                                                                        $email_data = [
                                                                            'checkuser' => $sender->username,
                                                                            'user1' => $receiver->username,
                                                                            'amount' => $amount,
                                                                            'email' => $receiver->email,
                                                                            'username' => $receiver->username,
                                                                            'coinName' => env('COIN_NAME'),
                                                                            'title' => 'Transaction Notification',
                                                                            'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                                                            'app_name' => env('APP_NAME'),
                                                                            'sender_email' => env('MAIL_FROM_ADDRESS')
                                                                        ];
                                                                    
                                                                        try {
                                                                            MailController::send_mail($email_data, 'emails.transnotif');
                                                                        } catch (\Exception $e) {
                                                                            file_put_contents('check.txt', $e);
                                                                        }
                                                                    
                                                                        return response()->json([
                                                                            'status' => 'success',
                                                                        'transid' => $transid,
                                                                            'message' => $amount . ' ' . env('COIN_NAME') . ' is on its way to ' . $receiver_username
                                                                        ])->setStatusCode(200);
                                                                }
                                                           
                                                          }
                                                          else{
                                                            return response()->json([
                                                                'status' => 403,
                                                                'message' => 'Amount Is Not Numeric'
                                                            ])->setStatusCode(403);
                                                          }
                                                  
                                                      
                                                  
                                                }
                                                else{
                                                    return response()->json([
                                                        'status' => 403,
                                                        'message' => 'Invalid ' . env('COIN_NAME') . ' Balance '
                                                    ])->setStatusCode(403);
                                                }

                                    }

                            
                        }
                        else{
                            return response()->json([
                                'status' => 403,
                                'message' => $receiver_username . ' is not eligible to receive ' . env('COIN_NAME')
                            ])->setStatusCode(403);
                        }
            
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'Enter an amount greater than or equal to 0.01'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                                'status' => 403,
                                'message' => 'Reload Your Broswer'
              ])->setStatusCode(403);
            }

           
        }



   

          



      
           

    
    

    
    
    
       

    
    //     $transid = $this->purchase_ref('TRANSFER_');
    //     if(DB::table('transfer')->where(['transid' => $transid])->exists()){
    //         return response()->json([
    //             'status' => 403,
    //             'message' => 'Duplicate Transaction.'
    //         ])->setStatusCode(403);
    //     }
       
    
 
    //     if(!is_numeric($request->amount)){
    //         return response()->json([
    //             'status' => 403,
    //             'message' => 'Amount Is Not Numeric'
    //         ])->setStatusCode(403);
    //     }
    



  
     else{
        return response()->json([
            'status' => 403,
            'message' => 'Hey, Refresh Page To Continue'
        ])->setStatusCode(403);
     }
     

}
else{
    return response()->json([
        'status' => 403,
        'message' => 'Invalid system request'
    ])->setStatusCode(403);
}
}

public function  AllPlans(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                 $getting = DB::table('data_plan')->where(['plan_status' => 1])->get();
                 return response()->json([
                    'status' => 200,
                    'get' => $getting
                 ]);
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
                'message' => 'Hey,Sign In To Continue'
            ])->setStatusCode(403);
        }

    }
    else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
       }

  }


  public function GetTransferInfo(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)]);
            if($godly_check->count() === 1){
                $user = $godly_check->first();
                $details = DB::table('transfer')->where(['sender' => $user->username])->get();
                $receiveing =  DB::table('transfer')->where(['reciever' => $user->username])->get();
                return response()->json([
                    'status' => 200,
                    'sending' => $details,
                    'recieve' => $receiveing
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
                'message' => 'Hey,Sign In To Continue'
            ])->setStatusCode(403);
        }
    }
    else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
  }

  public function AllDataTransfer(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'type' => 'ADMIN']);
            if($godly_check->count() === 1){
                $sets = DB::table('transfer')->get();
                return response()->json([
                    'status' => 200,
                    'set' => $sets
                ]);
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
                'message' => 'Reload The Browser'
            ])->setStatusCode(403);
        }
    }
    else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
  }

  public function DeleteTransfer(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'type' => 'ADMIN']);
            if($godly_check->count() === 1){
                $transid = $request->godly;
                $style = DB::table('transfer')->where(['transid' => $transid]);
                if($style){
                    DB::table('transfer')->where(['transid' => $transid])->delete();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Deleted Successfully'
                    ])->setStatusCode(200);
                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'The Transaction Cannot Be Found Or May Have Been Deleted Already'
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
                'message' => 'Reload The Browser'
            ])->setStatusCode(403);
        }

    }
    else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
  }


  public function SubmitCrypto(Request $request)
  {
      // Verify origin of the request against allowed URLs
      $allowed_origins = explode(',', env('GODLY_UDA_KEY'));
      if (!in_array($request->headers->get('origin'), $allowed_origins)) {
          return response()->json([
              'status' => 403,
              'message' => 'Invalid system request'
          ], 403);
      }

      // Check for the presence of a user ID
      if (empty($request->id)) {
          return response()->json([
              'status' => 403,
              'message' => 'Reload The Browser'
          ], 403);
      }



      // Verify the token and get the user ID
      $userId = $this->verifytoken($request->id);
      $user = DB::table('users')->where(['status' => 1, 'id' => $userId])->first();

      if (!$user) {
          return response()->json([
              'status' => 403,
              'message' => 'Hmmm, Something Went Wrong'
          ], 403);
      }

      // Validate the incoming request data
      $request->validate([
          'name' => 'required|string',
          'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
      ]);

      // Handle image upload
      if ($request->hasFile('image')) {
          $image = $request->file('image');
          $imageName = time() . '.' . $image->getClientOriginalExtension();
          $image->move(public_path('uploads/crypto'), $imageName);
          $imagePath = 'uploads/crypto/' . $imageName;
      } else {
          return response()->json([
              'status' => 403,
              'message' => 'No Image Uploaded'
          ], 403);
      }

      if(DB::table(''))

      // Generate a transaction ID and prepare data for insertion
      $transid = $this->purchase_ref('TRADE_');
      $current_date = $this->system_date();

      $transaction_data = [
          'username' => $user->username,
          'message' => 'Transaction on process ' . strtoupper($request->name) . ' Sale',
          'date' => $current_date,
          'plan_status' => 0,
          'transid' => $transid,
          'role' => 'Cryptocurrency Sale',
          'oldbal' => $user->bal,
          'newbal' => $user->bal,
          'amount' => 'System Generated',
          'role' => 'crpyto'
      ];

      $crypto_sale_data = [
          'username' => $user->username,
          'date' => $current_date,
          'plan_status' => 0,
          'transid' => $transid,
          'coin_name' => $request->name,
          'image' => $imagePath, // Store the path of the uploaded image
          'phone' => $request->number
      ];

      // Check for duplicate transactions
      $isDuplicate = DB::table('data')->where('transid', $transid)->exists() ||
                     DB::table('message')->where('transid', $transid)->exists();

      if ($isDuplicate) {
          return response()->json([
              'status' => 403,
              'message' => 'Duplicate Transaction'
          ], 403);
      }

      // Verify that user has valid account details
      if (is_null($user->acc_name) || is_null($user->acc_bank)) {
          return response()->json([
              'status' => 403,
              'message' => 'Update Your Withdrawal Account Details'
          ], 403);
      }

      // Insert data into the database
      $insertTransaction = $this->inserting_data('message', $transaction_data);
      $insertCryptoSale = $this->inserting_data('crypto_sale', $crypto_sale_data);

      if (!$insertTransaction || !$insertCryptoSale) {
          return response()->json([
              'status' => 403,
              'message' => 'Unable To Save Details'
          ], 403);
      }

      // Notify admins about the transaction
      $bosses = DB::table('users')->where(['status' => 1,'role_as' => 1])->where(function($query){
          $query->where('type','ADMIN');
      })->get();

      foreach ($bosses as $boss) {
          try {
              $email_data = [
                  'username' => $boss->username,
                  'email' => $boss->email,
                  'image' => $imagePath, // Provide the image path for email
                  'coin_name' => $request->name,
                  'action_url' => env('APP_URL'),
                  'app_name' => env('APP_NAME'),
                  'title' => 'Crypto Trade Request',
                  'transid' => $transid,
                  'date' => $this->system_date()
              ];
              MailController::send_mail($email_data, 'emails.trade');
          } catch (Exception $e) {
              file_put_contents('planemail.txt', $e->getMessage());
          }
      }

      // Insert notifications for the user and admins
      DB::table('notif')->insert([
          'username' => $user->username,
          'message' => 'Hi, ' . $user->username . ', Your ' . $request->name . ' Trade Is Processed. Transaction Details Will Be Updated Shortly.',
          'date' => $current_date
      ]);


      foreach ($bosses as $bossMember) {
          DB::table('notif')->insert([
              'username' => $bossMember->username,
              'message' => 'Hi, ' . $bossMember->username . ', A User With Username ' . $user->username . ' Just Made A Trade To ' . $request->name . ' Wallet, Check Your Email ' . $bossMember->email . ' For Transaction Details.',
              'date' => $current_date
          ]);
      }

      // Return success response
      return response()->json([
          'status' => 'success',
          'message' => 'Transaction Request And Receipt Sent Successfully'
      ], 200);
  }



}
