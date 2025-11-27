<!DOCTYPE html>


<html>


<head>


    <title>{{ $mailData['title'] }}</title>


</head>


<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <p><strong style="font-size: 16px">Hello {{ $mailData['user']->first_name ?? '' }}
            {{ $mailData['user']->last_name ?? '' }},</strong></p>
    <p>We're thrilled you have joined.</p>
    <p>We built Sumo.Market with one primary goal: to offer extraordinary value to our members. We genuinely hope you
        find this deal, and the terms the Broker set, nothing short of exceptional.</p>
    <p>Here's a tip to get your deal even faster: The more the merrier! Sharing this deal with friends, family, and on
        social media can help meet the deal's criteria quicker. Plus, everyone loves a good deal, I hope this one is
        exceptional!</p>
    <p>Let's make the most out of Sumo.Market together. We're excited for you to experience how fantastic value can make
        a change first-hand. Spread the word and enjoy!</p>


    <p>Click the link below to view your deal:</p>
    <p><a href="{{ url('/deal-detail/' . $mailData['dealName'] . '/' . base64_encode($mailData['dealID'])) }}">View Deal</a></p>
    {{-- <p>Warm regards,</p>
    <p>The Sumo.Market Team</p> --}}



    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>


</body>


</html>
