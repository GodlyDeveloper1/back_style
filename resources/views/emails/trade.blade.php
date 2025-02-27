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
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #f4f4f4;
        }
        .header img {
            max-width: 100px;
            margin-bottom: 10px;
        }
        .header h1 {
            color: #333333;
            font-size: 24px;
            margin: 0;
        }
        .content {
            padding: 20px 0;
        }
        .content p {
            color: #666666;
            line-height: 1.6;
            margin: 10px 0;
        }
        .content .highlight {
            color: #333333;
            font-weight: bold;
        }
        .cta-button {
            display: block;
            width: fit-content;
            padding: 10px 20px;
            margin: 20px auto;
            text-decoration: none;
            color: #ffffff;
            background-color: #007bff;
            border-radius: 5px;
            text-align: center;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            font-size: 12px;
            color: #999999;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <img src="{{ env('APP_G').'/img/welcome.png' }}" alt="App Logo">
            <h1>{{ $app_name }}</h1>
        </div>

        <!-- Content Section -->
        <div class="content">
            <p>Dear <span class="highlight">{{ $username }}</span>,</p>

            <p>A new <span class="highlight">cryptocurrency trade request</span> has been made by a user.</p>

            <p><strong>Details of the Trade Request:</strong></p>
            <ul>
                <li><strong>Username:</strong> {{ $username }}</li>
                <li><strong>Coin:</strong> {{ $coin_name }}</li>
                <li><strong>Transaction ID:</strong> {{ $transid }}</li>
                <li><strong>Date:</strong> {{ $date }}</li>
            </ul>

            @if(isset($image) && $image)
            <p><strong>Transaction Image:</strong></p>
            <!-- Embed the image using the embedded method -->
            <img src="{{ $message->embed(public_path($image)) }}" alt="Coin Image" style="max-width: 100%; border-radius: 8px;">
            @endif

            <p>Please review the trade details and take the necessary action.</p>

            <a href="{{ $action_url }}" class="cta-button">Review Trade</a>
        </div>

        <!-- Footer Section -->
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $app_name }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
