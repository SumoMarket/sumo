@extends('user.layouts.app')
@section('metas')
    <title>Notification</title>
@endsection
@section('containt')
<main>
    <div class="broker-wrap transactions-wrap">
        <div class="profile-inner">
            <h1>Notifications</h1>
        </div>
        <div class="notifications-table">
            <table id="notification_table">
     
            </table>
        </div>
    </div>
</main>

   

<script>
    $(document).ready(function (){

        $.ajax({
            // cache: false,
            url: '{{route("user.getnotification")}}',
            type: 'get',
            dataType: 'json',
           // data: formData,//form.serialize()
            processData: false,
            contentType: false,
            success: function (res) {
              console.log('res',res);
            if(res.status == 200)
            {
                let list = '';
                res.data.map((item, index)=>{

                    console.log(item); 
                    let d = new Date(item.created_at);
                    list+=`
                    <tr>
                        <td>
                            <div class="description-in">
                                <div class="description-in-image">

                                
                                    <img src="${item.image ==null || item.image ==""  ? '/dist/build/img/credit-card.png' : '/broker/upload/images/'+item.image}" alt="">
                                </div>
                                <div class="description-in-text">
                                    <h1>${item.title}</h1>
                                    <p>${item.description}</p>
                                    <p><b>${d.getDate()}/${d.getMonth()+1}/${d.getFullYear()} ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')} </b></p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    `
                });

                $('#notification_table').html(list);

            }else{
              $.each(res.errors, function (field_name,error) {
              toastr.error(error);
              });
            }
            },
            error: function (result) {
              alert(result);
            }
          });
    });
</script>

<script>
    $(document).ready(function(){
        // toastr.success('sdfgfdgfd');
        $('.loading').hide()
    })
</script>








@endsection