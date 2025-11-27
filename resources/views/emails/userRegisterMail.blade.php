<!DOCTYPE html>


<html>


<head>


    <title>Sumo</title>


</head>


<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <h1>{{ $mailData['title'] }}</h1>


    <p>Your OTP Verification Code is <b>{{ $mailData['otp'] }}</b> Do not share it with anyone.</p>





    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>


</body>


</html>
