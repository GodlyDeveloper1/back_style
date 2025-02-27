<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Borel&family=Kanit:ital,wght@0,400;0,500;1,600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Borel&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.2.1/css/fontawesome.min.css" integrity="sha384-QYIZto+st3yW+o8+5OHfT6S482Zsvz2WfOzpFSXMF9zqeLcFV0/wlZpMtyFcZALm" crossorigin="anonymous">
<link href="../assets/demo/demo.css" rel="stylesheet" />
           <style>
            *{
font-family: 'Kanit', sans-serif;}
            a{
               text-decoration: none !important;
            }
           </style>
</head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td style="padding: 20px 0;">
                <table align="center" border="0" cellspacing="0" cellpadding="0" width="600" style="border-collapse: collapse;">
                    <tr>
                        <td align="center" bgcolor="#007bff" style="padding: 10px 0;">
                            <h1 style="color: #ffffff; margin: 0;">{{ $app_name }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#ffffff" style="padding: 20px 30px;">
                            <h2 style="color: #333333;">Hello {{ $username }},</h2>
                            <p style="color: #555555;">We are pleased to inform you that your account has been successfully credited with <strong>{{ $amount}}</strong>.</p>
                            <p style="color: #555555;">Here are the details of your transaction:</p>
                            <p style="color: #555555;">Reason : {{$reason}}</p>
                            <ul style="color: #555555;">
                                <li>Previous Balance: ₦{{ $oldbal}}</li>
                                <li>New Balance: ₦{{ $newbal}}</li>
                            </ul>
                            <p style="color: #555555;">If you have any questions, feel free to contact us at <a href="mailto:{{ $sender_email }}" style="color: #007bff;">{{ $sender_email }}</a>.</p>
                            <p style="color: #555555;">Thank you for using {{ $app_name }}!</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#007bff" style="padding: 10px 30px; color: #ffffff; text-align: center;">
                            <p style="margin: 0;">&copy; {{ date('Y') }} {{ $app_name }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
