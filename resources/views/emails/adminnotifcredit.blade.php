<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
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
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        .content {
            margin: 20px 0;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }
        .button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>{{ $app_name }} Notification</h2>
</div>

<div class="content">
    <p>Dear {{ $admin }},</p>

    <p>This is to inform you that a balance credit has been made to a user account:</p>
    <ul>
        <li><strong>Username:</strong> {{ $username }}</li>
        <li><strong>Old Balance:</strong> ₦{{ number_format($oldbal, 2) }}</li>
        <li><strong>New Balance:</strong> ₦{{ number_format($newbal, 2) }}</li>
        <li><strong>Reason:</strong> {{ $reason }}</li>
    </ul>
    <p>It Was Done By {{$doer}} At {{$time}} </p>

    <p>If you have any questions or need further assistance, please do not hesitate to contact us.</p>

    <p>Thank you,</p>
    <p>{{ $app_name }} Team</p>
</div>

<div class="footer">
    <p>&copy; {{ date('Y') }} {{ $app_name }}. All rights reserved.</p>
    <p>Sent by: {{ $sender_email }}</p>
</div>

</body>
</html>
