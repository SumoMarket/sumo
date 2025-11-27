<!DOCTYPE html>
<html>

<head>
    <title>Join Deal From Broker</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">

    <p><strong style="font-size: 16px">Hello {{ $brokerName ?? 'Broker' }}, </strong></p>

    <p>{{ $dealName }} is live and moving forward. You’re officially part of a community-powered value shift.</p>

    <p>The Broker receives funds as per the agreed terms. You’ll be notified when the fulfilment is marked complete.
        Then, you have 14 days to confirm or contest.</p>

    <p>Join the forum to connect, collaborate, and maybe co-create the next big thing.</p>

    <p>Welcome to the Sumo way.</p>

    <p>Warm regards,<br>
        The Sumo.Market Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>

</body>

</html>
