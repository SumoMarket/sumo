<!DOCTYPE html>
<html>

<head>
    <title>Your Sumo.Market Deal is Fulfilled!</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <p><strong style="font-size: 16px">Hello {{ $mailData['user']->first_name ?? '' }} {{ $mailData['user']->last_name ?? '' }},</strong></p>

    <p>{{ $mailData['deal'] }} has now been fulfilled. We hope the value you received exceeds expectations.</p>

    <p>Remember, you have 14 days to raise any concerns. After that, we close the books and move forward.</p>

    <p>Inspired? Become a Broker—no capital needed. Just your vision.</p>

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>


</body>

</html>
