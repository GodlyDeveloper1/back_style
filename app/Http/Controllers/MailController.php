<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{

    public static function send_mail($user_data, $template) {
        try {
            // Validate the required keys in $user_data
            $requiredKeys = ['email', 'username', 'title', 'app_name'];
            foreach ($requiredKeys as $key) {
                if (!array_key_exists($key, $user_data)) {
                    throw new \Exception("Missing required user data key: $key");
                }
            }

            // Attempt to send the email
            Mail::send($template, $user_data, function($message) use ($user_data) {
                $message->to($user_data['email'], $user_data['username'])->subject($user_data['title']);
                $message->from(env('MAIL_FROM_ADDRESS'), $user_data['app_name']);
            });

            // Return true if no exceptions were thrown, meaning the email was sent successfully
            return true;
        } catch (\Exception $e) {
            // Log the exception for debugging
            @file_put_contents('godly.txt', $e->getMessage() . "\n" . $e->getTraceAsString());
            // Return false to indicate the email sending failed
            return false;
        }
    }

}
