<!DOCTYPE html>
<html>

<head>
    <title>Welcome to Sumo.Market!</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <p><strong style="font-size: 16px">Hello {{ $mailData['user']->first_name ?? '' }}
            {{ $mailData['user']->last_name ?? '' }}</strong></p>
    <p>We are very happy that you joined Sumo.market as a buyer ! Welcome !</p>
    <p>Your account has been successfully created.</p>
    <p>If you have also registered as a Broker, you will receive a confirmation once your KYC documents have been
        verified.</p>
    <p>Dive in and explore our deals if you want to buy something or look at our resources section if you want to become
        a broker.</p>

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>
</body>

</html>
