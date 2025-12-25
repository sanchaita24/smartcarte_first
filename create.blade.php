@extends('layouts.admin.adminLayout')
@section('adminContent')
    <meta name="csrf-token" content="{{ csrf_token() }}">

<main id="main" class="main">
    <div class="pagetitle">
        <h1>{{ $title }}</h1>
        <nav>
            <ol class="breadcrumb">
                {{-- @foreach ($breadcrumb as $item) --}}
                <li class="breadcrumb-item {{-- $item['activeClass'] --}}">
                    <a href="{{-- $item['url'] --}}">{{-- $item['label'] --}}</a>
                </li>
                {{--@endforeach--}}
            </ol>
        </nav>
    </div><!-- End Page Title -->
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <section class="section">

        <div class="row">
            <div class="col-lg-12">
                <form method="POST" id="addBookingForm" action="{{ route('poterservice.insert') }}">
                    @csrf
                    <div class="card border-0 rounded-4 p-4">
                        <div class="card-body">
                            <h5 class="text-primary mb-4 mt-5 fw-bold">Booking Information</h5>


                            <!-- Travel Type -->
                            <div class="row mb-3">
                                <input type="hidden" name="serviceCode" id="serviceCode">
                                <label class="col-md-3 col-form-label fw-bold">Travel Type:</label>
                                <div class="col-md-9">
                                    <select name="id" class="form-select" id="serviceName">
                                        <option value="">--please enter --</option>
                                        @foreach($services as $service)
                                        <option value="{{ $service->id }}">
                                            {{ $service->serviceName }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Booking Status -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Booking Status:</label>
                                <div class="col-md-9">
                                    <select name="status" class="form-select">
                                        <option value="Pending">Pending</option>
                                        <option value="Accepted">Accepted</option>
                                        <option value="Proccessing">Proccessing</option>
                                        <option value="Rejecte">Rejecte</option>


                                    </select>
                                </div>
                            </div>

                            <!-- Flight Number -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Flight Number:</label>
                                <div class="col-md-9">
                                    <input type="text" name="flightNumber" class="form-control"
                                        placeholder="Enter flight number">
                                </div>
                            </div>

                            <!-- Date of Arrival -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Date of Arrival:</label>
                                <div class="col-md-9">
                                    <input type="date" name="arr_dep_date" class="form-control">
                                </div>
                            </div>

                            <!-- Time of Arrival -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">
                                    Estimated Arrival Time <span class="text-danger">*</span>
                                </label>

                                <div class="col-md-9 d-flex gap-2">
                                    <!-- Hour -->
                                    <select name="arrival_hour" class="form-select">
                                        <option value="">-- Hour --</option>
                                        @for ($h = 0; $h <= 23; $h++) <option value="{{ sprintf('%02d', $h) }}">
                                            {{ sprintf('%02d', $h) }}
                                            </option>
                                            @endfor
                                    </select>

                                    <!-- Minute -->
                                    <select name="arrival_minute" class="form-select">
                                        <option value="">-- Minute --</option>
                                        @for ($m = 0; $m <= 59; $m +=5) <option value="{{ sprintf('%02d', $m) }}">
                                            {{ sprintf('%02d', $m) }}
                                            </option>
                                            @endfor
                                    </select>
                                </div>
                            </div>


                            <!-- Standard Baggage -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">No. of Standard Baggage:</label>
                                <div class="col-md-9">
                                    <!-- <input type="number" id="regular_baggage_count" name="regular_baggage_count"
                                        class="form-control" min="0" value="0"> -->
                                    <select
                                        class="eachInput arr_new_regular_baggage_count arrival_regular_baggage_count"
                                        name="arrival_regular_baggage_count" required onchange="calculatePrice();">
                                        <option value="">--Please Select --</option>
                                        @for ($i = 0; $i <= 30; $i++) <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>
                                </div>
                            </div>

                            <!-- Odd Size Baggage -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">No. of Odd Size Baggage:</label>
                                <div class="col-md-9">

                                    <select class="eachInput arr_new_odd_baggage_count arrival_odd_baggage_count"
                                        name="arrival_odd_baggage_count" required onchange="calculatePrice();">
                                        <option value="">--Please Select --</option>
                                        @for ($j = 0; $j <= 30; $j++) <option value="{{ $j }}">{{ $j }}</option>
                                            @endfor
                                    </select>
                                </div>
                            </div>


                            <!-- Inter Transfer From -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Inter Transfer From:</label>
                                <div class="col-md-9">
                                    <select name="terminal_from" id="terminal_from" class="form-select">
                                        <option value="">-- Please Select --</option>
                                        @foreach ($interTransferTerminalList?? [] as $terminal)
                                        <option value="{{ $terminal->id }}">
                                            {{ $terminal->terminalName }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Inter Transfer To -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Inter Transfer To:</label>
                                <div class="col-md-9">
                                    <select name="terminal_to" id="terminal_to" class="form-select">
                                        <option value="">-- Please Select --</option>
                                        @foreach ($interTransferTerminalList?? [] as $terminal)
                                        <option value="{{ $terminal->id }}">
                                            {{ $terminal->terminalName }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <!-- promocode -->
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Promo Code</label>
                                <div class="col-md-9">
                                    <input type="text" name="promocode_id" id="promocode_id" class="form-control"
                                        placeholder="Enter promo code (optional)">
                                </div>
                            </div>


                            <!-- Additional Request -->
                            <div class="row mb-4">
                                <label class="col-md-3 col-form-label fw-bold">Additional Request:</label>
                                <div class="col-md-9">
                                    <textarea name="remarks" class="form-control" rows="3"></textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ================= Passenger Information ================= -->
                    <div class="card mb-4 border-0 rounded-4 p-4">
                        <h6 class="fw-bold text-primary mb-4">
                            Passenger Information
                        </h6>
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Passenger First Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="passengerFullName" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Passenger Last Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="passengerFullName" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">
                                    Passenger Contact Number:
                                </label>

                                <div class="col-md-9">
                                    <div class="d-flex align-items-center gap-2">

                                        <!-- Country code box -->
                                        <div class="input-group" style="max-width:125px;">
                                            <span class="input-group-text">
                                                <img src="https://flagcdn.com/w20/sg.png" alt="SG">
                                            </span>
                                            <select name="passengerCountryCode" class="form-select">
                                                @foreach($contryCode as $passengernumber)
                                                <option value="{{ $passengernumber->id }}">
                                                    {{ $passengernumber->international_dialing}}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Phone number input -->
                                        <input type="text" name="passengerPhoneNo" class="form-control"
                                            placeholder="Enter contact number"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Passenger Email:</label>
                                <div class="col-md-9">
                                    <input type="email" name="passengerEmail" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Requestor First Name:</label>
                                <div class="col-md-9">
                                    <input type="text" name="requestorFullName" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Requestor Last Phone:</label>
                                <div class="col-md-9">
                                    <input type="text" name="requestorFullName" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">
                                    Requester Contact Number:
                                </label>

                                <div class="col-md-9">
                                    <div class="d-flex align-items-center gap-2">

                                        <!-- Country code box -->
                                        <div class="input-group" style="max-width:125px;">
                                            <span class="input-group-text">
                                                <img src="https://flagcdn.com/w20/sg.png" alt="SG">
                                            </span>
                                            <select name="reqCountryCode" class="form-select">
                                                @foreach($contryCode as $reqNumber)
                                                <option value="{{$reqNumber->id}}">
                                                    {{ $reqNumber-> international_dialing}}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Phone number input -->
                                        <input type="text" name="requestorPhoneNo" class="form-control"
                                            placeholder="Enter contact number"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')">
                                    </div>
                                </div>
                            </div>


                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label fw-bold">Requestor Email:</label>
                                <div class="col-md-9">
                                    <input type="email" name="requestorEmail" class="form-control">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card border-0 rounded-4 p-4">
                        <h6 class="fw-bold text-primary mb-4">Payment Information</h6>

                        <!-- Amount Pay -->
                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-semibold">Amount Pay:</label>
                            <div class="col-md-4">
                                <input type="text" name="booking_amount" id="booking_amount"
                                    class="form-control text-dark">
                            </div>
                            <div class="col-md-5">
                                <button type="button" id="booking_amount_btn" class="btn btn-dark rounded-pill px-4">
                                    Auto Calculate Price
                                </button>
                            </div>
                        </div>

                        <!-- Reference No -->
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label fw-semibold">Reference No:</label>
                            <div class="col-md-9">
                                <input type="text" name="payment_reference_id" class="form-control">
                            </div>
                        </div>

                        <!-- Service Tips -->
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label fw-semibold">Service Tips:</label>
                            <div class="col-md-9">
                                <input type="text" name="service_tips" id="service_tips" class="form-control">
                            </div>
                        </div>

                        <!-- Cash Payment -->
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label fw-semibold">Cash Payment:</label>
                            <div class="col-md-9">
                                <input type="text" name="paymentType" class="form-control">

                            </div>
                        </div>

                        <!-- Total Payment -->
                        <div class="row mb-3 align-items-center">
                            <label class="col-md-3 col-form-label fw-semibold">Total Payment:</label>
                            <div class="col-md-4">
                                <input type="text" name="total_payment" id="total_payment" class="form-control">
                            </div>
                            <div class="col-md-5">
                                <button type="button" class="btn btn-dark rounded-pill px-4" id="total_payment_btn">
                                    Auto Calculate Price
                                </button>
                            </div>
                        </div>

                        <!-- Payment Status -->
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label fw-semibold">Payment Status:</label>
                            <div class="col-md-9">

                                <select name="payment_status" class="form-select" id="paymentType">
                                    <option value="">-- Please Select --</option>
                                    <option value="Online">Online</option>
                                    <option value="Offline">Offline</option>
                                </select>

                            </div>
                        </div>

                        <!-- Assigned To -->
                        <div class="row">
                            <label class="col-md-3 col-form-label fw-semibold">Assigned To:</label>
                            <div class="col-md-9">
                                <input type="text" name="Assigned" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- ================= Requestor Information ================= -->

                    <div class="card bg-dark  border-0 rounded-4 fw-semibold p-4">
                        <div class="text-light"> Booking Summary</div>
                        <div class="card-body">


                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label text-light">Total Baggage:</label>
                                <div class="col-md-9" id="TotalBaggage">

                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-md-3 col-form-label text-light">Total Amount:</label>
                                <div class="col-md-9" id="TotalAmount">

                                </div>

                            </div>

                            <!-- <button id="total" >auto calculate</button> -->
                            <div class="row mb-4">
                                <label class="col-md-3 col-form-label text-light fw-bold">Special instruction:</label>
                                <div class="col-md-9">
                                    <textarea name="remarks" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="text-start">
                        <button type="submit" class="btn btn-success border-0 rounded-5">Save</button>
                        <!-- <a href="{{-- route('bookings.index', $bookingType) --}}"><button type="reset"
                                class="btn btn-danger border-0 rounded-5"><i
                                    class="bi bi-x-lg me-1"></i>Cancel</button></a> -->
                    </div>



                </form>
            </div>
        </div>

    </section>

</main>
@endsection
@push('stylesheet')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
@endpush
@push('scripts')
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>

<script>
// select servicename
// $("#serviceName").on("change", function() {
//     console.log("JS LOADED");

//     let serviceId = $(this).val();
//     let serviceCodeHidden = $("#serviceCode");

//     if (serviceId === "9") {
//         serviceCodeHidden.val("PA-ARR");
//         $("#terminal_from").attr("name", "arr_from_terminal_id");
//         $("#terminal_to").attr("name", "arr_to_terminal_id");

//     } else if (serviceId === "10") {
//         serviceCodeHidden.val("PA-DEP");
//         $("#terminal_from").attr("name", "dep_from_terminal_id");
//         $("#terminal_to").attr("name", "dep_to_terminal_id");

//     } else {
//         // fallback (optional)
//         $("#terminal_from").removeAttr("name");
//         $("#terminal_to").removeAttr("name");
//     }

//     console.log("FROM name:", $("#terminal_from").attr("name"));
//     console.log("TO name:", $("#terminal_to").attr("name"));
// });


// function calculatePrice() {  ;


//     let regular_baggage_count = parseInt($("#regular_baggage_count").val()) || 0;
//     let odd_baggage_count = parseInt($("#odd_baggage_count").val()) || 0;

//     let serviceId = $("#serviceName").val();
//     let sCode = $("#serviceCode").val();
//     let terminalFrom = $("#terminal_from").val();
//     let terminalTo = $("#terminal_to").val();
//     var promo = $('#promo').val();

//     let data = {
//         _token: "{{ csrf_token() }}",
//         regular_baggage_count: regular_baggage_count,
//         odd_baggage_count: odd_baggage_count,
//         serviceType: sCode,
//         id: serviceId,
//         serviceType: serviceName,
//         promo: promo,
//     };

//     // ARRIVAL (service id = 9)
//     if (serviceId === "9") {
//         data.arr_from_terminal_id = terminalFrom;
//         data.arr_to_terminal_id = terminalTo;
//         data.serviceType = "arrival";
//     }

//     // DEPARTURE (service id = 10)
//     if (serviceId === "10") {
//         data.dep_from_terminal_id = terminalFrom;
//         data.dep_to_terminal_id = terminalTo;
//         data.serviceType = "departure";
//     }

//     $.ajax({
//         url: "{{ route('calculatePrice') }}",
//         method: "POST",
//         data: data,
//         success: function(response) {
//             if (response.success) {
//                 $("#TotalBaggage").text(response.total_baggage).addClass('text-light fw-bold');
//                 $("#booking_amount").val(response.total_amount);

//                 if (response.promoHtml !== "") {
//                     $("#your-summary-table-id").append(response.promoHtml);
//                 }
//             }

//         },
//         error: function(xhr) {
//             console.error(xhr.responseText);
//         }
//     });
// }

// $(document).ready(function() {


//     $("#booking_amount_btn").on('click', function() {
//         console.log("booking_amount_btn");

//         let terminalForm = $("#terminal_from").val();
//         let terminalTo = $("#terminal_to").val();
//         if (terminalForm == "" && terminalTo == "") {
//             calculatePrice();
//         }

//         if (terminalForm !== "" && terminalTo !== "") {
//             calculatePrice();
//         }
//     })

//     $("#total_payment_btn").on('click', function() {
//         console.log("total_payment_btn");
//         calculateTotalPayment();
//         // let Booking_amount = parseFloat($("#booking_amount").val()) || 0;
//         // let Service_tips = parseFloat($("#service_tips").val()) || 0;
//         // let TotalPayment = Booking_amount + Service_tips;
//         // $("#TotalAmount").text(TotalPayment).addClass('text-light fw-bold');
//         // $("#total_payment").val(TotalPayment)
//         // console.log($("#total_payment").val(TotalPayment));

//     })

//     function calculateTotalPayment() {


//         let Booking_amount = parseFloat($("#booking_amount").val()) || 0;
//         let Service_tips = parseFloat($("#service_tips").val()) || 0;
//         let TotalPayment = Booking_amount + Service_tips;
//         $("#TotalAmount").text(TotalPayment).addClass('text-light fw-bold');
//         $("#total_payment").val(TotalPayment)
//         console.log($("#total_payment").val(TotalPayment));
//     }

//     // $("#terminal_from, #terminal_to").on("change", function () {
//     //     calculatePrice();
//     // });

//     // $("#regular_baggage_count, #odd_baggage_count").on('input', calculatePrice);





// });

function calculatePrice() {
    var regular_baggage_count = $('#regular_baggage_count').val();
    var odd_baggage_count = $('#odd_baggage_count').val();
    var promo = $('#promo').val();


    //$('#loader').show();
    $.ajax({
        url: "{{ route('calculate.price') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            regular_baggage_count: regular_baggage_count,
            odd_baggage_count: odd_baggage_count,
            serviceType: 'HA',
            promo: promo,
            showFor: 'backend'
        },
        success: function(response) {
            if (response.success) {
                $('.booking_amount').val(response.total_price);
            } else {
                alert('Error calculating price');
            }
        }
    });
}
$(document).ready(function() {

    function toggleRequestorFields() {
        if ($('#showRequestDetails1').is(':checked')) {
            // Hide fields if checkbox is checked
            $('input[name="requestorFullName"]').closest('.col-md-6').removeClass('hide');
            $('input[name="requestorPhoneNo"]').closest('.col-md-6').removeClass('hide');
            $('input[name="requestorEmail"]').closest('.col-md-6').removeClass('hide');
            $('input[name="requestorConfirmEmail"]').closest('.col-md-6').removeClass('hide');
        } else {
            // Show fields if checkbox is unchecked
            $('input[name="requestorFullName"]').closest('.col-md-6').addClass('hide');
            $('input[name="requestorPhoneNo"]').closest('.col-md-6').addClass('hide');
            $('input[name="requestorEmail"]').closest('.col-md-6').addClass('hide');
            $('input[name="requestorConfirmEmail"]').closest('.col-md-6').addClass('hide');
        }
    }

    // Initial load
    toggleRequestorFields();

    // On checkbox change
    $('#showRequestDetails1').change(function() {
        console.log('"first"', "first");
        toggleRequestorFields();
    });

    $('.passportFileUpload, .hotelBookingFileUpload').on('change', function() {
        const fileInput = this;
        const file = fileInput.files[0];
        const $container = $(fileInput).closest('.customFileUpload');
        const $fileNameSpan = $container.find('.fileName');
        const $previewContainer = $container.find('.filePreview');

        $previewContainer.html(''); // clear old preview

        if (file) {
            if (file.size > 1048576) { // 1MB in bytes
                alert('File size must be less than 1MB');
                fileInput.value = ''; // Clear the file input
                $fileNameSpan.text('No file chosen');
                return;
            }

            $fileNameSpan.text(file.name);

            const reader = new FileReader();
            reader.onload = function(e) {
                if (file.type.startsWith('image/')) {
                    $previewContainer.html(
                        `<img src="${e.target.result}" style="max-width: 100%; height: auto;" />`
                    );
                } else if (file.type === 'application/pdf') {
                    $previewContainer.html(
                        `<iframe src="${e.target.result}" width="100%" height="400px"></iframe>`
                    );
                } else {
                    $previewContainer.html(`<p>Unsupported file type</p>`);
                }
            };
            reader.readAsDataURL(file);
        } else {
            $fileNameSpan.text('No file chosen');
        }
    });

    // $("form").submit(function() {
    //     if (itiPassenger) {
    //         $('input[name="passengerPhoneNo"]').val(itiPassenger.getNumber());
    //     }
    //     if (itiRequestor) {
    //         $('input[name="requestorPhoneNo"]').val(itiRequestor.getNumber());
    //     }
    // });

    $('#addBookingForm').validate({
        rules: {
            hotelName: {
                required: true,
                remote: {
                    url: "{{ route('hotels.check-name') }}",
                    type: "POST",
                    data: {
                        hotelName: function() {
                            return $('#hotelName').val();
                        },
                        id: "{{ $hotel->id ?? '' }}", // make sure this is set on edit
                        _token: "{{ csrf_token() }}"
                    }
                }
            },
            status: {
                required: true
            }
        },
        messages: {
            hotelName: {
                required: "Hotel name is required.",
                remote: "This hotel name already exists."
            },
            status: {
                required: "Please select status."
            }
        },
        submitHandler: function(form) {
            if (typeof itiPassenger !== 'undefined') {
                $('input[name="passengerPhoneNo"]').val(itiPassenger.getNumber());
            }
            if (typeof itiRequestor !== 'undefined') {
                $('input[name="requestorPhoneNo"]').val(itiRequestor.getNumber());
            }
            const formData = new FormData(form);
            $.ajax({
                {
                    {
                        {{--url: "{{ route('bookings.store') }}", --}}
                    }
                }
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.message')
                        .removeClass('d-none alert-danger')
                        .addClass('alert alert-success')
                        .text(response.message)
                        .fadeIn();

                    $('html, body').animate({
                        scrollTop: 0
                    }, 'fast');

                    setTimeout(function() {
                        window.location.href = {
                            {
                                {{--"{{ route('bookings.index', $bookingType) }}";--}}
                                
                            }
                        }
                    }, 2000);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;

                        // Clear previous errors
                        $('.error-message').remove();

                        // Loop through each error field
                        $.each(errors, function(field, messages) {
                            const inputField = $('[name="' + field + '"]');
                            if (inputField.length) {
                                inputField.after(
                                    '<div class="error-message text-danger">' +
                                    messages[0] + '</div>');
                            }
                        });

                    } else if (xhr.status === 433) {
                        Swal.fire({
                            title: xhr.responseJSON?.error ||
                                'Something went wrong',
                            customClass: {
                                title: 'swal-title-custom'
                            },
                            showClass: {
                                popup: `
                                          animate__animated
                                          animate__fadeInUp
                                          animate__faster
                                        `
                            },
                            hideClass: {
                                popup: `
                                          animate__animated
                                          animate__fadeOutDown
                                          animate__faster
                                        `
                            }
                        });
                    } else {
                        alert('Error occurred. Please try again.');
                    }
                }
                // error: function(xhr) {
                //     let errorText = "Something went wrong.";
                //     if (xhr.responseJSON?.message) {
                //         errorText = xhr.responseJSON.message;
                //     }
                //     $('.message')
                //         .removeClass('d-none alert-success')
                //         .addClass('alert alert-danger')
                //         .text(errorText);

                //         $('html, body').animate({
                //         scrollTop: $('.message').offset().top - 100 // adjust offset as needed
                //         }, 500);
                //     }
            });
        }
    });

    $(".datepick").datepicker({
        showAnim: "slideDown",
        minDate: 0,
        dateFormat: "dd/mm/yy"
    });

    $(".hotelSearch").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "{{ route('hotel.search') }}",
                data: {
                    term: request.term
                },
                success: function(data) {
                    response(data);
                }
            });
        },
        minLength: 2,
        select: function(event, ui) {
            // Show the hotel name in input field
            $(this).parent('.eachInputWrap').find('.hotelSearch').val(ui.item.label);

            // Store the ID in a hidden field or elsewhere
            $(this).parent('.eachInputWrap').find('.selectedHotelId').val(ui.item.value);

            return false;
        }
    });


    $('.baggage_drop_time').on('change', function() {
        var dropTime = $(this).val();
        //$('#loader').show();
        if ($(this).hasClass('ah_baggage_drop_time')) {
            if (dropTime === '10:00') {
                $('.ah_collection_time').val('15:00').on('mousedown', function(e) {
                    e.preventDefault();
                });
                //$('#loader').hide();
            } else if (dropTime === '14:00') {
                $('.ah_collection_time').val('18:00').on('mousedown', function(e) {
                    e.preventDefault();
                });
                //$('#loader').hide();
            } else {
                $('.ah_collection_time').val(''); // reset if needed
            }
        } else if ($(this).hasClass('ah_return_baggage_drop_time')) {
            if (dropTime === '12:00') {
                $('.ah_return_collection_time').val('18:00').on('mousedown', function(e) {
                    e.preventDefault();
                });
                //$('#loader').hide();
            } else {
                $('.ah_return_collection_time').val(''); // reset if needed
            }
        } else {
            if (dropTime === '12:00') {
                $('.baggage_collection_time').val('18:00').on('mousedown', function(e) {
                    e.preventDefault();
                });
                //$('#loader').hide();
            } else {
                $('.baggage_collection_time').val(''); // reset if needed
            }
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.each_phone');

    inputs.forEach(function(input) {
        const hiddenInput = input.closest('.eachInputWrap').querySelector(
            'input[type="hidden"][name$="CountryCode"]');
        const storedDialCode = hiddenInput ? hiddenInput.value : null;

        const iti = window.intlTelInput(input, {
            separateDialCode: true,
            utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js',
        });

        // If there is a stored dial code from DB, set the country
        if (storedDialCode) {
            const allCountries = window.intlTelInputGlobals.getCountryData();
            const matchedCountry = allCountries.find(c => c.dialCode === storedDialCode);
            if (matchedCountry) {
                iti.setCountry(matchedCountry.iso2);
            }
        }

        // Update hidden input whenever user changes country
        input.addEventListener('countrychange', function() {
            if (hiddenInput) {
                hiddenInput.value = iti.getSelectedCountryData().dialCode;
            }
        });

        // Set initial value
        if (hiddenInput) {
            hiddenInput.value = iti.getSelectedCountryData().dialCode;
        }
    });
});
</script>
<script src="{{ asset('front/js/individual-porterservice.js') }}"></script>
<script src="{{ asset('front/js/individual-porterservice.js') }}"></script>

@endpush