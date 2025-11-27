<!DOCTYPE html>
<html>
<head>
    <title>Welcome to Sumo.Market!</title>
</head>

    <body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


        <p><strong style="font-size: 16px">Hello {{ $mailData['user']->first_name??'' }} {{ $mailData['user']->last_name??'' }},</strong></p>

        <p> We hope this message finds you well. We're reaching out with an important update regarding the deal you joined on Sumo.Market. [{{ $mailData['deal_name']->product_name??'' }}] </p>
        <p>Upon reaching our 100% sold target for the deal, we attempted to charge your card, but unfortunately, the transaction was declined. As a result, the deal couldn't be triggered. </p>
        <p>To ensure you benefit from this incredible deal, please urgently rectify the card issue and rejoin the deal. However, we'd like to remind you that spots are filling up fast. Given the nature of our platform, it's on a first-come, first-served basis, and we'd hate for you to miss out.</p>
        <p>Time is of the essence. We value your participation, and we're eager to have you back on board for this deal.
        {{-- <p>Warm regards,</p>
        <p>The Sumo.Market Team</p> --}}

        <p>Warm regards,<br>
            The Sumo Team</p>

        <br>

        <a href="https://sumo.market" target="_blank">
            <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
        </a>


    </body>
</html>
