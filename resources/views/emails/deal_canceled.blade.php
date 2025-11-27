<!DOCTYPE html>
<html>

<head>
    <title>Deal Canceled</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">

    @if ($recipientType == 'user')
        <p><strong style="font-size: 16px">Hello {{$userName}},</strong></p>
        <p>We regret to inform you that your deal <strong>{{ $orderItem->product_name }}</strong> has been canceled.</p>
        <p>Please open the deal link if you want to rejoin.</p>
        <p><a href="{{ url('/deal-detail/' . $orderItem->product_name . '/' . base64_encode($orderItem->product->id)) }}">Rejoin the Deal</a></p>
        {{-- <p>If you have any concerns, please contact our support team.</p> --}}
    @elseif($recipientType == 'broker')
        <p><strong style="font-size: 16px">Hello {{ $orderItem->broker->first_name ?? 'Broker' }} {{ $orderItem->broker->last_name ?? '' }},</strong></p>
        <p>The deal <strong>{{ $orderItem->product_name }}</strong> with Order ID <strong>{{ $orderItem->id }}</strong>
            has been canceled.</p>
        <p>This deal was associated with user email: <strong>{{ $userEmail }}</strong>.</p>
        <p>Please review this update and take necessary action.</p>
        {{-- <p>Please open the deal link if you want to rejoin.</p>
        <p><a href="{{ url('/deal-detail/' . $orderItem->product_name . '/' . base64_encode($orderItem->product->id)) }}">Rejoin the Deal</a></p> --}}
    @endif

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>
</body>

</html>
