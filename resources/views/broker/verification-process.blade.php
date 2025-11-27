<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    @include('broker.include.head')
    <title>Verification</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <style>
        .takescreenshort {
            display: none;
        }

         .line-break {
    display: block;
    margin-top: 5px; /* Adjust the spacing between lines as needed */
}

.custom_space{
    margin-top:10px;
}

.custom_form {
    margin-top: 0px !important;
}

    </style>

   

</head>

<body>
    <!-- SIDEBAR -->
    @include('broker.include.sidebar')
    @include('broker.include.tost')
    @include('broker.include.loding')
    <!-- SIDEBAR -->
    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
        </nav>
        <!-- NAVBAR -->
        <!-- MAIN -->
        @if (session('error'))
   <div id="flashMessage" style="position: fixed; top: 10px; right: 10px; z-index: 9999; background-color: #b71c1c; color: #fff; padding: 10px 20px; border-radius: 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">

        {{ session('error') }}
    </div>
@endif



<script>
    setTimeout(() => {
        document.getElementById('flashMessage')?.remove();
    }, 5000);
</script>
        <main>
            <div class="broker-wrap">
                <div class="verification-inner d-block" >
                    <h1>Proof of Identification {!! $broker->is_doc_veifyed == 0?'<span class="text-danger">(Awaiting Approval)</span>':'<span class="text-success">(Broker approved)</span>' !!}</h1>
                   <p class="custom_space">
                    Once the broker's identity has been verified, 
                     they will not have the ability to alter the details of their  </br> profile, including the broker verification process.
                    </p>

                   
                    <form id="kyc_form" method="post" enctype="multipart/form-data" class="custom_form">
                     
                        @csrf
                        <h2>Identity Verification*</h2>
                        <select name="identity_proof_type">
                            <option value="">Select Document Type</option>
                            <option value="1" {{$broker->identity_proof == 1 ? 'selected':''}}>Driving Licence</option>
                            <option value="2" {{$broker->identity_proof == 2 ? 'selected':''}}>Passport</option>
                            <option value="3" {{$broker->identity_proof == 3 ? 'selected':''}}>Others</option>
                        </select>
                        <div class="upload-inner">
                            <div class="upload-doc">
                                <p>Front Side</p>
                                <label for="front-side-1" id="label-front-side-1">
                                    Upload Document
                                    <span id="preview-wrapper-front-side-1">
                                        @if($broker->identity_proof_front)
                                        @php
                                        $file = $broker->identity_proof_front;
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $fileUrl = asset('broker/upload/images/' . $file);
                                        @endphp

                                        @if(strtolower($ext) === 'pdf')
                                        <div id="preview-front-side-1">
                                            <a href="{{ $fileUrl }}" target="_blank">
                                                <embed src="{{ $fileUrl }}" type="application/pdf" width="100px" height="100px" />
                                            </a>
                                            <br>
                                            <a href="{{ $fileUrl }}" download style="display:inline-block;margin-top:5px;color:#007bff;">
                                                ⬇ Download PDF
                                            </a>
                                        </div>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank" id="preview-front-side-1">
                                            <img src="{{ $fileUrl }}" alt="" style="max-width: 100px;" />
                                        </a>
                                        @endif
                                        @else
                                        <img id="preview-front-side-1" src="{{ asset('broker/images/upload-doc.png') }}" alt="" style="max-width: 100px;" />
                                        @endif
                                    </span>
                                </label>
                                <input type="file" name="identity_proof_front" id="front-side-1" hidden accept="image/*,.pdf">
                            </div>
                            <div class="upload-doc">
                                <p>Back Side</p>
                                <label for="back-side-1" id="label-back-side-1">
                                    Upload Document
                                    <span id="preview-wrapper-back-side-1">
                                        @if($broker->identity_proof_back)
                                        @php
                                        $file = $broker->identity_proof_back;
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $fileUrl = asset('broker/upload/images/' . $file);
                                        @endphp

                                        @if(strtolower($ext) === 'pdf')
                                        <div id="preview-back-side-1">
                                            <a href="{{ $fileUrl }}" target="_blank">
                                                <embed src="{{ $fileUrl }}" type="application/pdf" width="100px" height="100px" />
                                            </a>
                                            <br>
                                            <a href="{{ $fileUrl }}" download style="display:inline-block;margin-top:5px;color:#007bff;">
                                                ⬇ Download PDF
                                            </a>
                                        </div>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank" id="preview-back-side-1">
                                            <img src="{{ $fileUrl }}" alt="" style="max-width: 100px;" />
                                        </a>
                                        @endif
                                        @else
                                        <img id="preview-back-side-1" src="{{ asset('broker/images/upload-doc.png') }}" alt="" style="max-width: 100px;" />
                                        @endif
                                    </span>
                                </label>
                                <input type="file" name="identity_proof_back" id="back-side-1" hidden accept="image/*,.pdf">
                            </div>
                        </div>
                        {{-- <h2>Address Proof*</h2>
                        <select name="address_proof_type">
                            <option value="">Select Document Type</option>
                            <option value="1" {{ $broker->address_proof == 1 ? 'selected':''}}>Driving Licence</option>
                            <option value="2" {{ $broker->address_proof == 2 ? 'selected':''}}>Passport</option>
                            <option value="3" {{ $broker->address_proof == 3 ? 'selected':''}}>Others</option>
                        </select>
                        <div class="upload-inner">
                            <div class="upload-doc">
                                <p>Front Side</p>
                                <label for="front-side-2" id="label-front-side-2">
                                    Upload Document
                                    <span id="preview-wrapper-front-side-2">
                                        @if($broker->address_proof_front)
                                        @php
                                        $file = $broker->address_proof_front;
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $fileUrl = asset('broker/upload/images/' . $file);
                                        @endphp

                                        @if(strtolower($ext) === 'pdf')
                                        <div id="preview-front-side-2">
                                            <a href="{{ $fileUrl }}" target="_blank">
                                                <embed src="{{ $fileUrl }}" type="application/pdf" width="100px" height="100px" />
                                            </a>
                                            <br>
                                            <a href="{{ $fileUrl }}" download style="display:inline-block;margin-top:5px;color:#007bff;">
                                                ⬇ Download PDF
                                            </a>
                                        </div>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank" id="preview-front-side-2">
                                            <img src="{{ $fileUrl }}" alt="" style="max-width: 100px;" />
                                        </a>
                                        @endif
                                        @else
                                        <img id="preview-front-side-2" src="{{ asset('broker/images/upload-doc.png') }}" alt="" style="max-width: 100px;" />
                                        @endif
                                    </span>
                                </label>
                                <input type="file" name="address_proof_front" id="front-side-2" hidden accept="image/*,.pdf">
                            </div>
                            <div class="upload-doc">
                                <p>Back Side</p>
                                <label for="back-side-2" id="label-back-side-2">
                                    Upload Document
                                    <span id="preview-wrapper-back-side-2">
                                        @if($broker->address_proof_back)
                                        @php
                                        $file = $broker->address_proof_back;
                                        $ext = pathinfo($file, PATHINFO_EXTENSION);
                                        $fileUrl = asset('broker/upload/images/' . $file);
                                        @endphp

                                        @if(strtolower($ext) === 'pdf')
                                        <div id="preview-back-side-2">
                                            <a href="{{ $fileUrl }}" target="_blank">
                                                <embed src="{{ $fileUrl }}" type="application/pdf" width="100px" height="100px" />
                                            </a>
                                            <br>
                                            <a href="{{ $fileUrl }}" download style="display:inline-block;margin-top:5px;color:#007bff;">
                                                ⬇ Download PDF
                                            </a>
                                        </div>
                                        @else
                                        <a href="{{ $fileUrl }}" target="_blank" id="preview-back-side-2">
                                            <img src="{{ $fileUrl }}" alt="" style="max-width: 100px;" />
                                        </a>
                                        @endif
                                        @else
                                        <img id="preview-back-side-2" src="{{ asset('broker/images/upload-doc.png') }}" alt="" style="max-width: 100px;" />
                                        @endif
                                    </span>
                                </label>
                                <input type="file" name="address_proof_back" id="back-side-2" hidden accept="image/*,.pdf">
                            </div>
                        </div> --}}
                        <h2>Photograph</h2>
                        <div class="upload-inner" {{-- style="flex-direction: column;" --}}>
                            <div class="upload-doc">
                                <label for="photograph" onclick="$('#photograph').removeAttr('capture')">Upload your photograph<img id="perview-photograph" src="{{!empty($broker->photograph) ?  asset('broker/upload/images/'.$broker->photograph) : asset('broker/images/upload-doc.png')}}" alt="" style="width: 100% !important;max-width: 300px;max-height: 600px;"></label>
                                <input type="file" name="photograph" id="photograph" hidden>

                                <input type="hidden" name="photograph2" id="photograph2" class="image-tag">
                            </div>

                            <div>
                                {{-- <div id="results">Your captured image will appear here...</div> --}}

                                <div id="my_cameraa"></div>
                            </div>
                        </div>
                        {{-- <div class="cam-buttons">

                            <a href="javascript:void(0);" class="camerahide" onClick="cameraopen()">Camera</a>

                            <a href="javascript:void(0);" class="takescreenshort" onClick="take_snapshot()">Take Snapshot</a>

                            <a href="javascript:void(0);" onclick="$('#photograph').removeAttr('capture').click()">Browse</a>
                        </div> --}}

                        {{-- <h2>Video</h2>
                        <div class="upload-inner">
                            <div class="upload-doc">
                                <label for="videograph" onclick="$('#videograph').removeAttr('capture')">Upload your video <span id="perview-videograph"><video width="150" controls>
                                            <source src="{{asset('broker/upload/images/'.$broker->videograph)}}" type="video/mp4">
                                            <source src="{{asset('broker/upload/images/'.$broker->videograph)}}" type="video/ogg">
                                            Your browser does not support HTML video.
                                        </video></span></label>
                                <input type="file" name="videograph" id="videograph" accept="video/mp4,video/x-m4v,video/*" capture="camcorder" hidden>
                            </div>
                        </div>
                        <div class="cam-buttons">
                           
                            <a href="javascript:void(0);" id="startButton">Start Camera</a>
                         
                            <a href="javascript:void(0);" id="stopButton" disabled> Stop Recordings</a>
                            <video id="videoElement" autoplay></video>
                            <a id="downloadLink" target="_blank" style="display: none">Download Video</a>
                            <a href="javascript:void(0);" onclick="$('#videograph').removeAttr('capture').click()">Browse</a>
                        </div> --}}
                        <!-- <h2>OR</h2>
						<h2>Schedule Video Verification</h2>
						<p>Please schedule your video verification where one of our representatives will ask you to show your ID documents uploaded above. This will help us verify your identity and make the Sumo Apps safest of the platforms.</p> -->
                        <div class="cam-buttons" style="display: flex; justify-content: center;">
                            <!-- 	<a href="/brokers/Schedule-now">Schedule Now</a> -->

                            @if ($broker->is_doc_veifyed == 1)

                            <input type="button" value="Submit" class="verification-submit" style="color: #FFFFFF !important;background: #055f83 !important;" onclick="return toastr.error('Document Already Verified Please Contact to Admin For New Document Upload ' );">
                            @else
                            <input type="submit" {{$broker->is_doc_veifyed == 1 ? 'disabled':''}} value="Submit" class="verification-submit" style="color: #FFFFFF !important;background: #055f83 !important;">
                            @endif


                        </div>
                      
                    </form>

                    <div class="verification-inner-right">
                        {{-- <h2>Instructions</h2>

                        <h4>1. Document Uploads:</h4>
                        <p>Please upload the following documents:</p>
                        <ul>
                            <li><span>•</span>A clear scan or photo of your government-issued identification (passport, driver's license, or national ID). Ensure all details are visible and legible.</li>
                            <li> <span>•</span>A document confirming your address. This can be a utility bill, bank statement, or any official document showing your name and address. It should not be older than 3 months.</li>
                            <li> <span>•</span>Make sure all documents are scanned in high resolution, are not cropped, and the information is easily readable.</li>
                        </ul> --}}


                        <!-- 		<h4>2. ID Verification Or Video:</h4>
						<p>Please note, you need to choose either the photo upload or the video call for verification, not both.</p>
						<ul>
							<li>
								<h5>Option 1:</h5>Verification Photo:
							</li>
							<li>Hold a piece of paper with the current date and "Sumo" written on it in your handwriting. Ensure this piece of paper is clearly visible and readable.<br />
								Tips for acceptance: The entire face should be visible, no hats or sunglasses. Your written paper should be easily<br /> legible, no light reflections or shadows on the paper. The photo should not be blurred or pixelated.<br />
								f the photo doesn’t meet these requirements, it may lead to a delay in your verification process.
							</li>

							<li>
								<h5>Option 2:</h5>Video Call:
							</li>
							<li><span>•</span>If you prefer, you can choose to schedule a video call for verification instead of submitting the photo.</li>
							<li><span>•</span>To schedule a video call, please follow the provided link and choose a time slot that suits you.</li>
							<li><span>•</span>Ensure you have a stable internet connection for the video call. Keep your government-issued ID ready to show during the call.</li>
						</ul> -->
                        {{-- <p>Please remember, failure to complete these steps may delay your verification process or could lead to rejection. Should you encounter any problems, please contact our support team. We are here to assist you.</p>

 --}}

                        </ul>
                    </div>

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

    <script>
        $(document).ready(function() {
            $("#startButton").click(function() {
                $("#videoElement").show();
            });
            $("#stopButton").click(function() {
                $("#videoElement").hide();
            });
        });

    </script>

    <script>
        function CheckValidationForQuery() {

            // debugger;

            var msg = "";

            msg += CheckQueryFullName();

            msg += CheckQueryEmail();

            // msg += CheckQueryPhone();

            msg += CheckQueryMessage();

            if (msg != "") {

                toastr.error(msg);

                return false;

            } else {

                return true;

            }

        };

        function CheckQueryMessage() {

            let name = document.getElementById('address').value;

            console.log('address', name);
            if (name == "") {
                return "Enter the Address!<br/>";
            } else {

                return "";

            }

        }

        function CheckQueryFullName() {

            let name = document.getElementById('broker_name').value;

            var reg = /^[A-z ]+$/

            if (name == "") {

                return "Enter the Name!<br/>";

            } else if (reg.test(name)) {

                return "";

            } else {

                return "Please Enter the valid Name with Character !<br/>";

            }

        }

        function CheckQueryEmail() {

            let name = document.getElementById('email').value;

            var reg = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/

            if (name == "") {

                return "Enter the Email!<br/>";

            } else if (reg.test(name)) {

                return "";

            } else {

                return "Please Enter the valid Email!<br/>";

            }

        }

    </script>



    <script>
        $("#front-side-1").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);



                    $("#perview-front-side-1")

                        .attr("src", event.target.result);

                };

                reader.readAsDataURL(file);

            }

        });





        $("#back-side-1").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);



                    $("#perview-back-side-1")

                        .attr("src", event.target.result);

                };

                reader.readAsDataURL(file);

            }

        });





        $("#front-side-2").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);



                    $("#perview-front-side-2")

                        .attr("src", event.target.result);

                };

                reader.readAsDataURL(file);

            }

        });



        $("#back-side-2").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);



                    $("#perview-back-side-2")

                        .attr("src", event.target.result);

                };

                reader.readAsDataURL(file);

            }

        });

        // ===========

        $("#photograph").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);



                    $("#perview-photograph")

                        .attr("src", event.target.result);

                };

                reader.readAsDataURL(file);

            }

        });



        $("#videograph").change(function() {

            let file = this.files[0];

            console.log('dhghj', file);

            if (file) {

                let reader = new FileReader();

                reader.onload = function(event) {

                    console.log('event.target.result', event.target.result);

                    $("#perview-videograph").html(`<video id="perview-videograph" width="150" controls>

						<source src="${event.target.result}" type="video/mp4">

						<source src="${event.target.result}" type="video/ogg">

						Your browser does not support HTML video.

						</video>`)
                };

                reader.readAsDataURL(file);

            }

        });

    </script>



    <script type="text/javascript">
        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });

        $("#kyc_form").submit(function(e) {
            e.preventDefault();

            var fd = new FormData(this);

            var front_side_1 = $('#front-side-1')[0].files;
            var back_side_1 = $('#back-side-1')[0].files;
           // var front_side_2 = $('#front-side-2')[0].files;
           // var back_side_2 = $('#back-side-2')[0].files;

            if (front_side_1.length > 0) fd.append('front_side_1', front_side_1[0]);
            if (back_side_1.length > 0) fd.append('back_side_1', back_side_1[0]);
            //if (front_side_2.length > 0) fd.append('front_side_2', front_side_2[0]);
           // if (back_side_2.length > 0) fd.append('back_side_2', back_side_2[0]);

            $.ajax({
                url: base_url + `brokers/kyc-upload`
                , type: 'post'
                , headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
                , dataType: 'json'
                , data: fd
                , processData: false
                , contentType: false
                , success: function(res) {

                    if (res.status === 0) {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                            $(`[name="${field_name}"]`).addClass("error-field");
                        });
                        return;
                    }

                    $(".loading").show();

                    if (res.status == 200) {
                        $(".loading").show();
                        toastr.success('success');
                        setTimeout(function() {
                            $(".loading").hide();
                        }, 1500);
                    } else if (res.status == 201) {
                        $(".loading").hide();
                        toastr.success('Do not Change');
                    }
                }
                , error: function(result) {
                    $(".loading").hide();
                    alert(result);
                }
            });
        });

    </script>
    <script>
        $(function() {
            $(".loading").hide();
        });

    </script>

    <script>
        $(function() {

            $("#datepicker").datepicker();

        });

        $(function() {

            $("#datepicker-2").datepicker();

        });

    </script>


    <script language="JavaScript">
        function cameraopen() {
            try {
                // console.log(Webcam.video[0]);
                Webcam.set({
                    width: 300
                    , height: 300,
                    // width: 80,
                    // height: 80,
                    image_format: 'jpeg'
                    , jpeg_quality: 90
                });

                Webcam.attach('#my_cameraa');

                Webcam.on('live', function() {
                    // camera is live, showing preview image
                    $(".takescreenshort").css("display", "block");
                    $(".camerahide").css("display", "none");
                });
                Webcam.on('error', function(err) {
                    // an error occurred (see 'err')
                    //alert("camera not found ?")

                    toastr.error("camera not found ?");
                })

            } catch (error) {
                console.log(error);
            }

        }

        function take_snapshot() {
            Webcam.snap(function(data_uri) {
                console.log(data_uri);
                // $(".image-tag").val(data_uri);
                // document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';

                // 1. Set base64 in the hidden input for submission
                $('#photograph2').val(data_uri);

                // 2. Update the image preview next to upload
                $('#perview-photograph').attr('src', data_uri);

                // 3. Also show image below camera as confirmation
                // $('#results').html('<img src="' + data_uri + '" />');
            });
        }

    </script>

    <!-- datpicker -->
    <script>
        const startButton = document.getElementById('startButton');
        const stopButton = document.getElementById('stopButton');
        const videoElement = document.getElementById('videoElement');
        const downloadLink = document.getElementById('downloadLink');

        let mediaStream;
        let mediaRecorder;
        let recordedChunks = [];

        async function startRecording() {
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: true
            });

            console.log(mediaStream);
            videoElement.srcObject = mediaStream;
            mediaRecorder = new MediaRecorder(mediaStream);

            mediaRecorder.ondataavailable = event => {
                if (event.data.size > 0) {
                    recordedChunks.push(event.data);
                }
            };

            mediaRecorder.onstop = () => {

                const videoBlob = new Blob(recordedChunks, {
                    type: 'video/webm'
                });
                recordedChunks = [];
                downloadLink.href = URL.createObjectURL(videoBlob);
                downloadLink.download = 'recorded-video.webm';
                downloadLink.style.display = 'block';


            };

            mediaRecorder.start();
            startButton.disabled = true;
            stopButton.disabled = false;
        }

        function stopRecording() {
            mediaRecorder.stop();
            mediaStream.getTracks().forEach(track => track.stop());
            videoElement.srcObject = null;
            startButton.disabled = false;
            stopButton.disabled = true;
        }

        startButton.addEventListener('click', startRecording);
        stopButton.addEventListener('click', stopRecording);

    </script>
    <script>
        function setupFilePreview(inputId, wrapperId) {
            $('#' + inputId).on('change', function(event) {
                const file = event.target.files[0];
                const $previewWrapper = $('#' + wrapperId);

                if (file) {
                    const fileType = file.type;
                    const url = URL.createObjectURL(file);
                    let previewHTML = '';

                    if (fileType === 'application/pdf') {
                        previewHTML = `
                <div>
                    <a href="${url}" target="_blank">
                    <embed src="${url}" type="application/pdf" width="100px" height="100px" />
                    </a>
                    <br>
                    <a href="${url}" download="${file.name}" style="display:inline-block;margin-top:5px;color:#007bff;">
                    ⬇ Download PDF
                    </a>
                </div>`;
                    } else if (fileType.startsWith('image/')) {
                        previewHTML = `
                <a href="${url}" target="_blank">
                    <img src="${url}" alt="preview" style="max-width: 100px;" />
                </a>`;
                    } else {
                        previewHTML = `<p>Unsupported file</p>`;
                    }

                    $previewWrapper.html(previewHTML);
                }
            });
        }

        setupFilePreview('front-side-1', 'preview-wrapper-front-side-1');
        setupFilePreview('back-side-1', 'preview-wrapper-back-side-1');
        setupFilePreview('front-side-2', 'preview-wrapper-front-side-2');
        setupFilePreview('back-side-2', 'preview-wrapper-back-side-2');

    </script>


</body>

</html>
