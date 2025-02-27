<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Http\Controllers\MailController;

class AdminFunctionController extends Controller
{
   public function Everything(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $all  = DB::table('users')->get();
                $active = DB::table('users')->where(['status' => 1])->get();
                $deactive = DB::table('users')->where(['status' => 2])->get();
                $banned = DB::table('users')->where(['status' => 3])->get();
                $unverified = DB::table('users')->where(['status' => 0])->get();

                return response()->json([
                    'status' => 'success',
                    'all' => $all,
                    'active' => $active,
                    'deactive' => $deactive,
                    'banned' => $banned,
                    'unverified' => $unverified
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
   }

   public function DeleteUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $username = $request->godly;
                $user = DB::table('users')->where(['username' => $username])->first();
                if($user){
                    DB::table('users')->where(['username' => $username])->delete();
                    return response()->json([
                        'status' => 200,
                        'message' => $username . ' Account Has Been Deleted'
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'User With Username : ' . $username . ' Cannot Be Found'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }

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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
   }

   public function GetUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $id = $request->check_gold;
                $check = DB::table('users')->where(['id' => $id])->exists();
                if($check){
                    $user = DB::table('users')->where(['id' => $id])->first();
                    return response()->json([
                        'status' => 200,
                        'user' => $user
                    ])->setStatusCode(200);

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Cannot Be Found'
                    ])->setStatusCode(403);
                }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
   }

