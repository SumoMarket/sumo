<!DOCTYPE html>


<html>


<head>


    <title>{{ $mailData['title'] }}</title>


</head>


<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <p><strong style="font-size: 16px">Hello {{ $mailData['user']->first_name ?? '' }}
            {{ $mailData['user']->last_name ?? '' }},</strong></p>
    <p> Its happening. We are thrilled to share some good news with you! That deal you registered your interest in on
        Sumo.Market? Its happening and you've secured your place. Everything has been sold and we're all set to move
        forward!</p>
    <p> We want to take a moment to thank you for joining us. It's because of members like you that we can bring these
        amazing deals to life to change the way people shop!</p>
    <p> What happens next: The Broker will receive any money as agreed in the Deal terms, this could be anything from 0%
        to 100%. The Broker will then fulfil the Deal. Once the Broker has fulfilled the deal you’ll be notified.</p>
    <p> Please note as a Buyer once you have been notified that the Deal has been fulfilled you have 14 days to
        disagree. If you have not responded within the 14 days we’ll assume that you are satisfied with the deal and
        we’ll pay the Broker any outstanding money. The default rating of 5* will be used if members don’t rate other
        members.</p>
    <p> But, meanwhile the whole team involved with the deal can engage with each other on the same Deal in the Forum at
        the bottom of the Deal page. Its quite common for the teams to have similar interests, insights and concerns
        which are not always related to the specific product. Its a good place to discuss future deals and products with
        people having similar interests.</p>
    <p> Feel free to browse Sumo.Market for more exciting Deals.</p>
    <p> Once again, congratulations on your deal. Here's to more successful ventures together!</p>

    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>





</body>


</html>
