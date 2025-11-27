<!DOCTYPE html>

<html>

<head>

    <title>Sumo</title>

</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">

    <p>{!! $mailData['title'] !!}</p>

    <p>{!! $mailData['body'] !!}</p>



    <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod

    tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,

    quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo

    consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse

    cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non

    proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p> -->

@php
    $dealName = $mailData['dealName'] ?? null;
    $dealID = $mailData['dealID'] ?? null;
@endphp

@if (!blank($dealName) && !blank($dealID))
    <p><a href="{{ url('/deal-detail/' . $dealName . '/' . base64_encode($dealID)) }}">View Deal</a></p>
@else
    
@endif

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>

</body>

</html>
