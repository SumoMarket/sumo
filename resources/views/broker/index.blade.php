<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    @include('broker.include.head')

    <title>Broker Profile</title>
</head>

<body>
    <div class="loading" style="display:none;"></div>
    @include('broker.include.sidebar')
    @include('broker.include.tost')
    <!-- SIDEBAR -->
    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
            <div class="admin-icon">
                @if(count($notification) > 0)
                <a href="{{route('broker.notification')}}"><img src="{{asset('broker/images/notification.png')}}" alt=""></a>
                @else
                <a href="{{route('broker.notification')}}"><img src="{{asset('user/images/notification-2.png')}}" alt=""></a>
                @endif
            </div>
        </nav>
        <!-- NAVBAR -->
        <!-- MAIN -->
        <main>
            <div class="broker-wrap">
                <div class="profile-inner">
                    @if($broker->is_doc_veifyed == 1 && $broker->sumo_varifyed== 1)
                    @else
                    <div class="alert alert-warning text-start" role="alert">
                        <strong>Note:</strong> Please fill required details in
                        <a href="{{ url('brokers/kyc') }}" style="color: #007bff; text-decoration: underline;">
                            Broker Verification
                        </a> after updating your profile here.

                    </div>
                    @endif


                    <h1>Broker Details</h1>
                    <div class="profile-inner-img">

                        @if (!empty($broker->image))
                        <div class="profile-inner-img-prev" style="background-image: url('{{asset("broker/upload/images/".$broker->image)}}');" id="imagePreview"></div>
                        @else
                        <div class="profile-inner-img-prev" style="background-image: url('{{asset("broker/images/profile.png")}}');" id="imagePreview"></div>
                        @endif
                        <label class="edit-icon" for="imageUpload">
                            <img id="profile_image" src="{{asset('broker/images/edit.png')}}" alt="">
                            <form>
                                <input type="hidden" id="profile_image_filename" value="{{ $broker->image ?? '' }}">

                                <input type="file" name="image" id="imageUpload" accept=".png, .jpg, .jpeg">
                            </form>
                        </label>
                    </div>
                    <form id="fupForm" method="post" enctype="multipart/form-data">
                        @csrf
                        <input class="profile-inner-txt" type="text" name="first_name" id="broker_first_name" value="{{$broker->first_name??''}}" placeholder="Broker First Name*" {{$broker->is_doc_veifyed == 1 ?'readonly':''}}>
                        <input class="profile-inner-txt" type="text" name="last_name" id="broker_last_name" value="{{$broker->last_name??''}}" placeholder="Broker Last  Name*" {{$broker->is_doc_veifyed == 1 ?'readonly':''}}>
                        <input class="profile-inner-txt" type="text" name="company_name" value="{{$broker->company_name??''}}" placeholder="Company name or PVT">
                        <input class="profile-inner-txt" type="text" name="email" value="{{$broker->email??''}}" id="email" placeholder="Company Email*">
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="" type="text" name="address" value="{{$broker->company_address??''}}" id="address" placeholder="Company Address (optional)">
                            <img src="{{asset('broker/images/location.png')}}" alt="">
                        </label>
                        <input class="profile-inner-txt" type="text" name="webside" value="{{$broker->website??''}}" placeholder="Website">
                        <div class="profile-inner-dropdown">
                            <label for="" class="profile-inner-txt pl-0 pr-0" id="custom_dropdown">
                                <!-- Select Your Documents -->
                                <!-- <img src="{{asset('broker/images/dropdown.png')}}" alt=""> -->
                                @if ($broker->is_doc_veifyed == 1)
                                <input type="hidden" name="document" id="" value="{{$broker->document_name}}">
                                @endif
                                <select name="documents" id="documents" {{$broker->is_doc_veifyed == 1 ?'disabled':''}}>
                                    <option value="">Select Your Documents</option>
                                    <option value="Trade licenses" {{$broker->document_name == 'Trade licenses' ? 'selected':''}}>Trade licenses</option>
                                    <option value="Certificates" {{$broker->document_name == 'Certificates' ? 'selected':''}}>Certificates</option>
                                    <option value="Legal" {{$broker->document_name == 'Legal' ? 'selected':''}}>Legal</option>
                                </select>
                                <small style="color:green">{{$broker->is_doc_veifyed == 1 ?'Document Already Verified':''}}</small>
                            </label>
                        </div>
                       <label for="documentId" class="profile-inner-txt pl-0 pr-0 custom-file-trigger">
                            <span id="file-placeholder">
                                {{ $broker->document ? $broker->document : 'I.D. Document' }}
                            </span>
                            <input type="file" name="documentId" id="documentId" 
                                {{ $broker->is_doc_veifyed == 1 ? 'disabled' : '' }} 
                                title="{{ $broker->is_doc_veifyed == 1 ? 'Document Already Verified' : '' }}">
                            <img src="{{ asset('broker/images/upload.png') }}" alt="">
                        </label>

                        <textarea class="profile-inner-txtarea" name="product_description" placeholder="Products and Services Description">{{$broker->product_description}}</textarea>
                        <h1>Optional - To build trust</h1>
                        <p>This is private information and will not be used by Sumo and will not be passed to others by Sumo. Only the information the Broker chooses to share will be displayed in your adverts. Sharing this information is to help Brokers build trust with other members, it is totally optional however before you have a good rating on Sumo buyers are more likely to trust you if they have more information. Please do not share sensitive information.</p>
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="number" type="text" name="phone" value="{{$broker->phone}}" placeholder="Phone Number">
                            <input type="checkbox" name="phone_checked" @if (empty($broker->phone_checked))

                            @else
                            checked
                            @endif
                            >
                        </label>
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="" type="text" name="broker_address" value="{{$broker->broker_address}}" placeholder="Broker Address">
                            <input type="checkbox" name="broker_address_checked" @if (empty($broker->broker_address_checked))

                            @else
                            checked
                            @endif>
                        </label>
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="" type="text" name="date_of_birthday" id="date_of_birthday" value="{{$broker->date_of_birthday}}" placeholder="Date of Birth">
                            <input type="checkbox" name="date_of_birthday_checked" @if (empty($broker->date_of_birthday_checked))

                            @else
                            checked
                            @endif>
                        </label>
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="" type="text" name="work_details" value="{{$broker->work_details}}" placeholder="Work Details">
                            <input type="checkbox" name="work_details_checked" @if (empty($broker->work_details_checked))

                            @else
                            checked
                            @endif>
                        </label>
                        <label for="" class="profile-inner-txt pl-0 pr-0">
                            <input class="" type="text" name="school_details" value="{{$broker->school_details}}" placeholder="School Details">
                            <input type="checkbox" name="school_details_checked" @if (empty($broker->school_details_checked))

                            @else
                            checked
                            @endif>
                        </label>
                        <!-- <label for="" class="profile-inner-txt pl-0 pr-0">
              <input class="" type="file" name="documentId" id="documentId" placeholder="I.D. Document">
              <img src="{{asset('broker/images/upload.png')}}" alt="" style="right: 35px; width: 13px;">
              <input type="checkbox">
            </label> -->
                        <label class="profile-inner-txt w-100 h-auto border-0 p-0">
                            <ul class="flex-wrap p-0 h-auto">
                                <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                                    <img src="{{asset('frontend/images/social-icons/7.png')}}" alt="">
                                    <input type="text" class="border-0 ml-2" name="instagram_link" value="{{$broker->social_1}}" placeholder="username" title="type username">
                                </li>
                                <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                                    <img src="{{asset('frontend/images/social-icons/8.png')}}" alt="">
                                    <input type="text" class="border-0 ml-2" name="facebook_link" value="{{$broker->social_2}}" placeholder="username" title="type username">
                                </li>
                                <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                                    <img src="{{asset('frontend/images/social-icons/9.png')}}" alt="">
                                    <input type="text" class="border-0 ml-2" name="twitter_link" value="{{$broker->social_3}}" placeholder="username" title="type username">
                                </li>
                                <li class="rounded-1 w-48 pl-2 pr-2 justify-content-start m-0 edit-social">
                                    <img src="{{asset('frontend/images/social-icons/10.png')}}" alt="">
                                    <input type="text" class="border-0 ml-2" name="linkedIn_link" value="{{$broker->social_4}}" placeholder="username" title="type username">
                                </li>
                            </ul>
                        </label>

                        <label class="profile-inner-buttons profile-inner-checkbox">

                            <!-- Login as a User? Sign In <input type="checkbox" class="form-check-input" name="as_user_login" id="as_user_login" @if(!empty($broker->as_user_login)){    disabled   } @endif value="1" > -->

                        </label>
                        <label for="" class="profile-inner-buttons">
                            <input type="button" value="Edit" class="profile-inner-btn">
                            <!-- <a href="" class="profile-inner-btn">Edit</a> -->
                            <input type="submit" value="Submit"  class="profile-inner-btn submitBtn">

                        </label>
                    </form>

                    <p> Note: Once the broker's identity has been verified, they will not have the ability to alter the details of their profile, including the broker verification process.</p>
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
                            <a href="dashboard-login.html" class="logout-in-btn logout-in-btn-red">Confirm</a>
                            <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LOGOUT-POPUP -->
    <!-- EDIT-POPUP -->
    <div class="modal fade" id="myModal-2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Edit</h1>
                </div>
                <div class="modal-body">
                    <div class="edit-in">
                        <form>
                            <input class="edit-in_txt-2" type="text" placeholder="Carrier">
                            <input class="edit-in_txt-2" type="text" placeholder="Plan Name">
                            <input class="edit-in_txt-2" type="text" placeholder="HSA Provider">
                            <label class="edit-in_txt-2 add-more-plan">
                                Attachment
                                <img src="{{asset('broker/images/pdf-icon.png')}}" alt="">
                                <input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">
                            </label>
                            <input class="login-btn edit-in_btn" type="submit" value="Update">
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
    <div class="modal fade" id="myModal-13" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Suspend User</h1>
                </div>
                <div class="modal-body">
                    <div class="logout-in">
                        <p>Please confirm you want to suspend the access of the selected user to ful.</p>
                        <form>
                            <a type="button" class="show-modal logout-in-btn logout-in-btn-red" data-toggle="modal" data-target="#myModal-14">Confirm</a>
                            <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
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

    <!-- form validation =============================== -->


    <script>
        $(document).ready(function() {
            // Target all sidebar links except those triggering modals
            $('#sidebar .side-menu a').not('[data-toggle]').on('click', function(e) {
                e.preventDefault();

                // Show the loader
              //  $('.loading').show();

                // Get the href of the clicked link
                var href = $(this).attr('href');

                // Delay to allow loader to show before navigation
                setTimeout(function() {
                    window.location.href = href;
                }, 100);
            });
        });

        // Hide loader after full page load
        $(window).on('load', function() {
            $('.loading').hide();
        });

       $('#documentId').on('change', function() {
    let fileName = this.files.length > 0 ? this.files[0].name : '';
    if (fileName) {
        $('#file-placeholder').text(fileName); // show selected file name
    } else {
        // fallback to existing name or default text
        $('#file-placeholder').text('{{ $broker->document ?? "I.D. Document" }}');
    }
});


    </script>

    <script>
       function CheckQueryFullName() {
    let firstName = document.getElementById('broker_first_name').value.trim();
    let lastName = document.getElementById('broker_last_name').value.trim();
    var reg = /^[A-z ]+$/;
    let msg = "";

    if (!firstName) {
        msg += "Enter the First Name!<br/>";
    } else if (!reg.test(firstName)) {
        msg += "Please Enter a valid First Name with characters only!<br/>";
    }

    if (!lastName) {
        msg += "Enter the Last Name!<br/>";
    } else if (!reg.test(lastName)) {
        msg += "Please Enter a valid Last Name with characters only!<br/>";
    }

    return msg;
}

