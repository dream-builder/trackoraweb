@extends('layouts.app')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">School Management</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">Add New School</li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('school.show') }}">Show All</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            <div class="row">

                <!-- School Registration Form -->
                <div class="col-md-7">

                    <div class="card card-info card-outline mb-4">

                        <div class="card-header">
                            <div class="card-title">School Information</div>
                        </div>

                        <form class="needs-validation" id="school-reg" novalidate method="POST"
                            action="{{ route('school.update') }}">
                            <input type="hidden" name="id" value="{{ $school->id }}">
                            @csrf

                            <div class="card-body">

                                <div class="row g-3">

                                    <!-- School Code -->
                                    <div class="col-md-6">
                                        <label class="form-label">School Code *</label>
                                        <input type="text" class="form-control" name="school_code" placeholder="SCH-001"
                                            value="{{ $school->school_code }}" required>
                                        <div class="invalid-feedback">
                                            School code is required.
                                        </div>
                                    </div>

                                    <!-- School Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">School Name *</label>
                                        <input type="text" class="form-control" name="school_name"
                                            placeholder="Enter school name" value="{{ $school->school_name }}" required>
                                        <div class="invalid-feedback">
                                            School name is required.
                                        </div>
                                    </div>

                                    <!-- Short Name -->
                                    <div class="col-md-6">
                                        <label class="form-label">Short Name</label>
                                        <input type="text" class="form-control" name="short_name"
                                            value="{{ $school->short_name }}" placeholder="School abbreviation">
                                    </div>

                                    <!-- School Type -->
                                    <div class="col-md-6">
                                        <label class="form-label">School Type</label>
                                        <select class="form-select" name="school_type">
                                            <option value="">Choose...</option>
                                            @foreach ($school_type as $type)
                                                <option value="{{ $type->id }}" @selected(old('school_type', $school->school_type) == $type->id)>
                                                    {{ $type->type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Education Level -->
                                    <div class="col-md-6">
                                        <label class="form-label">Education Level</label>
                                        <select class="form-select" name="education_level">
                                            <option value="">Choose...</option>
                                            @foreach ($edu_level as $level)
                                                <option value="{{ $level->id }}" @selected($level->id == $school->education_level)>
                                                    {{ $level->level }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- School Board -->
                                    <div class="col-md-6">
                                        <label class="form-label">School Board ID</label>
                                        <input type="number" class="form-control" name="school_board_id"
                                            value="{{ $school->school_board_id }}" placeholder="School board ID">
                                    </div>

                                    <!-- Province -->
                                    <div class="col-md-6">
                                        <label class="form-label">Province ID</label>
                                        <input type="number" class="form-control" name="province_id"
                                            value="{{ $school->province_id }}" placeholder="Province ID">
                                    </div>

                                    <!-- District -->
                                    <div class="col-md-6">
                                        <label class="form-label">District ID</label>
                                        <input type="number" class="form-control" name="district_id"
                                            value="{{ $school->district_id }}" placeholder="District ID">
                                    </div>

                                    <!-- Address -->
                                    <div class="col-md-12">
                                        <label class="form-label">School Address</label>
                                        <textarea class="form-control" name="address" id="address" rows="2" placeholder="Enter complete school address">{{ $school->address }}</textarea>
                                    </div>

                                    <!-- Latitude -->
                                    <div class="col-md-6">
                                        <label class="form-label">Latitude</label>
                                        <input type="number" step="any" class="form-control" name="lat"
                                            id="lat" placeholder="Latitude" value="{{ $school->lat }}">
                                    </div>

                                    <!-- Longitude -->
                                    <div class="col-md-6">
                                        <label class="form-label">Longitude</label>
                                        <input type="number" step="any" class="form-control" name="lng"
                                            id="lng" placeholder="Longitude" value="{{ $school->lng }}">
                                    </div>

                                    <!-- Website -->
                                    <div class="col-md-6">
                                        <label class="form-label">Website</label>
                                        <input type="url" class="form-control" name="website"
                                            placeholder="https://www.school.ca" value="{{ $school->website }}">
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email"
                                            placeholder="info@school.ca" value="{{ $school->email }}">
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <input type="text" class="form-control" name="phone"
                                            placeholder="+1-416-123-4567" value="{{ $school->phone }}">
                                    </div>



                                    <!-- Established Year -->
                                    <div class="col-md-6">
                                        <label class="form-label">Established Year</label>
                                        <input type="number" class="form-control" name="established_year"
                                            min="1800" max="2100" placeholder="e.g. 1995"
                                            value="{{ $school->established_year }}">
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <label class="form-label">School Status</label>
                                        <select class="form-select" name="school_status">
                                            <option value="Active" @selected($school->school_status == 'Active')>Active</option>
                                            <option value="Inactive" @selected($school->school_status == 'Inactive')>Inactive</option>
                                            <option value="Closed" @selected($school->school_status == 'Closed')>Closed</option>
                                        </select>
                                    </div>

                                    <!-- Logo -->
                                    {{-- <div class="col-md-12">
                                        <label class="form-label">School Logo Path</label>
                                        <input type="text" class="form-control" name="logo"
                                            placeholder="uploads/schools/logo.png" value="{{ $school->school_code }}">
                                    </div> --}}

                                </div>
                            </div>

                            <div class="card-footer">
                                <button class="btn btn-success" type="submit">
                                    <i class="bi bi-floppy-fill"></i>
                                    Save School Information
                                </button>

                                <button class="btn btn-secondary" type="reset">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

                <!-- School Location Map -->
                <div class="col-md-5">

                    <div class="card card-info card-outline mb-4">

                        <div class="card-header">
                            <div class="card-title">
                                <i class="bi bi-geo-alt-fill"></i>
                                School Location
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="input-group mb-3">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Search school location...">
                            </div>

                            <div id="map" style="width:100%; height:450px;">
                            </div>

                            <small class="text-muted mt-2 d-block">
                                Search for the school address or drag the marker
                                to select the exact school location.
                            </small>

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let map, marker, autocomplete;

        async function initMap() {

            const {
                Map
            } = await google.maps.importLibrary("maps");
            const {
                AdvancedMarkerElement
            } =
            await google.maps.importLibrary("marker");
            const {
                Autocomplete
            } =
            await google.maps.importLibrary("places");

            const defaultPos = {
                lat: {{ config('map.INIT_LAT') }},
                lng: {{ config('map.INIT_LNG') }}
            };

            map = new Map(document.getElementById("map"), {
                center: defaultPos,
                zoom: 12,
                mapId: "{{ config('map.MAP_KEY') }}"
            });

            marker = new AdvancedMarkerElement({
                position: defaultPos,
                map: map,
                gmpDraggable: true
            });

            autocomplete = new Autocomplete(
                document.getElementById("searchInput")
            );

            autocomplete.bindTo("bounds", map);

            autocomplete.addListener("place_changed", () => {

                const place = autocomplete.getPlace();

                if (!place.geometry) return;

                map.setCenter(place.geometry.location);
                map.setZoom(16);

                setLocation(
                    place.geometry.location.lat(),
                    place.geometry.location.lng()
                );
            });

            marker.addListener("dragend", () => {

                const position = marker.position;

                setLocation(
                    position.lat,
                    position.lng
                );

            });

            setLocation(defaultPos.lat, defaultPos.lng);
        }

        function setLocation(lat, lng) {

            const position = {
                lat: parseFloat(lat),
                lng: parseFloat(lng)
            };

            marker.position = position;

            document.getElementById('lat').value =
                position.lat.toFixed(7);

            document.getElementById('lng').value =
                position.lng.toFixed(7);

        }
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ $mapConfig['MAP_KEY'] }}&libraries=places,marker&callback=initMap"
        async defer></script>

    <script>
        $('#school-reg').on('submit', function(e) {

            e.preventDefault();

            const form = this;

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            const formData = new FormData(form);
            const token = $('input[name="_token"]').val();

            $("#loading").css('visibility', 'visible');

            $.ajax({

                url: "{{ route('school.update') }}",
                method: "POST",

                headers: {
                    'X-CSRF-TOKEN': token
                },

                data: formData,
                processData: false,
                contentType: false,

                success: function(data) {

                    $("#loading").css('visibility', 'hidden');

                    if (data.status === 'success') {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: data.message,
                            timer: 2500,
                            showConfirmButton: false
                        });


                        form.classList.remove('was-validated');

                        if (marker) {
                            const defaultPos = {
                                lat: {{ config('map.INIT_LAT') }},
                                lng: {{ config('map.INIT_LNG') }}
                            };

                            map.setCenter(defaultPos);
                            marker.position = defaultPos;
                        }

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message
                        });

                    }

                },

                error: function(xhr) {

                    $("#loading").css('visibility', 'hidden');

                    let message = 'Unable to save school information.';

                    if (xhr.responseJSON) {

                        if (xhr.responseJSON.errors) {
                            message = Object.values(xhr.responseJSON.errors)
                                .flat()
                                .join('\n');
                        } else {
                            message = xhr.responseJSON.message || message;
                        }
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: message
                    });
                }

            });

        });
    </script>
@endsection
