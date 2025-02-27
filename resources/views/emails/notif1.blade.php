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
        * {
            font-family: 'Kanit', sans-serif;
        }
        a {
            text-decoration: none !important;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #4CAF50;
            color: #ffffff;
            padding: 10px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            padding: 20px;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            color: #888888;
            margin-top: 20px;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px 0;
            color: #ffffff;
            background-color: #4CAF50;
            text-decoration: none;
            border-radius: 5px;
        }
        .highlight {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $title }}</h1>
        </div>
        <div class="content">
            <p>Hello {{ $username }},</p>
            <br>
           
                @if(isset($image) && $image)
                    <img src="{{ $message->embed(public_path($image)) }}" alt="Image" style="max-width: 100%; border-radius: 8px; border: 0.5rem solid #fff">
                @endif
       
            <br>
            <p>{{ $message1 }}</p>
            <br>
            @if(isset($image) && $image)
                <img src="{{ $message->embed(public_path($image)) }}" alt="Image" style="max-width: 100%; border-radius: 8px;">
            @endif
            <a href="https://flyfi.com.ng" class="button">Checkout Flyfi</a>
        </div>
        <div class="footer">
            <p>&copy; {{ $date }} {{ $app_name }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
