<!DOCTYPE html>
<html>

<head>
    <title>Deal Status</title>
</head>

<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">
    <p><strong style="font-size: 16px">Hello {{ $user }} </strong></p>

    @if ($isToBeCollected)
        <p>Your deal is ready to be collected. Click the link below to view your deal:</p>
        <p><a href="{{ url('/deal-detail/' . $product_name . '/' . $deal_id) }}">View Deal</a></p>

        @if (!empty($collection_address))
            <p><strong>Collection Address:</strong> {{ $collection_address }}</p>
        @endif
    @else
        <p>Your deal is being delivered via courier.</p>

        @if (!empty($tracking_no))
            <p><strong>Tracking Number:</strong> {{ $tracking_no }}</p>
        @endif

        @if (!empty($delivery_invoice) && $delivery_address_edited)
            <p><strong>Delivery Invoice:</strong></p>
            <p><img src="{{ asset('broker/upload/images/' . $delivery_invoice) }}" alt="Deal Image" width="200" /></p>
        @endif
    @endif

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{ asset('broker/images/sumo-logo.png') }}" alt="Sumo Logo" style="height: 50px;" />
    </a>
    {{-- </body>
    </html> --}}

</body>

</html>
