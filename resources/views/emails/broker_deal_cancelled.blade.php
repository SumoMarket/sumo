<!DOCTYPE html>
<html>
<head>
    <title>Deal Cancellation Notification</title>
</head>
<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">

   <!-- <h2>Deal Cancellation Notification</h2> -->

    <p><strong style="font-size: 16px">Hello   {{ $brokerName }},</strong></p>
    <p>A buyer has opted out of the following deal:</p>
    <p><strong> Deal Details</strong>:</hp>
    <p><strong>Product:</strong> <a href="{{ $productUrl }}">{{ $productName }}</a></p>
    <p><strong>Cancelled By User:</strong> {{ $description_email }}</p>
    <p>No stress—this happens. If you’d like to adjust your approach or get more buyers on board, consider speeding up the deal by telling more people or engaging with your audience in the forum.</p>
    <p>If you have any questions or need support, we’re here.</p>
    <p><strong>The Sumo Team</strong></p>
    <!--<p><strong>{{ config('app.name') }}</strong></p>-->

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>

</body>
</html>

