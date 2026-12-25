@extends('layouts.app')
@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Student Edit</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">Add New</li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ route('student.show') }}">Show All</a>
                        </li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-sm-6">
                    <div class="card card-info card-outline mb-4">
                        <!--begin::Header-->
                        <div class="card-header">
                            <div class="card-title">Add New</div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Form-->
                        <?php $pickupPoint = json_decode($student->pickup_point, true); ?>
                        {{-- {{ var_dump($student) }} --}}
                        <form class="needs-validation" novalidate="" action="/student/update" method="POST"
                            id="student-reg">
                            <input type="hidden" name="student_id" value="{{ $student->student_id }}">
                            @csrf
                            <!--begin::Body-->
                            <div class="card-body">
                                <!--begin::Row-->
                                <div class="row g-3">
                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="form-label">First name</label>
                                        <input type="text" class="form-control" id="validationCustom01" name="first_name"
                                            required="" value="{{ $student->first_name }}">
                                        <div class="valid-feedback">Looks good!</div>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom02" class="form-label">Last name</label>
                                        <input type="text" class="form-control" id="validationCustom02" name="last_name"
                                            required="" value="{{ $student->last_name }}">
                                        <div class="valid-feedback">Looks good!</div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom04" class="form-label">Gender</label>
                                        <select class="form-select" id="validationCustom04" name="gender" required="">

                                            <option @if ($student->gender == 'Male') selected="selected" @endif>Male
                                            </option>
                                            <option @if ($student->gender == 'Female') selected="selected" @endif>Female
                                            </option>
                                        </select>
                                        <div class="invalid-feedback">Please select a gender.</div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustomUsername" class="form-label">Date of Birth</label>
                                        <div class="input-group has-validation">
                                            <input type="date" class="form-control" id="validationCustomUsername"
                                                aria-describedby="inputGroupPrepend" required="" name="dob"
                                                value="{{ $student->date_of_birth }}">
                                            <div class="invalid-feedback">Please choose a Date.</div>
                                        </div>
                                    </div>
                                    <!--end::Col-->
                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom03" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="validationCustom03" name="email"
                                            required="" value="{{ $student->email }}">
                                        <div class="invalid-feedback">Please provide a valid email.</div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom05" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="validationCustom05"
                                            name="phone_number" required="" value="{{ $student->phone_number }}">
                                        <div class="invalid-feedback">Please provide a phone.</div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom05" class="form-label">Address</label>
                                        <input type="text" class="form-control" id="validationCustom05" name="address"
                                            required="" value="{{ $student->address }}">
                                        <div class="invalid-feedback">Please provide an address.</div>
                                    </div>
                                    <!--end::Col-->

                                    <!-- School -->
                                    <div class="col-md-6">
                                        <label class="form-label">School</label>
                                        <select class="form-select" name="school" required>
                                            <option value="">Choose...</option>
                                            @foreach ($schools as $school)
                                                <option value="{{ $school->id }}"
                                                    @if ($school->id == $student->school_id) selected @endif>
                                                    {{ $school->school_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom05" class="form-label">Class</label>
                                        <input type="text" class="form-control" id="validationCustom05"
                                            name="class" required="" value="{{ $student->class }}">
                                        <div class="invalid-feedback">Please provide class information.</div>
                                    </div>
                                    <!--end::Col-->


                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="validationCustom05" class="form-label">Roll Number</label>
                                        <input type="text" class="form-control" id="validationCustom05"
                                            name="roll_number" required="" value="{{ $student->roll_number }}">
                                        <div class="invalid-feedback">Please provide a roll number.</div>
                                    </div>
                                    <!--end::Col-->

                                    <!--begin::Col-->
                                    <div class="col-md-6">
                                        <label for="pickup_location" class="form-label">Pickup Location</label>
                                        <input type="text" class="form-control" id="pickup_location"
                                            name="pickup_location" required="" value="{{ $student->pickup_point }}">
                                        <div class="invalid-feedback">Pickup Location</div>
                                    </div>
                                    <!--end::Col-->


                                    <!--begin::Col-->
                                    <div class="col-md-6">

                                        <label for="validationCustom04" class="form-label">Route</label>
                                        <select class="form-select" id="validationCustom04" name="route"
                                            required="">

                                            @foreach ($routes as $route)
                                                <option value="{{ $route->id }}"
                                                    @if ($route->id == $student->route_id) selected="selected" @endif>
                                                    {{ $route->route_name }}</option>
                                            @endforeach


                                        </select>
                                        <div class="invalid-feedback">Please select a route</div>
                                    </div>
                                    <!--end::Col-->


                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                                <button class="btn btn-success" type="submit"><i class="bi bi-floppy-fill"></i>
                                    Save Student Information</button>
                            </div>
                            <!--end::Footer-->
                        </form>
                        <!--end::Form-->

                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card card-info card-outline mb-4">
                        <!--begin::Header-->
                        <div class="card-header">
                            <div class="card-title">Student Pickup Location</div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body">


                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="nav-icon bi bi-pin-map-fill"></i></span>
                                </div>
                                <input id="searchInput" type="text" class="form-control"
                                    placeholder="Search a place...">
                            </div>

                            <div id="map" style="width: 100%; height:400px; background-color:#FF0">
                            </div>

                            <script>
                                let map, marker, autocomplete;

                                async function initMap() {
                                    // Load core maps library
                                    const {
                                        Map
                                    } = await google.maps.importLibrary("maps");
                                    const {
                                        Marker
                                    } = await google.maps.importLibrary("marker");
                                    const {
                                        Autocomplete
                                    } = await google.maps.importLibrary("places");

                                    // const defaultPos = {
                                    //     lat: {{ config('map.INIT_LAT') }},
                                    //     lng: {{ config('map.INIT_LNG') }}
                                    // }; // Dhaka

                                    const defaultPos = {
                                        lat: {{ $pickupPoint[0] }},
                                        lng: {{ $pickupPoint[1] }}
                                    };

                                    console.log(defaultPos);

                                    map = new Map(document.getElementById("map"), {
                                        center: defaultPos,
                                        zoom: 13
                                    });

                                    marker = new Marker({
                                        position: defaultPos,
                                        map: map,
                                        draggable: true
                                    });

                                    // Setup autocomplete
                                    autocomplete = new Autocomplete(document.getElementById("searchInput"));
                                    autocomplete.bindTo("bounds", map);

                                    autocomplete.addListener("place_changed", () => {
                                        const place = autocomplete.getPlace();
                                        if (!place.geometry) return;

                                        map.setCenter(place.geometry.location);
                                        map.setZoom(15);
                                        marker.setPosition(place.geometry.location);
                                    });

                                    // When marker is manually dragged
                                    marker.addListener("dragend", () => {
                                        const p = marker.getPosition();
                                        document.querySelector("#searchInput").value =
                                            `${p.lat().toFixed(6)}, ${p.lng().toFixed(6)}`;

                                        document.querySelector("#pickup_location").value =
                                            `[${p.lat().toFixed(6)}, ${p.lng().toFixed(6)}]`;


                                    });
                                }
                            </script>

                            <!-- Load Google Maps JS API -->
                            <script src="https://maps.googleapis.com/maps/api/js?key={{ $mapConfig['MAP_KEY'] }}&callback=initMap" async defer
                                loading="async"></script>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!--begin::JavaScript-->
    <script>
        function validateBootstrapForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;

            if (form.checkValidity()) {
                form.classList.remove('was-validated');
                return true;
            } else {
                form.classList.add('was-validated');
                return false;
            }
        }


        document.getElementById('student-reg').addEventListener('submit', function(e) {

            e.preventDefault(); // prevent actual submit
            const form = this;
            const formData = new FormData(form);
            const token = $('input[name="_token"]').val();
            const isValid = validateBootstrapForm('student-reg');



            if (isValid) {
                $("#loading").css('visibility', 'visible');
                $.ajax({
                    url: '/student/update',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token
                    },
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        const messageBox = $('#responseMessage');

                        if (data.status === 'success') {


                            $("#loading").css('visibility', 'hidden');

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message,
                                timer: 2500,
                                showConfirmButton: false,
                            });



                            //messageBox.html(`<p style="color: green;">${}</p>`);
                            form.reset();
                        } else if (data.status === 'error') {

                            $("#loading").css('visibility', 'hidden');

                            Swal.fire({
                                icon: 'danger',
                                title: 'Already Exists',
                                text: data.message,
                                timer: 2500,
                                showConfirmButton: true,
                            });

                        } else {
                            $("#loading").css('visibility', 'hidden');
                            alert(data.message);
                        }
                    },
                    error: function(xhr) {
                        $("#loading").css('visibility', 'hidden');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseText,
                        });
                    }
                });
            } else {
                console.log('Form is not valid');
            }
        });
    </script>
@endsection
