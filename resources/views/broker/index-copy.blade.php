<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    @include('broker.include.head')
   <!--  <meta http-equiv="Content-Type"content="text/html; charset=utf-8"/>
    <meta name="viewport"content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Broker Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="{{asset('broker/css/bootstrap.min.css')}}"rel="stylesheet"type="text/css"/>
    <link href="{{asset('broker/css/bootstrap-theme.min.css')}}"rel="stylesheet"type="text/css"/>
    <link rel="stylesheet"href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="{{asset('broker/css/animation.css')}}"rel="stylesheet"type="text/css">
    <link href="{{asset('broker/font/stylesheet.css')}}"rel="stylesheet"type="text/css"/>
    <link href="{{asset('broker/css/custom.css')}}"rel="stylesheet"type="text/css"/>
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="{{asset('broker/css/style.css')}}"rel="stylesheet"type="text/css"/>
    <link href="{{asset('broker/css/responsive.css')}}"rel="stylesheet"type="text/css"/> -->
    <!-- CSS -->
  </head>
  <body>
    <!-- SIDEBAR -->
 <!--    <section id="sidebar">
      <a href="#" class="brand">
        <img src="images/sumo-logo.png" alt="">
      </a>
      <ul class="side-menu">
        <li class="active">
          <p>Profile</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/1.png" alt="">
            <span class="text">Profile</span>
          </a>
        </li>
        <li>
          <p>Verification Process</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/2.png" alt="">
            <span class="text">Verification Process</span>
          </a>
        </li>
        <li>
          <p>Deals</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/3.png" alt="">
            <span class="text">Deals</span>
          </a>
        </li>
        <li>
          <p> Payment Method</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/4.png" alt="">
            <span class="text"> Payment Method</span>
          </a>
        </li>
        <li>
          <p>Transactions</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/4.png" alt="">
            <span class="text">Transactions</span>
          </a>
        </li>
        <li>
          <p>Logout</p>
          <a href="javascript:void(0);">
            <img src="images/menu-icons/5.png" alt="">
            <span class="text">Logout</span>
          </a>
        </li>
      </ul>
    </section> -->
    @include('broker.include.sidebar')
    @include('broker.include.tost')
    <!-- SIDEBAR -->
    <!-- CONTENT -->
    <section id="content">
      <!-- NAVBAR -->
      <nav>
        <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
        <div class="admin-icon">
          <img src="{{asset('broker/images/notification.png')}}" alt="">
        </div>
      </nav>
      <!-- NAVBAR -->
      <!-- MAIN -->
      <main>
        <div class="broker-wrap">
          <div class="profile-inner">
            <h1>Broker Details</h1>
            <div class="profile-inner-img">
              <div class="profile-inner-img-prev" style="background-image: url('{{asset("broker/images/profile.png")}}');" id="imagePreview"></div>
              <label class="edit-icon" for="imageUpload">
                <img src="{{asset('broker/images/edit.png')}}" alt="">
                <input type="file" name="image" id="imageUpload" accept=".png, .jpg, .jpeg">
              </label>
            </div>
            <form action="{{route('broker_register')}}" id="fupForm" method="post" enctype="multipart/form-data">
              @csrf
              <input class="profile-inner-txt" type="text" name="broker_name" placeholder="Broker Name*">
              <input class="profile-inner-txt" type="text" name="company_name" placeholder="Company Name">
              <input class="profile-inner-txt" type="text" name="email" placeholder="Company Email*">
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="address" placeholder="Address">
                <img src="{{asset('broker/images/location.png')}}" alt="">
              </label>
              <input class="profile-inner-txt" type="text" name="webside" placeholder="Website">
              <div class="profile-inner-dropdown">
                <label for="" class="profile-inner-txt" id="custom_dropdown">
                  Select Your Documents
                  <img src="{{asset('broker/images/dropdown.png')}}" alt="">
                </label>
                <input type="hidden" name="documents" id="documents" value="">
                <div class="dropdown-list">
                  <a href="javascript:void();" onclick="$('#custom_dropdown').text('Trade licenses'); $('#documents').val('Trade licenses')">Trade licenses</a>
                  <a href="javascript:void();" onclick="$('#custom_dropdown').text('Certificates');$('#documents').val('Certificates')">Certificates</a>
                  <a href="javascript:void();" onclick="$('#custom_dropdown').text('Legal'); $('#documents').val('Legal')">Legal</a>
                </div>
              </div>
              <textarea class="profile-inner-txtarea" name="product_description" placeholder="Products and Services Description"></textarea>
              <h1>Optional - To build trust</h1>
              <p>This is private information and will not be used by Sumo and will not be passed to others by Sumo. Only the information the Broker chooses to share will be displayed. Sharing this information is to help Brokers build trust with other members, it is totally optional however before you have a good rating on Sumo buyers are more likely to trust you if they have more information. Please do not share sensitive information.</p>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="phone" placeholder="Phone Number">
                <input type="checkbox" checked>
              </label>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="broker_address" placeholder="Address">
                <input type="checkbox" checked>
              </label>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="date_of_birthday" placeholder="Date of Birth">
                <input type="checkbox">
              </label>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="work_details" placeholder="Work Details">
                <input type="checkbox">
              </label>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="text" name="school_details" placeholder="School Details">
                <input type="checkbox">
              </label>
              <label for="" class="profile-inner-txt pl-0 pr-0">
                <input class="" type="file"  name="documentId"  placeholder="I.D. Document">
                <img src="{{asset('broker/images/upload.png')}}" alt="" style="right: 35px; width: 13px;">
                <input type="checkbox">
              </label>
              <label class="profile-inner-txt w-100 h-auto border-0 p-0">
                <ul class="flex-wrap p-0 h-auto">
                  <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                    <img src="{{asset('broker/images/social-icons/1.png')}}" alt="">
                    <input type="text" class="border-0 ml-2" name="social_1" value="www.instagram/sumo.com">
                  </li>
                  <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                    <img src="{{asset('broker/images/social-icons/1.png')}}" alt="">
                    <input type="text" class="border-0 ml-2" name="social_2" value="www.instagram/sumo.com">
                  </li>
                  <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                    <img src="{{asset('broker/images/social-icons/1.png')}}" alt="">
                    <input type="text" class="border-0 ml-2" name="social_3" value="www.instagram/sumo.com">
                  </li>
                  <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                    <img src="{{asset('broker/images/social-icons/1.png')}}" alt="">
                    <input type="text" class="border-0 ml-2" name="social_4" value="www.instagram/sumo.com">
                  </li>
                </ul>
              </label>
              <label for="" class="profile-inner-buttons">
                <input type="submit" value="Edit" class="profile-inner-btn">
                <input type="submit" value="Submit"  class="profile-inner-btn submitBtn">
              </label>
            </form>
          </div>
        </div>
      </main>
      <!-- MAIN -->
    </section>
    <!-- CONTENT -->
    <!-- LOGOUT-POPUP -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content clearfix">
          <div class="modal-body">
            <div class="logout-in">
              <i class="fas fa-exclamation-triangle"></i>
              <h1>Logout</h1>
              <p>Do you want to Logout?</p>
              <form>
                <a href="dashboard-login.html"class="logout-in-btn logout-in-btn-red">Confirm</a>
                <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- LOGOUT-POPUP -->
    <!-- EDIT-POPUP -->
    <div class="modal fade"id="myModal-2"tabindex="-1"role="dialog"aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit"role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button"class="close close-btn"data-dismiss="modal"aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Edit</h1>
          </div>
          <div class="modal-body">
            <div class="edit-in">
              <form>
                <input class="edit-in_txt-2"type="text"placeholder="Carrier">
                <input class="edit-in_txt-2"type="text"placeholder="Plan Name">
                <input class="edit-in_txt-2"type="text"placeholder="HSA Provider">
                <label class="edit-in_txt-2 add-more-plan">
                  Attachment
                  <img src="{{asset('broker/images/pdf-icon.png')}}" alt="">
                  <input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">
                </label>
                <input class="login-btn edit-in_btn"type="submit"value="Update">
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- EDIT-POPUP -->
    <!-- INVITE-USERS-POPUP -->
    <div class="modal fade" id="myModal-3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Invite Users</h1>
          </div>
          <div class="modal-body">
            <div class="edit-in">
              <form>
                <input class="edit-in_txt" type="text" placeholder="First Name*">
                <input class="edit-in_txt" type="text" placeholder="Last Name*">
                <input class="edit-in_txt" type="text" placeholder="Email*">
                <input class="edit-in_txt" type="text" placeholder="Carrier*">
                <input class="edit-in_txt" type="text" placeholder="Employer*">
                <input class="edit-in_txt" type="text" placeholder="Employee ID*">
                <input class="edit-in_txt" type="text" placeholder="Employment Status*">
                <input class="edit-in_txt" type="text" placeholder="Plan*">
                <label class="edit-in_txt"><i class="fal fa-calendar"></i>
                  <input type="text" id="datepicker" placeholder="Start Date*" class="datepicker">
                </label>
                <label class="edit-in_txt"><i class="fal fa-calendar"></i>
                  <input type="text" id="datepicker-2" placeholder="Renewal Date*" class="datepicker">
                </label>
                <input class="login-btn edit-in_btn" type="submit" value="Invite">
                <a type="button" class="show-modal" data-toggle="modal" data-target="#myModal-4">Invite Multiple Users?</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- INVITE-USERS-POPUP -->
    <!-- INVITE-MULTIPLE-USERS-POPUP -->
    <div class="modal fade" id="myModal-4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Invite Multiple Users</h1>
          </div>
          <div class="modal-body">
            <div class="edit-in-2">
              <form>
                <label class="add-more-plan">
                  Import via CSV*
                  <img src="{{asset('broker/images/import.png')}}" alt="">
                  <input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">
                </label>
                <a href="#">Sample CSV Export</a>
                <input class="login-btn edit-in_btn" type="submit" value="Invite">
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- INVITE-MULTIPLE-USERS-POPUP -->
    <!-- ADD-PLAN-POPUP -->
    <div class="modal fade" id="myModal-6" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Add Plan</h1>
          </div>
          <div class="modal-body">
            <div class="edit-in-4">
              <form>
                <label>
                  Carrier
                  <input class="edit-in_txt" type="text">
                </label>
                <label>
                  Plan Name
                  <input class="edit-in_txt" type="text">
                </label>
                <label>
                  HSA Provider
                  <input class="edit-in_txt" type="text">
                </label>
                <label style="width: 100%;">
                  Upload Attachment
                  <img src="{{asset('broker/images/cloud-upload.png')}}" alt="">
                  <input class="edit-in_txt-4" title="Upload Attachment" type="file">
                </label>
                <input class="login-btn edit-in_btn" type="submit" value="Save">
                <a type="button" class="show-modal" data-toggle="modal" data-target="#myModal-7">Add Multiple Plans?</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ADD-PLAN-POPUP -->
    <!-- ADD-MULTIPLE-PLAN-POPUP -->
    <div class="modal fade" id="myModal-7" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Add Multiple Plans</h1>
          </div>
          <div class="modal-body">
            <div class="edit-in-2">
              <form>
                <label class="add-more-plan">
                  Import Plans via CSV
                  <img src="{{asset('broker/images/import.png')}}" alt="">
                  <input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">
                </label>
                <a href="#">Sample CSV Export</a>
                <input class="login-btn edit-in_btn" type="submit" value="Add Plan">
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ADD-MULTIPLE-PLAN-POPUP -->
    <!-- SUSPEND-USER-POPUP -->
    <div class="modal fade"id="myModal-13"tabindex="-1"role="dialog"aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit"role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button"class="close close-btn"data-dismiss="modal"aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <h1>Suspend User</h1>
          </div>
          <div class="modal-body">
            <div class="logout-in">
              <p>Please confirm you want to suspend the access of the selected user to ful.</p>
              <form>
                <a type="button" class="show-modal logout-in-btn logout-in-btn-red" data-toggle="modal" data-target="#myModal-14">Confirm</a>
                <a href=""type="button"class="logout-in-btn"data-dismiss="modal"aria-label="Close">Cancel</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- SUSPEND-USER-POPUP -->
    <!-- SUSPEND-SUCCESS-POPUP -->
    <div class="modal fade" id="myModal-14" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
          <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
            <!-- <h1>Add Category</h1> -->
          </div>
          <div class="modal-body">
            <div class="logout-in">
              <h1>Success!</h1>
              <p>The selected user is suspended from ful.</p>
              <form>
                <a type="button" class="logout-in-btn logout-in-btn-red" data-dismiss="modal" aria-label="Close">Ok</a>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- SUSPEND-SUCCESS-POPUP -->
    <!-- JS -->
    @include('broker.include.footerjs')

    <!-- datpicker -->
    <script>
      // $(function() {
      //   $("#datepicker").datepicker();
      // });
      // $(function() {
      //   $("#datepicker-2").datepicker();
      // });
    </script>
    <!-- datpicker -->

    <script>
      $('#fupForm').validate({

     // rules: {
     //     // no quoting necessary
     //     broker_name: "required",
     //     // // quoting necessary!
     //     // "user[email]": "email",
     //     // // dots need quoting, too!
     //     // "user.address.street": "required"
     //   }
            rules: {
      // The key name on the left side is the name attribute
      // of an input field. Validation rules are defined
      // on the right side
      broker_name: "required",
      lastname: "required",
      email: {
        required: true,
        // Specify that email should be validated
        // by the built-in "email" rule
        email: true
      },
      password: {
        required: true,
        minlength: 5
      }
    },
    // Specify validation error messages
    messages: {
      firstname: "Please enter your firstname",
      lastname: "Please enter your lastname",
      password: {
        required: "Please provide a password",
        minlength: "Your password must be at least 5 characters long"
      },
      email: "Please enter a valid email address"
    },
      errorElement : 'span',
      errorLabelContainer: '.errorTxt',

          submitHandler: function(form) {
            // form.submit();
              $.ajax({
                  url: form.action,
                  type: form.method,
                  data: $(form).serialize(),
                  success: function(response) {

                    if(response.status == 200){
                      alert('insert data successfully')
                      setTimeout(location.reload(), 2000);
                         
                    }
                      // $('#answers').html(response);
                  }            
              });
          }
      });


     
















    </script>
  </body>
</html>