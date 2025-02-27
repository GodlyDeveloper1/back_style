<div style="font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2">
    <div style="margin:50px auto;width:70%;padding:20px 0">
                              <div style="border-bottom:1px solid #eee">
                                        <img alt="web image" class="" height="155"
                                         src="{{ env('APP_G').'/img/welcome.png' }}"
                                         width="155" />
                                         <br><br><br>

                                </div>
      <a href="" style="font-size:1.4em;color: #00466a;text-decoration:none;font-weight:600"><span>{{ $app_name }} </span></a>
      <p style="font-size:1.1em"> <span> {{ $title }}</span></p>
      <p>Hey {{$username}},</p>
<br/>
<p>Just Now,{{$user}} just created A DataPlan.</p>
<br>
<p>Details</p>
<p>Network : {{$network}}</p>
<p>Plan Size : {{$planname}}{{$plan_size}}</p>

<a style="display: inline-block; width: 150px; height: 30px; color: #fff; background-color: #32CD32; text-decoration: none; padding: 10px 20px; border-radius: 5px; text-align: center; line-height: 70px;" href="{{ env('APP_URL') . '/dashboard/overview' }}">Dashboard</a>

<!-- Remaining part of your email template -->

<p style="font-size:0.9em;">Best Regards,<br /><span>{{ $app_name }} </span></p>

      <style>
  .table {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 50%;
  }

  td {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 8px;
  }

  tr:nth-child(even) {
    background-color: #dddddd;
  }
  </style>

      <p style="font-size:0.9em;">Regards,<br /><span>{{ $app_name }} </span></p>
      <hr style="border:none;border-top:1px solid #eee" />
      <div style="float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300">
        <p><span>{{ $app_name }} </span> Inc</p>

      </div>
    </div>
  </div>