   public function EditUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });

            if ($godly_check->count() === 1){
                $username = $request->fire;
                $user = DB::table('users')->where('username', $username)->first();

                if($user){
                    DB::table('users')->where('username', $username)->update([
                        'name' => $request->name,
                        'username' => $username,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'pin' => $request->pin,
                        'api_key' => $user->api_key,
                        'godly_limit' => $request->godly_limit,
                        'bal' => $user->bal,
                        'coin_bal' => $user->coin_bal,
                        'ref_bal' => $user->ref_bal,
                        'otp' => $request->otp,
                        'ref' => $request->ref,
                        'rolex' => $request->rolex,
                        'wema' => $request->wema,
                        'sterlen' => $request->sterlen,
                        'status' => $user->status,
                        'role_as' => $user->role_as
                    ]);

                    return response()->json([
                        'status' => 200,
                        'message' =>  $user->username .' Details Edited Successfully '
                    ]);
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Cannot Be Found Or Does Not Exist In Our Record'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    } else {
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function ActivateUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });

            if ($godly_check->count() === 1){
                $username = $request->fire;
                $user = DB::table('users')->where('username', $username)->first();

                if($user){

                     if($user->status === 1){
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username . 'is active already'
                        ]);
                     }
                     else{
                        DB::table('users')->where(['id' => $user->id])->update([
                            'status' => 1
                        ]);
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username  . ' Account Is Activated Successfully'
                        ]);
                     }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Cannot Be Found Or Does Not Exist In Our Record'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    } else {
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function DeActivateUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });

            if ($godly_check->count() === 1){
                $username = $request->fire;
                $user = DB::table('users')->where('username', $username)->first();

                if($user){

                     if($user->status === 2){
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username . 'is DeActivated already'
                        ]);
                     }
                     else{
                        DB::table('users')->where(['id' => $user->id])->update([
                            'status' => 2
                        ]);
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username  . ' Account Is DeActivated Successfully'
                        ]);
                     }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Cannot Be Found Or Does Not Exist In Our Record'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    } else {
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function BanUser(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });

            if ($godly_check->count() === 1){
                $username = $request->fire;
                $user = DB::table('users')->where('username', $username)->first();

                if($user){

                     if($user->status === 3){
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username . 'is Banned already'
                        ]);
                     }
                     else{
                        DB::table('users')->where(['id' => $user->id])->update([
                            'status' => 3
                        ]);
                        return response()->json([
                            'status' => 200,
                            'message' => $user->username  . ' Account Is Banned Successfully'
                        ]);
                     }
                } else {
                    return response()->json([
                        'status' => 403,
                        'message' => 'User Cannot Be Found Or Does Not Exist In Our Record'
                    ])->setStatusCode(403);
                }
            } else {
                return response()->json([
                    'status' => 403,
                    'message' => 'Unable To Perform This Function'
                ])->setStatusCode(403);
            }
        } else {
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    } else {
        return response()->json([
            'status' => 403,
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}


public function CreditDebit(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $true_admin = $godly_check->first();
                $type = $request->type;
                $transid = $this->purchase_ref('MANUAL_');
                $user = DB::table('users')->where(['username' => $request->username])->first();
                $boss = DB::table('users')->where([
                    'status' => 1,
                    'id' => $this->verifytoken($request->id),
                    'role_as' => 1
                ])->where(function ($query) {
                    $query->where('type', 'ADMIN');
                })->get();
                $amount = $request->amount;
                $notify = $request->notify;
                $reason = $request->reason;
                file_put_contents('notify.txt',$notify);

                if($user){
                    if($type === 'Credit'){
                        $bal = $user->bal;
                        if($amount){
                            if(is_numeric($bal)){
                                foreach($boss as $boss){
                                    try {
                                        $email_data = [
                                            'username' => $user->username,
                                            'email' => $boss->email,
                                            'oldbal' => $bal,
                                            'newbal' => $bal + $amount,
                                            'reason' => $reason,
                                            'admin' => $boss->username,
                                            'doer' => $true_admin->username,
                                            'time' => Carbon::now(),
                                            'title' => 'Balance Credit Notification',
                                            'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                            'app_name' => env('APP_NAME'),
                                            'sender_email' => env('MAIL_FROM_ADDRESS')
                                        ];
                                        MailController::send_mail($email_data, 'emails.adminnotifcredit');
                                    } catch (Exception $e) {
                                        file_put_contents('credit.txt', $e->getMessage());
                                    }
                                }

                                 //notify user
                                 if($notify == 1){

                                    try{
                                        $email_data = [
                                            'username' => $user->username,
                                            'email' => $user->email,
                                            'oldbal' => $bal,
                                            'newbal' => $bal + $amount,
                                            'amount' => $amount,
                                            'reason' => $reason,
                                            'title' => 'Account Successfully Credited With  '. $amount,
                                            'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                            'app_name' => env('APP_NAME'),
                                            'sender_email' => env('MAIL_FROM_ADDRESS')
                                        ];
                                        MailController::send_mail($email_data, 'emails.credituser');
                                    }
                                    catch (Exception $e) {
                                        file_put_contents('file.txt', $e->getMessage());
                                    }

                                }

                                DB::table('notif')->insert([
                                    'username' => $user->username,
                                    'message' => 'Account Credited By Admin, ₦' . number_format($bal + $amount, 2),
                                    'date' => $this->system_date()
                                ]);
                                $data = [
                                    'username' => $user->username,
                                    'email' => $user->email,
                                    'amount' => $request->amount,
                                    'oldbal' => $user->bal,
                                    'newbal' => $user->bal + $amount ,
                                    'wallet_type' => 'User Wallet',
                                    'type' => 'Manual Funding',
                                    'credit_by' => 'System',
                                    'status' => 1,
                                    'charges' => 0,
                                    'transid' => $transid,
                                    'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                                    'monify_ref' => $transid,
                                ];
                                DB::table('deposit')->insert($data);
                                DB::table('message')->insert([
                                    'email' => $user->email,
                                    'username' => $user->username,
                                    'amount' => $amount,
                                    'message' => 'Account Credited By Admin ₦' . number_format($amount, 2),
                                    'oldbal' => $user->bal,
                                    'newbal' => $user->bal + $amount,
                                    'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                                    'plan_status' => 1,
                                    'transid' => $transid,
                                    'role' => 'credit'
                                ]);
                                DB::table('users')->where(['id' => $user->id])->update(['bal' => $bal + $amount]);

                                return response()->json([
                                    'status' => 200,
                                    'message' =>  $user->username . ' Account Has Been Credited With ' . $amount . ' Successfully'
                                ]);
                            }
                            else{
                                return response()->json([
                                    'status' => 403,
                                    'message' => 'Invalid User Wallet Balance'
                                ])->setStatusCode(403);
                            }

                        }
                        else{
                            return response()->json([
                                'status' => 403,
                                'message' => 'Input A Valid Amount'
                            ])->setStatusCode(403);
                        }



                    }
                    elseif($type === 'Debit'){
                        $bal = $user->bal;
                        if($amount){
                            if(is_numeric($bal)){
                                if($user->bal < $amount){
                                    return response()->json([
                                        'status' => 403,
                                        'message' => $user->username . ' Wallet Balance Is Not Up To ' . $amount .' Try A lesser Amount '
                                    ])->setStatusCode(403);
                                }
                                else{
                                    foreach($boss as $boss){
                                        try {
                                            $email_data = [
                                                'username' => $user->username,
                                                'email' => $boss->email,
                                                'oldbal' => $bal,
                                                'newbal' => $bal - $amount,
                                                'reason' => $reason,
                                                'admin' => $boss->username,
                                                'doer' => $true_admin->username,
                                                'time' => Carbon::now(),
                                                'title' => 'Balance Debit Notification',
                                                'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                                'app_name' => env('APP_NAME'),
                                                'sender_email' => env('MAIL_FROM_ADDRESS')
                                            ];
                                            MailController::send_mail($email_data, 'emails.adminnotifdebit');
                                        } catch (Exception $e) {
                                            file_put_contents('credit.txt', $e->getMessage());
                                        }
                                    }

                                     if($notify == 1){
                                        try{
                                            $email_data = [
                                                'username' => $user->username,
                                                'email' => $user->email,
                                                'oldbal' => $bal,
                                                'newbal' => $bal + $amount,
                                                'amount' => $amount,
                                                'reason' => $reason,
                                                'title' => 'Account Successfully Credited With  '. $amount,
                                                'sender_mail' => env('MAIL_FROM_ADDRESS'),
                                                'app_name' => env('APP_NAME'),
                                                'sender_email' => env('MAIL_FROM_ADDRESS')
                                            ];
                                            MailController::send_mail($email_data, 'emails.debituser');
                                        } catch (Exception $e) {
                                            file_put_contents('credit6.txt', $e->getMessage());
                                        }
                                    }
                                    DB::table('notif')->insert([
                                        'username' => $user->username,
                                        'message' => 'Account Debited By Admin, ₦' . number_format($bal - $amount, 2),
                                        'date' => $this->system_date()
                                    ]);


                                    DB::table('message')->insert([
                                        'email' => $user->email,
                                        'username' => $user->username,
                                        'amount' => $amount,
                                        'message' => 'Account Debited By Admin ₦' . number_format($amount, 2),
                                        'oldbal' => $user->bal,
                                        'newbal' => $user->bal - $amount,
                                        'date' => Carbon::now("Africa/Lagos")->toDateTimeString(),
                                        'plan_status' => 1,
                                        'transid' => $transid,
                                        'role' => 'debit'
                                    ]);
                                DB::table('users')->where(['id' => $user->id])->update(['bal' => $bal - $amount]);
                                return response()->json([
                                    'status' => 200,
                                    'message' =>  $user->username . ' Account Has Been Debited With ' . $amount . ' Successfully'
                                ]);
                               }
                            }
                            else{
                                return response()->json([
                                    'status' => 403,
                                    'message' => 'Invalid User Wallet Balance'
                                ])->setStatusCode(403);
                            }

                        }
                        else{
                            return response()->json([
                                'status' => 403,
                                'message' => 'Input A Valid Amount'
                            ])->setStatusCode(403);
                        }
                    }
                    else{
                        return response()->json([
                            'status' => 403,
                            'message' => 'Transaction Type Not Specified'
                        ])->setStatusCode(403);
                    }

                }
                else{
                    return response()->json([
                        'status' => 403,
                        'message' => $request->username . ' Account Cannot Be Found'
                    ])->setStatusCode(403);
                }

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }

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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}


public function Block(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $block = DB::table('block')->get();
                return response()->json([
                    'status' => 200,
                    'block' => $block
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }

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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function Unblock(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $the_one =  DB::table('block')->where(['number' => $request->number])->exists();
                if($the_one){
                 DB::table('block')->where(['number' => $request->number])->delete();
                return response()->json([
                    'status' => 200,
                    'message' => 'Number Unblocked Successfully'
                ]);
               }
               else{
                return response()->json([
                    'status' => 403,
                    'message' => $request->number . ' Does Not Exists In Blocked Number Records'
                ])->setStatusCode(403);
               }

            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }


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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}

public function TrueBlock(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $user = $godly_check->first();
                if(DB::table('block')->where(['number' => $request->number])->exists()){
                    return response()->json([
                        'status' => 200,
                        'message' => 'Number has Been Blocked Already'
                    ]);

                }
                else{


              DB::table('block')->insert([
                'number' => $request->number,
                'time' => Carbon::now(),
                'blocked_by' => $user->username
              ]);

              return response()->json([
                'status' => 200,
                'message' => $request->number . " has been Successfully Blocked"
              ]);
            }
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}



public function Notif(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $message = $request->message1;
                DB::table('gdev_key')->where('id',1)->update([
                    'message' => $message
                ]);
                return response()->json([
                    'status' => 200,
                    'message' => "Saved Successfully"
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}


public function ReturnMessage(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where([
                'status' => 1,
                'id' => $this->verifytoken($request->id),
                'role_as' => 1
            ])->where(function ($query) {
                $query->where('type', 'ADMIN');
            });
            if($godly_check->count() === 1){
                $message = $request->message1;
                $g = DB::table('gdev_key')->first();
                return response()->json([
                    'status' => 200,
                    'message' => $g->message
                ]);
            }
            else{
                return response()->json([
                    'status' => 403,
                    'message' => 'Sorry,You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid system request'
        ])->setStatusCode(403);
    }
}



public function AllCrypto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
            $query->where('type','ADMIN');
        });
        if (!empty($request->id)) {
                if($godly_check->count() === 1){
                    $user = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id)])->first();
                   $set_g = DB::table('crypto_sale')->orderBy('id', 'desc')->get();
                   $set2g = DB::table('crypto_sale')->where(['plan_status' => 1])->orderBy('id', 'desc')->get();
                   $set3g = DB::table('crypto_sale')->where(['plan_status' => 0])->orderBy('id', 'desc')->get();
                   $fail = DB::table('crypto_sale')->where(['plan_status' => 2])->orderBy('id', 'desc')->get();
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

public function FetchCrpyto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $transid = $request->check_gold;
                $the_one = DB::table('crypto_sale')->where(['transid' => $transid])->first();
                if(!$the_one){
                    return response()->json([
                        'status' => 403,
                        'message' => 'This Specified Transaction Could Not Be Found'
                    ])->setStatusCode(403);
                }
                else{
                return response()->json([
                    'set' => $the_one,
                    'status' => 'success'
                ])->setStatusCode(200);
                }
            }
            else{
                return response()->json([
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}

public function ActivateCrpyto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            $boss = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            })->get();

            if($godly_check->count() === 1){
                $user = $godly_check->first();
                $transid = $request->transid;
                DB::table('notif')->insert([
                    'username' => $user->username,
                    'message' => 'Transaction Completed Successfully, Your Withdrawal Account Has Been Credited Successfully',
                    'date' => $this->system_date()
                ]);

                $thetrans = DB::table('crypto_sale')->where(['transid' => $transid ])->first();

                    foreach ($boss as $bossMember) {
                        DB::table('notif')->insert([
                            'username' => $bossMember->username,
                            'message' => $user->username . ' just approved ' . $thetrans->username . ' ' . $thetrans->coin_name . ' transaction',
                            'date' => $this->system_date()
                        ]);
                    }

                    $sending_user = DB::table('users')->where(['username' => $thetrans->username])->first();
                    try {
                        $email_data = [
                            'username' => $sending_user->username,
                            'email' => $sending_user->email,
                            'coin_name' => $thetrans->coin_name,
                            'image' =>   $thetrans->image,
                            'action_url' => env('APP_URL'),
                            'app_name' => env('APP_NAME'),
                            'acc_number' => $sending_user->acc_name,
                            'acc_name' => $sending_user->acc_bank,
                            'acc_id' => $sending_user->bank_name,
                            'title' => 'Trade Successful',
                            'transid' => $transid,
                            'date' => $this->system_date()
                        ];
                        MailController::send_mail($email_data, 'emails.successtrade');
                    } catch (Exception $e) {
                        file_put_contents('goodcrypto.txt', $e->getMessage());
                    }

                DB::table('crypto_sale')->where(['transid' => $transid])->update(['plan_status' => 1]);
                return response()->json(['status' => 'success' , 'message' => 'Updated Successfully. Status Changed To Success.'])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}


