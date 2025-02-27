<div style="font-family: Helvetica, Arial, sans-serif; min-width: 1000px; overflow: auto; line-height: 2">
    <div style="margin: 50px auto; width: 70%; padding: 20px 0">
        <div style="border-bottom: 1px solid #eee; text-align: center;">
            <img alt="web image" height="155" width="155"   src="{{ env('APP_G').'/img/welcome.png' }}" style="border-radius: 50%;" />
            <br><br><br>
        </div>
        <a href="" style="font-size: 1.4em; color: #00466a; text-decoration: none; font-weight: 600;">
            <span>{{ $app_name }}</span>
        </a>
        <p style="font-size: 1.1em;">
            <span>{{ $title }}</span>
        </p>
        <p>Hey {{ $user1 }},</p>
        <br />
        <p>Just now, a special data plan transaction has been failed. Check the gifting of {{ $plan_name }} data to {{ $network }} number: {{ $plan_phone }}</p>
        <br>
        <p><strong>Details:</strong></p>
        <table class="table" style="font-family: Arial, sans-serif; border-collapse: collapse; width: 50%; margin: 0 auto;">
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Network:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $network }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Plan Size:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $plan_name }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Recipient:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $plan_phone }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>The User Old Balance:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $oldbal }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>The User New Balance:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $newbal }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Status:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px; color: red;">Failed</td>
            </tr>
        </table>
        <br />
        <a style="display: inline-block; width: 150px; height: 30px; color: #fff; background-color: #32CD32; text-decoration: none; padding: 10px 20px; border-radius: 5px; text-align: center; line-height: 70px;" href="{{ env('APP_URL') . '/dashboard/overview' }}">Dashboard</a>
        <br /><br />
        <p style="font-size: 0.9em;">Best Regards,<br /><span>{{ $app_name }}</span></p>
        <hr style="border: none; border-top: 1px solid #eee" />
        <div style="float: right; padding: 8px 0; color: #aaa; font-size: 0.8em; line-height: 1; font-weight: 300">
            <p><span>{{ $app_name }}</span> Inc</p>
        </div>
    </div>
</div>
