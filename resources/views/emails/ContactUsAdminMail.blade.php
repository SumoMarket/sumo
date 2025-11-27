<!DOCTYPE html>


<html>


<head>


    <title>Sumo ContactUs Query</title>


</head>


<body style="font-size: 14px; font-family: Arial, sans-serif; color: #000;">


    <h1>Sumo ContactUs Query</h1>





    <table>


        <tr>


            <th>name</th>


            <td>{{ $mailData['name']??'' }}</td>


        </tr>


        <tr>


            <th>email</th>


            <td>{{ $mailData['email']??'' }}</td>


        </tr>


        <tr>


            <th>phone</th>


            <td>{{ $mailData['phone']??'' }}</td>


        </tr>


        <tr>


            <th>subject</th>


            <td>{{ $mailData['subject']??'' }}</td>


        </tr>


        <tr>


            <th>message</th>


            <td>{{ $mailData['message']??'' }}</td>


        </tr>


    </table>











    <p>Warm regards,<br>
        The Sumo Team</p>

    <br>

    <a href="https://sumo.market" target="_blank">
        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="Sumo Logo" style="height: 50px;" />
    </a>


</body>


</html>
