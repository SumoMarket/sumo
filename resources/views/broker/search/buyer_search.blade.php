@foreach($data as $index=>$val)
<tr>
    <td>{{$index +1}}.</td>
    <td class="pdf-icn">
        <img src="Admin/images/icon17.png" alt="">
    </td>
    <td>{{$val->first_name}}</td>
    <td>{{$val->last_name}}</td>
    <td>{{$val->phone}}
    </td>
    <td>{{$val->email}}</td>
    <td>{{$val->address}}</td>
    <td>rating</td>
    <td>1</td>
    <td>1</td>
    <td>Nov 01, 2022</td>
    <td>
        <a href=""><img src="admin/images/remove.png" alt=""></a>
        <a href=""><img src="admin/images/disable.png" alt=""></a>
        <a type="button" class="show-modal" data-toggle="modal" data-target="#myModal-2">
            <img src="admin/images/trash.png" alt="">
        </a>
    </td>
</tr>
@endforeach