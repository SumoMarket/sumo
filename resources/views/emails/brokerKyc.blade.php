<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Broker KYC Submitted</title>
</head>
<body style="font-family: Arial, sans-serif; font-size:14px; color:#000;">
    {{-- <p style="color:#333;">New Broker KYC Submitted</p> --}}
    <p>A broker has submitted KYC details.</p>
    {{-- <p><strong>Broker ID:</strong> {{ $broker->id }}</p> --}}
    @if(!empty($broker->first_name) || !empty($broker->last_name))
    <p><strong>Broker Name:</strong> {{ $broker->first_name }} {{ $broker->last_name }}</p>
    @endif
    <p><strong>Broker Email:</strong> {{ $broker->email ?? 'N/A' }}</p>
     <p>Warm regards,<br>
        The Sumo Team</p>
    <br>
    <p>
    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>
    </p>
</body>
</html>