function CheckQueryEmail() {
    let email = document.getElementById('email').value.trim();
    var reg = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    if (!email) {
        return "Enter the Email!<br/>";
    } else if (!reg.test(email)) {
        return "Please Enter a valid Email!<br/>";
    } else {
        return "";
    }
}

function CheckValidationForQuery() {
    let msg = "";
    msg += CheckQueryFullName();
    msg += CheckQueryEmail();
    if (msg) {
        toastr.error(msg);
        return false;
    }
    return true;
}

    </script>
    <!-- profile upload=============================== -->

<script type="text/javascript">
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {
    let isFormDirty = false;
    let beforeUnloadHandler = null;

    // ✅ Restore values from localStorage
    $('#fupForm').find('input, select, textarea').each(function () {
        const name = $(this).attr('name');
        const storedValue = localStorage.getItem(name);
        if (storedValue !== null && storedValue !== '') {
            $(this).val(storedValue);
            isFormDirty = true;
        }
    });

    // ✅ If previously stored error flag exists, show popup again
    if (localStorage.getItem('form_error_flag') === 'true') {
        $('#add-banner-succ').modal('show');
        localStorage.removeItem('form_error_flag');
    }

    // Track form input changes 
    $('#fupForm').find('input, select, textarea').on('input change', function () {
        const name = $(this).attr('name');
        const val = $(this).val();
        if (name) {
            localStorage.setItem(name, val);
        }
        isFormDirty = true;
    });

    // Profile image upload
    $("#imageUpload").change(function () {
        let fd = new FormData();
        let files = $('#imageUpload')[0].files;
        if (files.length > 0) fd.append('profile_image', files[0]);

        // Save current form data before upload
        $('#fupForm').find('input, select, textarea').each(function () {
            localStorage.setItem($(this).attr('name'), $(this).val());
        });

        $.ajax({
            url: base_url + `brokers_profile_image`,
            type: 'POST',
            dataType: 'json',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.status == 200) {
                    $('#profile_image_filename').val(res.data.profile_image || res.data.image);
                    toastr.success('Profile photo updated');

                    // Update localStorage
                    localStorage.setItem('profile_image_filename', res.data.profile_image || res.data.image);

                    // Temporarily disable unload warning before reload
                    window.removeEventListener('beforeunload', beforeUnloadHandler);

                    // Reload without clearing localStorage or showing popup
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    $.each(res.errors, function (field_name, error) {
                        toastr.error(error);
                    });
                }
            },
            error: function () {
                toastr.error('Upload failed. Try again.');
            }
        });
    });

    // ✅ Form Submit
    $("#fupForm").submit(function (e) {
        e.preventDefault();

        const $submitBtn = $(this).find('.submitBtn');

        // If button is already disabled, ignore further clicks
        if ($submitBtn.prop('disabled')) return;

        // Disable button immediately
        $submitBtn.prop('disabled', true);

        // Frontend validation
        let isValid = true;
        const requiredFields = [
            { selector: '#broker_first_name', name: 'First Name' },
            { selector: '#broker_last_name', name: 'Last Name' },
            { selector: '#email', name: 'Email' },
            { selector: '#documents', name: 'Documents' }
        ];

        requiredFields.forEach(field => {
            const val = $(field.selector).val()?.trim();
            if (!val) {
                isValid = false;
                showToastrAndEnableButton('error', `${field.name} is required.`);
            }
        });

        if (!isValid || !CheckValidationForQuery()) return false;

        // ✅ Save form data before submit
        $('#fupForm').find('input, select, textarea').each(function () {
            localStorage.setItem($(this).attr('name'), $(this).val());
        });

        let fd = new FormData(this);
        let files = $('#documentId')[0].files;
        if (files.length > 0) fd.append('filex', files[0]);

        $.ajax({
            url: base_url + `brokers_register`,
            type: 'POST',
            dataType: 'json',
            data: fd,
            processData: false,
            contentType: false,
            success: function (res) {
               if (res.status == 200) {
                    // ✅ Clear localStorage and show success modal
                    localStorage.clear();

                    // Temporarily disable the beforeunload warning
                    window.removeEventListener('beforeunload', beforeUnloadHandler);
                    isFormDirty = false;

                    $('#add-banner-succ').modal('show');
                    showToastrAndEnableButton('success', 'Profile submitted successfully.', function() {
                        // Redirect after toastr hides
                        setTimeout(() => {
                            window.location.href = '{{route("broker_varification")}}';
                        }, 100); // slight delay ensures toastr finishes hiding
                    });
                } else {
                    // ✅ Set flag to restore popup on reload
                    localStorage.setItem('form_error_flag', 'true');

                    const uniqueErrors = [...new Set(Object.values(res.errors).flat())];
                    uniqueErrors.forEach(error => {
                        showToastrAndEnableButton('error', error);
                    });
                }
            },
            error: function () {
                localStorage.setItem('form_error_flag', 'true');
                showToastrAndEnableButton('error', 'Something went wrong. Please try again.');
            }
        });
    });

    // ✅ Function to show Toastr and re-enable button after Toastr hides
    function showToastrAndEnableButton(type, message, callback) {
        const $submitBtn = $(".submitBtn");

        toastr[type](message, '', {
            timeOut: 3000,
            extendedTimeOut: 1000,
            onHidden: function () {
                $submitBtn.prop('disabled', false);
                if (callback) callback();
            }
        });
    }

    // Unsaved Changes Modal
    function showUnsavedChangesModal(callback) {
        $('#unsavedChangesModal').modal({
            backdrop: 'static',
            keyboard: false
        }).modal('show');

        $('#leavePage').off('click').on('click', function () {
            $('#unsavedChangesModal').modal('hide');
            callback(true);
        });

        $('#stayOnPage').off('click').on('click', function () {
            $('#unsavedChangesModal').modal('hide');
            callback(false);
        });
    }

    // Sidebar Link Click
    $('a.sidebar-link').on('click', function (e) {
        if (!isFormDirty) return;

        e.preventDefault();
        const linkUrl = $(this).attr('href');

        window.removeEventListener('beforeunload', beforeUnloadHandler);

        showUnsavedChangesModal(function (confirmLeave) {
            if (confirmLeave) {
                localStorage.clear();
                isFormDirty = false;
                setTimeout(() => {
                    window.location.href = linkUrl;
                }, 150);
            } else {
                window.addEventListener('beforeunload', beforeUnloadHandler);
            }
        });
    });

    // Handle page reload / tab close 
    beforeUnloadHandler = function (e) {
        if (isFormDirty) {
            e.preventDefault();
            e.returnValue = '';
            window.addEventListener('pagehide', function () {
                localStorage.clear(); 
            });
        }
    };
    window.addEventListener('beforeunload', beforeUnloadHandler);

    // Input Mask & Number restriction 
    $("#date_of_birthday").inputmask({ "mask": "99-99-9999" });
    $('.number').keypress(function (event) {
        if (event.which != 8 && isNaN(String.fromCharCode(event.which))) {
            event.preventDefault();
        }
    });
});
</script>



    <!-- datpicker -->
    <!-- datpicker -->
