<!DOCTYPE html>
<html>

<head>
    <title>Broker Pre Registration Notification</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">
    <p><strong style="font-size: 16px">Hello {{ $brokerName }},</strong></p>
    <p>A new broker pre-registration has been received:</p>
    <ul>
        <li><strong>Name:</strong> {{ $name }}</li>
        <li><strong>Surname:</strong> {{ $surname }}</li>
        <li><strong>Email:</strong> {{ $email }}</li>
        <li><strong>Cellphone:</strong> {{ $cellphone }}</li>
        <li><strong>Proposed Products/Services:</strong> {{ $products_services }}</li>
        <li><strong>Notify about Broker School:</strong> {{ $notify }}</li>
    </ul>

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>
</body>

</html>
