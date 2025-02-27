<!doctype html>
<html lang="en-US">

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
    <title>Pin Reset</title>
    <meta name="description" content="Reset Password Email Template.">
    <style type="text/css">
        body {
            margin: 0;
            background-color: #f7f7f7;
            font-family: 'Open Sans', sans-serif;
        }

        table {
            border-spacing: 0;
            width: 100%;
        }

        .email-container {
            background-color: #ffffff;
            max-width: 600px;
            margin: 40px auto;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background-color: #4caf50;
            padding: 20px;
            text-align: center;
        }

        .email-header img {
            width: 150px;
        }

        .email-body {
            padding: 40px 30px;
            text-align: center;
        }

        .email-body h1 {
            color: #333333;
            font-weight: 600;
            margin: 0;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .email-body .separator {
            width: 60px;
            height: 4px;
            background-color: #4caf50;
            margin: 20px auto;
        }

        .email-body p {
            color: #555555;
            font-size: 16px;
            line-height: 24px;
            margin: 0;
            margin-bottom: 20px;
        }

        .email-body .otp {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px 0;
            background-color: #f1f1f1;
            border-radius: 4px;
            font-size: 20px;
            color: #333333;
            font-weight: bold;
        }

        .email-footer {
            background-color: #4caf50;
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }

        .email-footer p {
            font-size: 14px;
            margin: 0;
        }

        .email-footer a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <table class="email-container">
        <tr>
            <td class="email-header">
                <a href="{{ env('APP_URL') }}" title="logo" target="_blank">
                    <img src="{{ env('APP_UPL') . '/img/welcome.png' }}" title="logo" alt="logo">
                </a>
            </td>
        </tr>
        <tr>
            <td class="email-body">
                <h1>Pin Reset</h1>
                <div class="separator"></div>
                <p>
                    <span>{{ ucfirst($username) }},</span> simply use the OTP sent to you to reset your pin. Do not share the OTP with anyone.
                </p>
                <div class="otp">{{ $otp }}</div>
            </td>
        </tr>
        <tr>
            <td class="email-footer">
                <p>&copy; <strong>{{ env('APP_NAME') }}</strong> | <a href="{{ env('APP_URL') }}">{{ env('APP_URL') }}</a></p>
            </td>
        </tr>
    </table>
</body>

</html>