</body>



<div class="modal fade" id="add-banner-succ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <h1 id="add-banner-succ-msg">Profile Update successfully!</h1>
            </div>
            <div class="modal-body">
                <div class="edit-in">
                    <form method="POST">
                        <input class="login-btn edit-in_btn" type="button" value="Ok" data-dismiss="modal" aria-label="Close">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="add-banner-succc" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <h1 id="add-banner-succ-msg"> Once the broker's identity has been verified, they will not have the ability to alter the details of their profile, including the broker verification process.</h1>
            </div>
            <div class="modal-body">
                <div class="edit-in">
                    <form method="POST">
                        <input class="login-btn edit-in_btn" type="button" value="Ok" data-dismiss="modal" aria-label="Close">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</html>
<style>
    #add-banner-succ-msg {
        font-size: 18px;
    }

    #documentId {
        display: none;
    }

    .custom-file-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        position: relative;
    }

    .custom-file-trigger img {
        width: 13px;
    }

    #file-placeholder {
        font-size: 14px;

        padding-left: 20px;
    }

</style>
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

    .info-container {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .info-icon {
        /* color: #007bff; */
        font-size: 18px;
    }

    .tooltip {
        visibility: hidden;
        width: 240px;
        background-color: #333;
        color: #fff;
        text-align: left;
        border-radius: 6px;
        padding: 10px;
        position: absolute;
        z-index: 1;
        top: 130%;
        /* Below the icon */
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .info-container:hover .tooltip {
        visibility: visible;
        opacity: 1;
        width: max-content;
    }
    
    

</style>
