<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <title>FAQ's | SUMO</title>

  @include('frontend.include.head')

</head>

<body>
  <div class="loading" style="display:none;"></div>
  <input type="hidden" id="base_url" value="{{config('app.base_url')}}">

  <script>
    const base_url = document.getElementById('base_url').value;
  </script>
  <!-- Header-Section -->

  @include('frontend.include.header')

  <div class="page-bg">

    <div class="page-banner bg-transparent pb-0">

      <h1 style="color:#DFFECD;">Frequently Asked Questions</h1>

      <form id="faq_search">

        <label for="">

          <input type="text" id="search" placeholder="Search">

          <button type="submit"><i class="far fa-search"></i></button>

        </label>

        <div class="faq-search-dropdown d-none" >
          <!-- <div class="faq-search-list">
            <h2>About</h2>
            <h3>What is Lorem Ipsum?</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia a
              accusantium iusto. Sequi saepe consequatur at eius accusantium quia nostrum.</p>
          </div> -->
        </div>

      </form>

    </div>

    <img src="{{asset('frontend/images/page-bg/faq-bg.jpg')}}" alt="">

  </div>

  <!-- Header-Section -->

  <!-- Main-Section -->

  <main>

    <!-- Market-Place-Section -->

    <div class="faq-wrapper">

      <div class="container">

        <div class="row">

          <div class="col-lg-12 col-md-12">

            <div class="experience-tabs">

              <!-- TABS -->

              <ul class="nav nav-tabs" id="myTab" role="tablist">

                <button id="click-left" class="tabs-btn btn-left"><i class="far fa-angle-left"></i></button>

                <li class="nav-item">
                  @if (empty(Request::get('faq_id')))
                  <a class="nav-link  active" id="bestseller-tab" href="faq?faq_id={{$faq_buyer_first->title}}&faq_for=buyer">

                    @else

                    <a class="nav-link  {{Request::get('faq_for')=='buyer'?'active':''}}" id="bestseller-tab" href="faq?faq_id={{$faq_buyer_first->title}}&faq_for=buyer">
                      @endif
                      <!-- <a class="nav-link active" id="bestseller-tab" data-toggle="tab" href="#tab-1" role="tab" aria-controls="bestseller" aria-selected="true"> -->

                      Frequently Asked Questions for Buyers

                    </a>

                </li>

                <li class="nav-item">

                  <a class="nav-link {{Request::get('faq_for')=='broker'?'active':''}}" id="bestseller-tab" href="faq?faq_id={{$faq_broker_first->title}}&faq_for=broker&redirected=true">
                    <!-- <a class="nav-link" id="bestseller-tab" data-toggle="tab" href="#tab-2" role="tab" aria-controls="bestseller" aria-selected="false"> -->

                    Frequently Asked Questions for Brokers

                  </a>

                </li>

              </ul>

              <!-- TABS -->

              <!-- TABS-CONTENT -->

              <div class="tab-content" id="myTabContent">

                <div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="bestseller-tab">

                  <div class="row">

                    <div class="col-lg-3 col-md-4">

                      <div class="faq-Categories">

                        <h1>FAQ Categories</h1>

                        <ul>

                          @if (empty(Request::get('faq_id')))

                          <li><a href="javascript:void(0)" onclick="showAccourdionBuyer('{{$faq_category[0]->title}}','{{$faq_category[0]->faq_for}}')" class="active">{{$faq_category[0]->title}} ({{$faq_category[0]->faq_count}})</a></li>

                          @php
                          $faq_category = $faq_category->forget(0);
                          @endphp
                          @endif
                          @foreach ($faq_category as $key=>$faq_cat)

                          <!-- <li ><a href="javascript:void(0)" onclick="showAccourdionBuyer(JSON.stringify('{{$faq_cat}}'))" class="{{$key==0?'active':''}}">{{$faq_cat->title}} ({{$faq_cat->faq_count}})</a></li> -->


                          <li><a href="javascript:void(0)" onclick="showAccourdionBuyer('{{$faq_cat->title}}','{{$faq_cat->faq_for}}')" class="{{Request::get('faq_id')==$faq_cat->title?'active':''}}">{{$faq_cat->title}} ({{$faq_cat->faq_count}})</a></li>

                          @endforeach

                        </ul>

                      </div>

                    </div>

                    <div class="col-lg-9 col-md-8">

                      <div class="panel-group faq-inner" id="accordion" role="tablist" aria-multiselectable="true">

                        <h5 id="heading_change">{{$request->faq_id??'About'}}</h5>

                        <!-- 1 -->

                        <span class="faq-inner-span">

                          @forelse ($faqs as $k=>$faq_c)

                          @if(!empty($faq_c))

                          <div class="panel panel-default">

                            <div class="panel-heading" role="tab" id="heading{{$k}}">

                              <h4 class="panel-title faq-titel search-value">

                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{$k}}" aria-expanded="false" aria-controls="collapse" class="">

                                  {{$faq_c->title ?? ''}}

                                </a>

                              </h4>

                            </div>

                            <div id="collapse{{$k}}" class="panel-collapse in collapse" role="tabpanel" aria-labelledby="heading{{$k}}" style="">

                              <div class="panel-body faq-body">

                                <p> {{$faq_c->sub_title ?? ''}}</p>

                                <div class="faq-body-right">

                                  <div class="faq-body-inner">

                                    <img src="{{asset('admin/faq-image-video/'.$faq_c->image)}}" alt="">

                                  </div>

                                  <div class="faq-body-inner">

                                    <div class="vid-sec video-section">

                                      <div class="position-relative">

                                        <video loop>

                                          <source type="video/mp4" src="{{asset('admin/faq-image-video/'.$faq_c->video)}}">

                                          <source type="video/ogg" src="{{asset('admin/faq-image-video/'.$faq_c->video)}}">

                                        </video>

                                        <span class="play-btn" style="visibility: visible;"><img src="{{asset('frontend/images/faq/play-btn.png')}}" alt=""></span>

                                      </div>

                                    </div>

                                  </div>



                                </div>

                              </div>

                            </div>

                          </div>

                          @endif

                          @empty



                          @endforelse

                        </span>

                      </div>

                    </div>

                  </div>

                </div>
                <div class="tab-pane fade" id="tab-2" role="tabpanel" aria-labelledby="bestseller-tab">
                  <div class="row">
                    <div class="col-lg-3 col-md-4">
                      <div class="faq-Categories">
                        <h1>FAQ Categories</h1>
                        <ul>
                          @foreach ($faq_category as $key=>$faq_cat)
                          <li><a href="javascript:void(0)" onclick="showAccourdionBuyer('{{$faq_cat->title}}','0')" class="{{$key==0?'active':''}}">{{$faq_cat->title}} ({{$faq_cat->faq_count}})</a></li>
                          <!-- <li><a href="javascript:void(0)" onclick="showAccourdionBroker(JSON.stringify('{{$faq_cat}}'))" class="{{$key==0?'active':''}}">{{$faq_cat->title}} ({{$faq_cat->faq_count}})</a></li> -->
                          @endforeach
                        </ul>
                      </div>
                    </div>
                    <div class="col-lg-9 col-md-8">
                      <div class="panel-group faq-inner" id="accordion" role="tablist" aria-multiselectable="true">
                        <h5 id="heading_changee">About</h5>
                        <span class="faq-inner-span-broker">
                          @forelse ($faqs as $k=>$faq_c)
                          @if(!empty($faq_c))
                          <div class="panel panel-default">
                            <div class="panel-heading" role="tab" id="heading{{$k}}">
                              <h4 class="panel-title faq-titel search-value">
                                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{$k}}" aria-expanded="false" aria-controls="collapse" class="">
                                  {{$faq_c->title ?? ''}}
                                </a>
                              </h4>
                            </div>
                            <div id="collapse{{$k}}" class="panel-collapse in collapse" role="tabpanel" aria-labelledby="heading{{$k}}" style="">

                              <div class="panel-body faq-body">

                                <p> {{$faq_c->sub_title ?? ''}}</p>

                                <div class="faq-body-right">
                                  <div class="faq-body-inner">
                                    <img src="{{asset('admin/faq-image-video/'.$faq_c->image)}}" alt="">

                                  </div>
                                  <div class="faq-body-inner">
                                    <div class="vid-sec video-section">
                                      <div class="position-relative">
                                        <video loop>
                                          <source type="video/mp4" src="{{asset('admin/faq-image-video/'.$faq_c->video)}}">
                                          <source type="video/ogg" src="{{asset('admin/faq-image-video/'.$faq_c->video)}}">

                                        </video>

                                        <span class="play-btn" style="visibility: visible;"><img src="{{asset('frontend/images/faq/play-btn.png')}}" alt=""></span>

                                      </div>

                                    </div>

                                  </div>



                                </div>

                              </div>

                            </div>

                          </div>

                          @endif

                          @empty

                          @endforelse

                        </span>

                      </div>

                    </div>

                  </div>

                </div>

              </div>





              <!-- TABS-CONTENT -->

            </div>

          </div>

          <div class="col-lg-12">

            <div class="bestseller-btn">

              Still have questions?

              <a href="/contact-us">Contact Us</a>

            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- Market-Place-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->
  @include('frontend.include.footer')

  <script>
    // showAccourdionBuyer=(e)=>{

    //   console.log(JSON.parse(e));

    //   let accordions = ` `;

    //   let dattta = JSON.parse(JSON.parse(e));

    //   console.log('dattta',dattta);

    //   $('#heading_change').html(dattta.title)

    //   dattta.faq?.map((item, index)=>{

    //       accordions += `

    //       <div class="panel panel-default">

    //         <div class="panel-heading" role="tab" id="heading${index}">

    //           <h4 class="panel-title faq-titel">

    //           <a class="" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse${index}" aria-expanded="true" aria-controls="collapse4" class="">

    //             ${item.title}

    //           </a>

    //           </h4>

    //         </div>

    //         <div id="collapse${index}" class="panel-collapse in collapse " role="tabpanel" aria-labelledby="heading${index}" style="">

    //           <div class="panel-body faq-body">

    //             <p>${item.sub_title}</p>

    //             <div class="faq-body-right">

    //               <div class="faq-body-inner">

    //                 <img src="admin/faq-image-video/${item.image}" alt="">

    //               </div>

    //               <div class="faq-body-inner">

    //                 <div class="vid-sec video-section">

    //                   <div class="position-relative">

    //                     <video loop>

    //                       <source type="video/mp4" src="admin/faq-image-video/${item.video}">

    //                       <source type="video/ogg" src="admin/faq-image-video/${item.video}">

    //                     </video>

    //                     <span class="play-btn" style="visibility: visible;"><img src="frontend/images/faq/play-btn.png" alt=""></span>

    //                   </div>

    //                 </div>

    //               </div>

    //             </div>

    //           </div>

    //         </div>

    //       </div>

    //      `;

    //     });

    //     $('.faq-inner-span').html(accordions);

    // }


    $(document).ready(function() {
        var urlParams = new URLSearchParams(window.location.search);

        if (urlParams.has("redirected")) {
            console.log("Redirect prevented: already redirected via URL param");
            return;
        }

        var faq_id = '{{$faq_buyer_first->title}}';
        var faq_for = '{{$faq_buyer_first->faq_for}}';

        console.log("Redirecting to:", base_url + `faq?faq_id=${faq_id}&faq_for=${faq_for == 0 ? 'broker' : 'buyer'}&redirected=true`);
        $('.loading').show();

        window.location.href = base_url + `faq?faq_id=${faq_id}&faq_for=${faq_for == 0 ? 'broker' : 'buyer'}&redirected=true`;
    });



    function showAccourdionBuyer(faq_id, faq_for) {
      console.log('faq_id', faq_id);
      console.log('faq_for', faq_for);
      window.location.href = base_url + `faq?faq_id=${faq_id}&faq_for=${faq_for==0?'broker':'buyer'}&redirected=true`;
    }
  </script>

  <script>
    showAccourdionBroker = (e) => {

      console.log(JSON.parse(e));

      let accordions = ` `;

      let dattta = JSON.parse(JSON.parse(e));

      console.log('dattta', dattta);

      $('#heading_changee').html(dattta.title)

      dattta.faq?.map((item, index) => {

        accordions += `

          <div class="panel panel-default">

            <div class="panel-heading" role="tab" id="heading${index}">

              <h4 class="panel-title faq-titel">

              <a class="" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse${index}" aria-expanded="true" aria-controls="collapse4" class="">

                ${item.title}

              </a>

              </h4>

            </div>

            <div id="collapse${index}" class="panel-collapse in collapse " role="tabpanel" aria-labelledby="heading${index}" style="">

              <div class="panel-body faq-body">

                <p>${item.sub_title}</p>

                <div class="faq-body-right">

                  <div class="faq-body-inner">

                    <img src="admin/faq-image-video/${item.image}" alt="">

                  </div>

                  <div class="faq-body-inner">

                    <div class="vid-sec video-section">

                      <div class="position-relative">

                        <video loop>

                          <source type="video/mp4" src="admin/faq-image-video/${item.video}">

                          <source type="video/ogg" src="admin/faq-image-video/${item.video}">

                        </video>

                        <span class="play-btn" style="visibility: visible;"><img src="frontend/images/faq/play-btn.png" alt=""></span>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

         `;

      });

      $('.faq-inner-span-broker').html(accordions);

    }
  </script>


  <script type='text/javascript'>
    // $('#search').keyup(function() {

    //   var value = $(this).val().toLowerCase();

    //   $('.search-value').each(function() {

    //     var lcval = $(this).text().toLowerCase();

    //     if (lcval.indexOf(value) > -1) {

    //       $(this).show();

    //     } else {

    //       $(this).hide();

    //     }

    //   });

    // });


    $('#search').keyup(function() {
      var search_key = $(this).val().toLowerCase();

      if(search_key.length <= 0)
      {
        $('.faq-search-dropdown').addClass('d-none')
      }

      $.ajax({
        // cache: false,
        url: `/FQSearch`,
        type: 'POST',
        dataType: 'json',
        data: JSON.stringify({
          search_key
        }), //formData,//form.serialize()
        processData: false,
        contentType: "application/json; charset=utf-8",
        success: function(res) {
          console.log('res', res);
          if (res.status == 200) {

            let html = '';

            let faq =  res.data;
            if(faq.length > 0){
              $('.faq-search-dropdown').removeClass('d-none');
            faq.map((item,index)=>{
              // console.log(item);
              html+=`
                    <div class="faq-search-list">
                      <h2>${item?.faq_category?.title}</h2>
                      <h3>${item?.title}</h3>
                      <p>${item?.sub_title}</p>
                    </div>
                  `;

            });
          }else{
            $('.faq-search-dropdown').addClass('d-none')
          }



                $('.faq-search-dropdown').html(html);


          } else {
            // $.each(res.errors, function(field_name, error) {
            //   toastr.error(error);
            // });
            $('.faq-search-dropdown').addClass('d-none')
          }
        },
        error: function(result) {
          alert(result);
        }
      });


    });
  </script>
  <style>
    /* Absolute Center Spinner */


    /* @media (max-width:1366px) { */

    .loading {

        position: fixed;

        z-index: 9999;

        height: 2em;

        width: 2em;

        overflow: show;

        margin: auto;

        top: 0;

        left: 0;

        bottom: 0;

        right: 0;

    }



    /* Transparent Overlay */

    .loading:before {

        content: '';

        display: block;

        position: fixed;

        top: 0;

        left: 0;

        width: 100%;

        height: 100%;

        background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));



        background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

    }



    /* :not(:required) hides these rules from IE9 and below */

    .loading:not(:required) {

        /* hide "loading..." text */

        font: 0/0 a;

        color: transparent;

        text-shadow: none;

        background-color: transparent;

        border: 0;

    }



    .loading:not(:required):after {

        content: '';

        display: block;

        font-size: 10px;

        width: 1em;

        height: 1em;

        margin-top: -0.5em;

        -webkit-animation: spinner 150ms infinite linear;

        -moz-animation: spinner 150ms infinite linear;

        -ms-animation: spinner 150ms infinite linear;

        -o-animation: spinner 150ms infinite linear;

        animation: spinner 150ms infinite linear;

        border-radius: 0.5em;

        -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

        box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

    }



    /* Animation */



    @-webkit-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @-moz-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @-o-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    /* } */
</style>
</body>

</html>
