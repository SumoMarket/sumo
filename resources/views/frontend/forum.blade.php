<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <title>Deal Detail | SUMO</title>
  @include('frontend.include.head')
  @include('frontend.include.tost')

  <style>
    #qlist {

      display: none;
      width: 100%;
      min-height: 150px;
      height: auto;
      border: 1px solid #dddddd;
      border-top: 0;
      border-radius: 0px 0px 10px 10px;
      padding: 10px;
      background: #ebf9ff;
      color: #000;
      font-size: 15px;
      font-weight: 500;
      margin-left: 0;
      margin-top: 0;
      margin-bottom: 0;
    }

    #qlist li {
      margin-bottom: 6px;
    }

    #qlist a {
      color: #000;
    }

    .comment-hidee {
      display: none;
    }

    .comment-hide {
      display: none;
    }
  </style>
</head>

<body>

  <input type="hidden" id="base_url" value="{{config('app.base_url')}}">

  <script>
    const base_url = document.getElementById('base_url').value;
  </script>

  <!-- Header-Section -->

  <header>

    <!-- WEB-HEADER -->

    <!-- Top-Strip -->

    <div class="top-strip">

      <div class="container">

        <div class="row align-items-center">

          <div class="col-lg-12 col-md-12">

            <div class="top-inner justify-content-start">

              <div class="top-inner-back">
        
                <a href="{{url()->previous()==url()->current()?route('getExploreDeals'):url()->previous()}}"><i class="fal fa-long-arrow-left"></i></a>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- Top-Strip -->

  </header>

  <!-- Header-Section -->

  <!-- Main-Section -->

  <main>

    <!-- Page-Section -->

    <div class="terms-page">

      <div class="container">

        <div class="row">

          <div class="col-lg-9 col-md-7">

            <div class="fourm-wrap">

              <!-- LEFT-SECTION -->

              <div class="single-product">

                <h1>{{$product->product_name ??''}}</h1>

                <div class="product-image">
                  <div class="product-image-main border-0">

                    <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt="" id="product-main-image">

                  </div>

                  <div id="pro-slider-2" class="product-image-slider owl-carousel">

                    @forelse ($product->product_images as $images)
                    <img src="{{asset('broker/upload/images/'.$images->image)}}" alt="" class="image-list border-0">
                    @empty
                    @endforelse

                  </div>

                </div>

                <div class="price-detail-botm product-deal">

                  <p>{{$product->product_description ??''}}</p>

                </div>

              </div>

              <!-- LEFT-SECTION -->

              <!-- RIGHT-SECTION -->

              <div class="deal-detail-right-in-blu mt-0">

                <!-- FILTER-BTN -->

                <div class="broker-details-comment-btns">

                  <ul>

                    {{-- <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-0" value="All" checked><label for="filter-0" class="catTab">All </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-1" value="pricing"><label for="filter-1" class="catTab">Pricing </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-2" value="technical"><label for="filter-2" class="catTab">Technical </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-3" value="delivery"><label for="filter-3" class="catTab">Delivery </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-4" value="warranty"><label for="filter-4" class="catTab">Warranty </label></li> --}}



                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-0" value="All" checked><label for="filter-0" class="catTab">All </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-1" value="discussion"><label for="filter-1" class="catTab">Discussion </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-2" value="product"><label for="filter-2" class="catTab">Product details </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-3" value="deal"><label for="filter-3" class="catTab">Deal details </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-4" value="fulfillment"><label for="filter-4" class="catTab">Fulfillment </label></li>

                    <li><input type="radio" name="catTab" onclick="SearchQuestion('', '{{$product->id}}')" id="filter-4" value="other"><label for="filter-4" class="catTab">Other </label></li>
                  </ul>

                  <form action="">

                    <label for="">

                      <input type="text" placeholder="Search" onkeyup="SearchQuestion(this, '{{$product->id}}')">

                      <button type="button">

                        <i class="far fa-search"></i>

                      </button>

                    </label>

                  </form>
                </div>
                <!-- FILTER-BTN -->
                <!-- SELLER-REPLY -->
                <div id="chats_append">
                </div>

              </div>

              <!-- RIGHT-SECTION -->

            </div>

          </div>

          <div class="col-lg-3 col-md-5">

            <div class="related-questions">

              <div class="broker-details-comment-add-comment mt-0">

                <div class="broker-details-comment-add-comment-img">

                  <img src="{{asset(!empty(auth_user()->profile_image)?'/broker/upload/images/'.auth_user()->profile_image :'user/images/profile.png')}}" alt="">
                </div>

                <form action="">

                  <label for="">

                    <!-- <input type="text" placeholder="What do you want to ask or share"> -->
                    <div class="related-questions-btn">

                      <!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#add-question-popupp" data-dismiss="modal"><img src="/frontend/images/post-edit.png" alt="">What do </a> -->
                      <input type="text" data-toggle="modal" data-target="#add-question-popupp" data-dismiss="modal" placeholder="What do you want to ask or share">
                    </div>
                  </label>

                </form>

              </div>

              <div class="related-questions-btn">
                <a href="javascript:void(0);" data-toggle="modal" data-target="#add-question-popupp" data-dismiss="modal"><img src="/frontend/images/post-edit.png" alt="">Post</a>
              </div>

              <div class="related-questions-list">

                <h1>Related questions</h1>

                <ul id="related_question">

                </ul>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- Page-Section -->

  </main>



  <!-- Main-Section -->

  <div class="modal-box">

    <div class="modal fade" id="add-question-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <h1>Add Question or Post</h1>

                  <form id="post_form">


                    <input type="text" placeholder="Write your question here." autocomplete="off" name="post_title">

                    <textarea placeholder="Lorem Ipsum is simply dummy text of" name="post_description"></textarea>

                    <label class="share-detail-file">

                      <img src="{{asset('frontend/images/question-upload.png')}}" alt="">

                      <input type="file" name="image" id="image">

                    </label>

                    <label class="share-detail-buttons">

                      <button type="button" data-dismiss="modal" aria-label="Close">Cancel</button>

                      <button type="submit" class="active">Submit</button>

                      <!-- <button type="submit" class="active" data-toggle="modal" data-target="#add-question-submit-popup" data-dismiss="modal">Submit</button> -->

                    </label>

                  </form>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- what do -->
  <div class="modal-box">

    <div class="modal fade" id="add-question-popupp" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <h1>Add Question or Post</h1>

                  <form id="post_formm">

                    <select name="catTab" id="catTab">
                      <!-- <option value="pricing">Pricing</option>
                      <option value="technical">Technical</option>
                      <option value="delivery">Delivery</option>
                      <option value="warranty">Warranty</option> -->

                      <option value="discussion">Discussion</option>
                      <option value="product">Product details</option>
                      <option value="deal">Deal details</option>
                      <option value="fulfillment">Fulfillment</option>
                      <option value="other">Other</option>

                    </select>

                    <!-- <input type="text" placeholder="Search"  name="search_question"> -->

                    <input type="text" id="qsearch-value" placeholder="Write your question here." autocomplete="off" name="post_title">

                    <!-- <textarea placeholder="Lorem Ipsum is simply dummy text of" name="post_description">
                 

                    </textarea> -->

                    <ul id="qlist">
                    </ul>

                    <label class="share-detail-file">

                      <img src="{{asset('frontend/images/question-upload.png')}}" alt="">

                      <input type="file" name="image" id="image">

                    </label>

                    <label class="share-detail-buttons">

                      <button type="button" data-dismiss="modal" aria-label="Close">Cancel</button>

                      <button type="submit" class="active">Submit</button>

                      <!-- <button type="submit" class="active" data-toggle="modal" data-target="#add-question-submit-popup" data-dismiss="modal">Submit</button> -->

                    </label>

                  </form>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>
  <!-- what do -->

  <!-- <script>
  $(document).ready(function() {
  $("#qsearch-value").keyup(function() {


  });
})
</script> -->

  <script>
    $(document).ready(function() {
      $("#qsearch-value").keyup(function() {
        var searchvalue = $(this).val();
        var ProductId = `{{$product->id}}`;
        // if (searchvalue != "" && ProductId) {
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          url: "/question-search",
          type: "POST",
          data: {
            searchvalue: searchvalue,
            ProductId: ProductId,
          },
          cache: false,
          success: function(dataResult) {

          
            let related_quess = '';
            let  dataResults =  dataResult.data;
            console.log(dataResult)
            dataResults?.map((ques, indx) => {
              related_quess += `<li><a href="#" onclick="scrollSection('${ques.id}')">${ques.post_title ??''}</a></li>`
            });
            console.log('checkkk',dataResult)
            if(dataResults.length==0){
              $('#qlist').css("display","none")
            }else{
              $('#qlist').css("display","block").html(related_quess)

            }
            // return chats;
            //$('#chats_append').html(chats)

            // $('#qlist').html(related_quess)
          }
        });
        // } else {
        //  // alert('Please fill all the field !');
        // }
      });
    });
  </script>




  <div class="modal-box">

    <div class="modal fade" id="add-question-submit-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <!-- <img src="images/check.png" alt=""> -->

                  <h1>Submitted Successfully!</h1>

                </div>

                <form action="" class="share-detail-form align-items-center">

                  <input type="button" value="Ok" class="share-detail-btn w-auto" data-toggle="modal" data-dismiss="modal">

                </form>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  @include('frontend.include.footer')
  <script>
    const user = '{{auth_user()->profile_image}}';

    $(document).ready(() => {

      let product_id = '{{$id}}';

      getFourmPostQuestion(product_id);
    })

    function getFourmPostQuestion(product_id) {

      $.ajax({
        // cache: false,
        url: base_url + `getfourmPostQuestion/${product_id}`,

        type: 'get',

        dataType: 'json',

        //data: formData,//form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {

          if (res.status == 200)

          {
            // window.location = '/';

            let chats = '';
            res.data?.map((item, index) => {
              let date = new Date(item.created_at);
              let datetime = Math.floor(date.getTime());
              console.log('s', index);
              console.log('itemmm  => count', item.fourm_comments[0]?.fourm_comments_reply_count);
              //       console.log('item', item.like.length);

              // console.log('itemmm',item);


              chats += `
                  <div class="broker-details-comment">

                      <div class="broker-details-comment-profile">

                        <div class="broker-details-comment-profile-img">
                          <img src="${item.user?.profile_image ? '/broker/upload/images/'+item.user.profile_image:'/user/images/profile.png'}" alt="">
                        </div>

                        <div class="broker-details-comment-profile-text">

                          <h1>${item.user?.first_name ?? '--'}<br>

                          <span>${timeSince(datetime)} Ago</span>

                          </h1>

                        </div>

                      </div>
                      <div class="broker-details-comment-uploaded-image">
                      ${item.image  ?  
                `                      
                 <img  src="${item.image ? '/broker/upload/images/'+item.image:'/user/images/profile.png'}" alt="">
                 ` 
                : ''}
                  
                      </div>

                      <b>${item.post_title ?? ''}</b>

                      <p>${item.post_description ?? ''}</p>

                      <div class="broker-details-comment-btn buyer-rep" id="likediv_${item.id}">
                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="" id="post_like">${item.like_count ?? 0}</a>
                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="" id="post_dislike">${item.dislike_count ?? 0}</a>

                          <a href="javascript:void(0);"><img src="/frontend/images/comment.png" onclick="showcomment('${item.id}')" alt=""> <span>${item.fourm_comments_count??0}</span></a>
                      </div>

                      <div class="broker-details-comment-add-comment">

                        <div class="broker-details-comment-add-comment-img">

                          <img src="${user ? '/broker/upload/images/'+user:'/user/images/profile.png'}" alt="">

                        </div>

                          <label for="">
                            <input type="text" id="comment_input_${item.id}" class="comment-hide comment-hide_${item.id}"  placeholder="Add a Comment...">
                            <button onclick="handelComment('${item.id}')" class="comment-hide comment-hide_${item.id}" >Add Comment</button>
                          </label>

                      </div>
                      <div id="comments_${item.id}">
                      `;
              item.fourm_comments?.map((p, i) => {
                console.log('comment', p);

                let subdate = new Date(p.created_at);

                let subdatetime = Math.floor(subdate.getTime());
                chats += `
                        <div class="broker-details-comment seller-reply border-0 pl-2 pr-2">
                          <div class="broker-details-comment-profile">
                            <div class="broker-details-comment-profile-img">
                              <img src="${p.user?.profile_image ? '/broker/upload/images/'+p.user.profile_image:'/user/images/profile.png'}" alt="">

                            </div>
                            <div class="broker-details-comment-profile-text">
                              <h1>${p.user?.first_name ?? '--'} <span>.</span><br>
                              <b>${timeSince(subdatetime)} ago</b>
                              </h1>

                            </div>

                          </div>

                          <p>${p.post_description}</p>

                          <div class="broker-details-comment-btn">

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="">${p.like_count ??0}</a>

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="">${p.dislike_count??0}</a>

                            <a href="javascript:void(0);" onclick="showcommentt('${p.product_id}_${p.id}')" class="reply">Reply</a>
                          </div>

                          <div class="reply-inner">
                        
                          <label for="">
                            <input type="text" id="comment_input_reply_${p.product_id}_${p.id}" class="comment-hidee"  placeholder="Add a Comment...">
                            <button onclick="reply_comment('${p.product_id}','${p.id}')" id="replybutton${p.product_id}_${p.id}"  class="comment-hidee" >Add Comment</button>
                          </label>


                          </div>
                          `;
                p.fourm_comments_reply?.map((p, i) => { // reply commet show here
                  console.log('comment', p);
                  let subdate = new Date(p.created_at);
                  let subdatetime = Math.floor(subdate.getTime());
                  chats += `
                      <div id="comments_${item.id}">
                        <div class="broker-details-comment seller-reply border-0 pl-2 pr-2">

                          <div class="broker-details-comment-profile">

                            <div class="broker-details-comment-profile-img">

                              <img src="${p.user?.profile_image ? '/broker/upload/images/'+p.user.profile_image:'/user/images/profile.png'}" alt="">                  
                            </div>
                            <div class="broker-details-comment-profile-text">
                              <h1>${p.user?.first_name ?? '--'} <span>.</span><br>
                              <b>${timeSince(subdatetime)} ago</b>
                              </h1>
                            </div>
                          </div>
                          <p>${p.post_description}</p>
                          <div class="broker-details-comment-btn">
                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="">${p.like_count ??0}</a>
                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="">${p.dislike_count??0}</a>

                            <!-- <a href="javascript:void(0);" class="reply">Reply</a> -->

                          </div>           
                          <!--div class="reply-inner">
                          <label for="">
                            <textarea placeholder="Type..." id="comment_reply_'${p.comment[0]?.id}'"> </textarea>  //yaha se kaal krna hai post comment [Vivo X90]
                            <button onclick="reply_comment('${p.id}','${p.comment[0]?.id}')">Reply</button>
                          </label>
                          </div-->
                        </div>`;
                });

                chats += `
                      
                        </div>`;

              });

              chats += `  

                        </div>

                    </div>

              `;

            });

            let related_ques = '';

            res.data?.map((ques, indx) => {

              related_ques += `<li><a href="#" onclick="scrollSection('${ques.id}')">${ques.post_title ??''}</a></li>`

            });
            // return chats;

            $('#chats_append').html(chats)

            $('#related_question').html(related_ques)

            // $('#add-question-popup').modal('hide')

          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },
        error: function(result) {

          alert(result);

        }

      });

    }
  </script>

  <script>
    handelComment = (e) => {

      console.log(e);

      // return false;
      let comment = $('#comment_input_' + e).val();

      let product_id = '{{$id}}';

      let post_id = e;

      // let post_title  = post_title;

      let post_description = comment;

      let cat_type = $("input[name=catTab]:checked").val();

      $.ajax({

        // cache: false,

        url: base_url + `fourmPostComment`,

        type: 'POST',

        dataType: 'json',

        data: JSON.stringify({
          comment,
          product_id,
          post_description,
          cat_type,
          post_id
        }), //formData,//form.serialize()

        processData: false,

        contentType: "application/json; charset=utf-8",

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {
            
            $('.comment-hide_'+post_id).hide();
            let responce = res.data;
            console.log('responce.comment[0]',responce);
            let date = new Date(responce.created_at);
            let datetime = Math.floor(date.getTime());

            let comments = `

                <div class="broker-details-comment seller-reply border-0 pl-2 pr-2">

                  <div class="broker-details-comment-profile">

                    <div class="broker-details-comment-profile-img">

                      <img src="${responce.user?.profile_image ? '/broker/upload/images/'+responce.user.profile_image:'/user/images/profile.png'}" alt="">

                    </div>

                    <div class="broker-details-comment-profile-text">

                      <h1>${responce.user?.first_name} <span>.</span><br>

                      <b>${timeSince(datetime)} Ago</b>

                      </h1>

                    </div>

                  </div>

                  <p>${responce.post_description ?? ''}</p>

                  <div class="broker-details-comment-btn">

                    <a href="javascript:void(0);" onclick="post_like('${responce.id}','${responce.comment[0]?.id}','1')" ><img src="/frontend/images/upvote.png" alt="">0</a>

                    <a href="javascript:void(0);" onclick="post_like('${responce.id}','${responce.comment[0]?.id}','2')" ><img src="/frontend/images/downvote.png" alt="">0</a>

                    <a href="javascript:void(0);" class="reply">Reply</a>

                  </div>

                </div>

            `;



            $('#comments_' + e).prepend(comments)



          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    }
  </script>

  <script>
    $("#post_form").submit(function(e) {

      e.preventDefault();

      let catTab = $("input[name=catTab]:checked").val();

      if (catTab == 'All') {

        toastr.error('Please Select Tab for post (All Not Allowed.)')

        return false

      }

      let id = '{{$id}}';

      let formData = new FormData(this);



      var files = $('#image')[0].files;

      console.log(files.length);

      if (files.length > 0) {

        formData.append('file', files[0]);

      }

      formData.append('catTab', catTab);

      formData.append('product_id', id);

      console.log(formData);

      $.ajax({

        // cache: false,

        url: base_url + `fourmPostQuestion`,

        type: 'POST',

        dataType: 'json',

        data: formData, //form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {

            $('#add-question-submit-popup').modal('show');

            getFourmPostQuestion(id);

            $('#add-question-popup').modal('hide')



          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    });
  </script>
  <!-- <script>
    $("#post_formm").submit(function(e) {

      e.preventDefault();

      let catTab = $("input[name=catTab]:checked").val();

      if (catTab == 'All') {

        toastr.error('Please Select Tab for post (All Not Allowed.)')

        return false

      }

      let id = '{{$id}}';

      let formData = new FormData(this);



      var files = $('#image')[0].files;

      console.log(files.length);

      if (files.length > 0) {

        formData.append('file', files[0]);

      }

      formData.append('catTab', catTab);

      formData.append('product_id', id);

      console.log(formData);

      $.ajax({

        // cache: false,

        url: base_url + `fourmPostQuestion`,

        type: 'POST',

        dataType: 'json',

        data: formData, //form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {
          console.log('res', res);

          if (res.status == 200)

          {

            $('#add-question-submit-popup').modal('show');

            getFourmPostQuestion(id);


            $('#add-question-popup').modal('hide')
            $('#add-question-popupp').modal('hide')


          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);



            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    });
  </script> -->

  <script>
    $("#post_formm").submit(function(e) {

      e.preventDefault();


      let id = '{{$id}}';

      let formData = new FormData(this);



      var files = $('#image')[0].files;

      console.log(files.length);

      if (files.length > 0) {

        formData.append('file', files[0]);

      }

      formData.append('product_id', id);

      $.ajax({

        // cache: false,

        url: base_url + `fourmPostQuestion`,

        type: 'POST',

        dataType: 'json',

        data: formData, //form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {
          console.log('res', res);

          if (res.status == 200)

          {

            $('#add-question-submit-popup').modal('show');
            getFourmPostQuestion(id);

            $('#add-question-popup').modal('hide')
            $('#add-question-popupp').modal('hide')


          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);



            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    });
  </script>


  <script>
    function post_like(post_id, id, islike) {

      $.ajax({

        // cache: false,

        url: base_url + `post_like_dislike`,

        type: 'POST',

        dataType: 'json',

        data: JSON.stringify({
          post_id,
          id,
          islike
        }), //form.serialize()

        processData: false,

        contentType: "application/json; charset=utf-8",

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {

            // getFourmPostQuestion(id);

            // $('#add-question-popup').modal('hide')

            // location.reload();

            let product_id = '{{$id}}';

            getFourmPostQuestion(product_id);





          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    }
  </script>





  <script>
    function SearchQuestion(e, id)

    {

      let catTab = $("input[name=catTab]:checked").val();

      let search = e.value;

      let product_id = id;



      $.ajax({

        // cache: false,

        url: base_url + `fourmPostSearch`,

        type: 'POST',

        dataType: 'json',

        data: JSON.stringify({
          product_id,
          search,
          catTab
        }),

        processData: false,

        contentType: "application/json; charset=utf-8",

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {

            let chats = '';

            res.data?.map((item, index) => {

              let date = new Date(item.created_at);

              let datetime = Math.floor(date.getTime());

              // console.log('item',item.like.length);


              chats += `

                  <div class="broker-details-comment">

                      <div class="broker-details-comment-profile">

                        <div class="broker-details-comment-profile-img">

                          <img src="${item.user?.profile_image ? '/broker/upload/images/'+item.user.profile_image:'/user/images/profile.png'}" alt="">

                          

                        </div>

                        <div class="broker-details-comment-profile-text">

                          <h1>${item.user?.first_name ?? '--'}<br>

                          <span>${timeSince(datetime)} Ago</span>

                          </h1>

                        </div>

                      </div>
                      <div class="broker-details-comment-uploaded-image">
                      ${item.image  ? 
                             ` <img  src="${item.image ? '/broker/upload/images/'+item.image:'/user/images/profile.png'}" alt="">
                             ` : ''}
                      </div>

                      <b>${item.post_title ?? ''}</b>

                      <p>${item.post_description ?? ''}</p>

                      <div class="broker-details-comment-btn buyer-rep" id="likediv_${item.id}">
                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="" id="post_like">${item.like_count ?? 0}</a>
                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="" id="post_dislike">${item.dislike_count ?? 0}</a>
                          <a href="javascript:void(0);"><img src="/frontend/images/comment.png"  onclick="showcomment('${item.id}')" alt=""> <span>${item.fourm_comments_count??0}</span></a>
                      </div>

                      <div class="broker-details-comment-add-comment">

                        <div class="broker-details-comment-add-comment-img">

                          <img src="${user ? '/broker/upload/images/'+user:'/user/images/profile.png'}" alt="">

                        
                        </div>
                          <label for="">
                            <input type="text" id="comment_input_${item.id}" class="comment-hide comment-hide_${item.id}"  placeholder="Add a Comment...">
                            <button onclick="handelComment('${item.id}')" class="comment-hide comment-hide_${item.id}">Add Comment</button>
                          </label>
                      </div>
                      <div id="comments_${item.id}">
                              `;
              item.fourm_comments?.map((p, i) => {
                let subdate = new Date(p.created_at);
                let subdatetime = Math.floor(subdate.getTime());
                chats += `
                        <div class="broker-details-comment seller-reply border-0 pl-2 pr-2">
 
                          <div class="broker-details-comment-profile">

                            <div class="broker-details-comment-profile-img">

                              <img src="${p.user?.profile_image ? '/broker/upload/images/'+p.user.profile_image:'/user/images/profile.png'}" alt="">
                            </div>

                            <div class="broker-details-comment-profile-text">

                              <h1>${p.user?.first_name ?? '--'} <span>.</span><br>

                              <b>${timeSince(subdatetime)} ago</b>

                              </h1>

                            </div>

                          </div>

                          <p>${p.post_description}</p>

                          <div class="broker-details-comment-btn">

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="">${p.like_count ??0}</a>

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="">${p.dislike_count??0}</a>

                            <a href="javascript:void(0);" onclick="showcommentt('${p.product_id}_${p.id}')" class="reply">Reply</a>

                          </div>
                          <div class="reply-inner">
                        
                            <label for="">
                            <input type="text" id="comment_input_reply_${p.product_id}_${p.id}" class="comment-hidee"  placeholder="Add a Comment...">
                          <button onclick="reply_comment('${p.product_id}','${p.id}')" id="replybutton${p.product_id}_${p.id}"  class="comment-hidee" >Add Comment</button>
                         </label>


                        </div>
                          `;



              });



              chats += `  

                        </div>

                    </div>

              `;

            });

            let related_ques = '';

            res.data?.map((ques, indx) => {

              related_ques += `<li><a href="#" onclick="scrollSection('${ques.id}')">${ques.post_title ??''}</a></li>`

            });
            // return chats;

            $('#chats_append').html(chats)

            $('#related_question').html(related_ques)

          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    }
  </script>

  <script>
    function scrollSection(id) {
      $("#add-question-popupp").modal('hide');
      $.ajax({

        // cache: false,

        url: base_url + `fourmPostByPostId`,

        type: 'POST',

        dataType: 'json',

        data: JSON.stringify({
          id
        }),

        processData: false,

        contentType: "application/json; charset=utf-8",

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {





            let chats = '';

            res.data?.map((item, index) => {

              let date = new Date(item.created_at);

              let datetime = Math.floor(date.getTime());





              // console.log('item',item.like.length);



              chats += `

                  <div class="broker-details-comment">

                      <div class="broker-details-comment-profile">

                        <div class="broker-details-comment-profile-img">

                          <img src="${item.user?.profile_image ? '/broker/upload/images/'+item.user.profile_image:'/user/images/profile.png'}" alt="">

                          

                        </div>

                        <div class="broker-details-comment-profile-text">

                          <h1>${item.user?.first_name ?? '--'}<br>

                          <span>${timeSince(datetime)} Ago</span>

                          </h1>

                        </div>

                      </div>

                      <b>${item.post_title ?? ''}</b>

                      <p>${item.post_description ?? ''}</p>

                      <div class="broker-details-comment-btn buyer-rep" id="likediv_${item.id}">

                      

                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="" id="post_like">${item.like_count ?? 0}</a>

                          

                          <a href="javascript:void(0);" onclick="post_like('${item.id}','${item.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="" id="post_dislike">${item.dislike_count ?? 0}</a>

                          <a href="javascript:void(0);"><img src="/frontend/images/comment.png" alt=""></a>

                      

                   

                      </div>

                      <div class="broker-details-comment-add-comment">

                        <div class="broker-details-comment-add-comment-img">

                          <img src="${user ? '/broker/upload/images/'+user:'/user/images/profile.png'}" alt="">

                          

                        </div>

       

                          <label for="">

                            <input type="text" id="comment_input_${item.id}" placeholder="Add a Comment...">

                            <button onclick="handelComment('${item.id}')">Add Comment</button>

                          </label>

                    

                      </div>

                      <div id="comments_${item.id}">

                      `;

              item.fourm_comments?.map((p, i) => {

                let subdate = new Date(p.created_at);

                let subdatetime = Math.floor(subdate.getTime());



                chats += `

                        <div class="broker-details-comment seller-reply border-0 pl-2 pr-2">

                          <div class="broker-details-comment-profile">

                            <div class="broker-details-comment-profile-img">

                              <img src="${p.user?.profile_image ? '/broker/upload/images/'+p.user.profile_image:'/user/images/profile.png'}" alt="">

                              

                            </div>

                            <div class="broker-details-comment-profile-text">

                              <h1>${p.user?.first_name ?? '--'} <span>.</span><br>

                              <b>${timeSince(subdatetime)} ago</b>

                              </h1>

                            </div>

                          </div>

                          <p>${p.post_description}</p>

                          <div class="broker-details-comment-btn">

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','1')"><img src="/frontend/images/upvote.png" alt="">${p.like_count ??0}</a>

                            <a href="javascript:void(0);" onclick="post_like('${p.id}','${p.comment[0]?.id}','2')"><img src="/frontend/images/downvote.png" alt="">${p.dislike_count??0}</a>

                            <a href="javascript:void(0);" class="reply">Reply</a>

                          </div>

                        </div>`;

              });



              chats += `  

                        </div>

                    </div>

              `;

            });

            let related_ques = '';

            res.data?.map((ques, indx) => {

              related_ques += `<li><a href="#" onclick="scrollSection('${ques.id}')">${ques.post_title ??''}</a></li>`

            });

            $('#chats_append').html(chats)


          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });

    }
  </script>

  <script>
    function reply_comment(product_id, id) {
      let comment_reply = $(`#comment_input_reply_${product_id}_${id}`).val();
      // console.log(comment_reply);
      $.ajax({
        // cache: false,
        url: base_url + `fourmPostCommentReply`,
        type: 'POST',
        dataType: 'json',
        data: JSON.stringify({
          product_id,
          post_description: comment_reply,
          post_id: id
        }), //formData,//form.serialize()
        processData: false,
        contentType: "application/json; charset=utf-8",
        success: function(res) {
          console.log('res', res);
          if (res.status == 200) {

            let responce = res.data;
            getFourmPostQuestion(product_id);

          } else {
            $.each(res.errors, function(field_name, error) {
              toastr.error(error);
            });
          }
        },
        error: function(result) {
          alert(result);
        }
      });
    }
  </script>

  <script>
    function showcomment(id) {

      $(".comment-hide_"+id).toggle();
    }
  </script>
  <script>
    function showcommentt(id) {

      if (id)

        console.log(id)
      $("#comment_input_reply_" + id).toggle();
      $("#replybutton" + id).toggle();



    }
  </script>


</body>

</html>