public function DeactivateMe(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $transid = $request->transid;
                DB::table('crypto_sale')->where(['transid' => $transid])->update(['plan_status' => 2]);
                return response()->json(['status' => 'success' , 'message' => 'Updated Successfully. Status Changed To Failed.'])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}


public function FailedCrypto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)) {
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $transid = $request->transid;
                DB::table('crypto_sale')->where(['transid' => $transid])->update(['plan_status' => 0]);
                return response()->json(['status' => 'success' , 'message' => 'Updated Successfully. Status Changed To Pending.'])->setStatusCode(200);
            }
            else{
                return response()->json([
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}

public function EditTransCrypto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
          if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $find = DB::table('crypto_sale')->where(['transid' => $request->transid])->first();
                if($find){
                   $data  = [
                    'username' => $request->username,
                    'date' => $this->system_date(),
                    'transid' => $request->transid,
                    'coin_name' => $request->coin_name,
                    'phone' => $request->number
                   ];

                   DB::table('crypto_sale')->where(['transid' => $request->transid])->update($data);
                   return response()->json([
                    'status' => 'success',
                    'message' => 'Transaction Updated Successfully'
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
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
          }
          else{
            return response()->json([
                'status' => 403,
                'message' => 'Reload Your Browser'
            ])->setStatusCode(403);
        }
    }else{
        return response()->json([
            'status' => 403,
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}


public function DeleteCrypto(Request $request){
    $explode_url = explode(',', env('GODLY_UDA_KEY'));
    if (in_array($request->headers->get('origin'), $explode_url)){
        if(!empty($request->id)){
            $godly_check = DB::table('users')->where(['status' => 1 , 'id' => $this->verifytoken($request->id), 'role_as' => 1])->where(function ($query) {
                $query->where('type','ADMIN');
            });
            if($godly_check->count() === 1){
                $transid = $request->username;
                $the_one = DB::table('crypto_sale')->where([ 'transid' => $transid ])->first();
                if($the_one){
                    DB::table('crypto_sale')->where([ 'transid' => $transid ])->delete();
                    return response()->json([
                        'status' => 200, 'message' => 'Transaction With ' . $transid . 'Deleted Successfully'
                    ]);
                }
                return response()->json([
                    'status' => 403,
                    'message' => 'Transaction With ' . $transid . ' Not Found'
                ])->setStatusCode(403);
            }
            else{
                return response()->json([
                    'status' => 403, 'message' => 'Sorry But You Cant Perform This Function'
                ])->setStatusCode(403);
            }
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
            'message' => 'Invalid Request'
        ])->setStatusCode(403);
    }
}


}
