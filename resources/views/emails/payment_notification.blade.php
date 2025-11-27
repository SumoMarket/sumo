<!DOCTYPE html>
<html>
<head>
    <title>Payment Notification</title>
</head>
<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">
    <p><strong style="font-size: 16px">Hello {{ $firstName }},</strong></p>
    <p>Just a heads-up: the hold on your <a href="{{ $productUrl }}" target="_blank">{!! $productName !!}</a> for amount {{ $currency }} {{ number_format($charge->amount / 100, 2) }} has expired. That means the amount temporarily secured on your credit card has now been fully released back to your available balance.</p>
    <p>  To be clear:</br>
    ✅ No money was taken—this was simply a hold to reserve your place.</br>
    ✅ Reauthorizing won’t charge you, but it ensures you stay in.</br>
    ✅ You’re in control—if the deal hasn’t triggered, you can still withdraw anytime.</br>
    </p>
    <p>Why now? </br>
    Sumo is about smart buying, not just spending—and this deal is likely one of the best you’ll see. It’s up to you, but once the deal is gone, it’s gone. Reauthorizing keeps your spot open, just in case.</p>
   <p><strong>Reactivate now to stay in: </strong></p>
       <p> <strong>Reactivate Your Deal</strong>: <a href="{{ $productUrl }}" target="_blank">{!! $productName !!}</a></p>

    <p>If you need anything, we’re here. </p>
   {{-- <!-- <p><strong>Transaction ID:</strong> {{ $charge->id }}</p>
    <p><strong>Amount:</strong> ${{ number_format($charge->amount / 100, 2) }}</p>
    <p><strong>Product Name:</strong> <a href="{{ $productUrl }}" target="_blank">{!! $productName !!}</a></p>
    <p><strong>Product URL:</strong> <a href="{{ $productUrl }}">{{ $productUrl }}</a></p>
    <p><strong>Description:</strong> {{ $charge->description }}</p>
    <p>Status: {{ $status }}</p>  --> --}}

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>
</body>
</html>
