@foreach($data as $index=>$val)

<tr>

    <td>{{$index +1}}.</td>

    <td>{{$val->first_name}}</td>

    <td>{{$val->date_time}}</td>

    <td>{{$val->date_time}}</td>

    <td> Loream</td>

    <td>Views</td>

    <td> <img src="{{ asset('admin/banner-image/2693.png')}}" width="50px" height="50px" alt=""></td>

    <td> <img src="{{ asset('admin/banner-image/2693.png')}}" width="50px" height="50px" alt=""></td>

    <td>

        <video width="70" height="70" controls autoplay>

            <source src="{{ asset('admin/banner-image/7688.mp4')}}" type="video/mp4">

            <source src="{{ asset('admin/banner-image/7688.mp4')}}" type="video/ogg">

        </video>

    </td>

    <td> </td>

    <td>

        <p>Approve</p>

        <p>Decline</p>

    </td>

    <td>Verified</td>

</tr>

@endforeach
