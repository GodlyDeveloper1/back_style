<div style="font-family: Helvetica, Arial, sans-serif; min-width: 1000px; overflow: auto; line-height: 2">
    <div style="margin: 50px auto; width: 70%; padding: 20px 0">
        <div style="border-bottom: 1px solid #eee; text-align: center;">
            <img alt="web image" height="155" width="155" src="{{ env('APP_G') . '/img/welcome.png' }}" style="border-radius: 50%;" />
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
        <p>You have Successfully Sent {{ $checkuser }} {{ $amount }} {{ $coinName }}</p>
        <br>
        <p><strong>Details Of The Special Data Plan Transaction :</strong></p>
        <table class="table" style="font-family: Arial, sans-serif; border-collapse: collapse; width: 50%; margin: 0 auto;">
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Amount:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $amount }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;"><strong>Recipient:</strong></td>
                <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $checkuser }}</td>
            </tr>


        </table>
        <br />
      
        <p style="font-size: 0.9em;">Best Regards,<br /><span>{{ $app_name }}</span></p>
        <hr style="border: none; border-top: 1px solid #eee" />
        <div style="float: right; padding: 8px 0; color: #aaa; font-size: 0.8em; line-height: 1; font-weight: 300">
            <p><span>{{ $app_name }}</span> Inc</p>
        </div>
    </div>
</div>
