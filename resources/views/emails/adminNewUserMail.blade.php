<!DOCTYPE html>
<html>
<head>
    <title>New User Registered</title>
</head>
<body style="font-size:14px; font-family:Arial, sans-serif; color:#000;">
    <p>New User Registered on Sumo</p>

    <p><b>Name:</b> {{ $userData['name'] }}</p>
    <p><b>Email:</b> {{ $userData['email'] }}</p>
    <p><b>Phone:</b> {{ $userData['phone'] }}</p>
    <p><b>Joining Date:</b> {{ $userData['created_at'] }}</p>
    
    <br>
    <p>Warm regards,<br>The Sumo Team</p>
     <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>
</body>
</html>
