@extends('layouts.app')
@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Drivers</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('driver.addnew') }}">Add New</a></li>
                        <li class="breadcrumb-item" aria-current="page"><a href="{{ route('driver.show') }}">Show All</a>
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
                <div class="col-sm-12">
                    <div class="card card-info card-outline mb-4">
                        <!--begin::Header-->
                        <div class="card-header">
                            <div class="card-title">List</div>
                        </div>
                        <!--end::Header-->

                        <div class="card-body p-0">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Age (Years)</th>
                                        <th>Gender</th>
                                        <th>Driving License No.</th>
                                        <th>Phone</th>
                                        <th>Assigned Routes</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    {{-- {{ var_dump($students) }} --}}

                                    @if (isset($drivers) && count($drivers) > 0)
                                        @foreach ($drivers as $driver)
                                            <tr class="align-middle" id="driver-row-{{ $driver->id }}">
                                                <td>{{ $driver->id }}</td>
                                                <td>{{ $driver->name }}</td>
                                                <td>{{ $driver->age }}</td>
                                                <td>{{ Str::ucfirst($driver->gender) }}</td>
                                                <td> {{ $driver->license_no }}</td>
                                                <td>{{ $driver->phone }}</td>
                                                <td id="assign-area-{{ $driver->id }}">@php
                                                    $routes = $driver->routes ? explode(',', $driver->routes) : [];
                                                @endphp


                                                    @foreach ($routes as $route)
                                                        <span class="custom-badge route assign-{{ $driver->id }}"
                                                            data-name="{{ $route }}" id=""
                                                            data-driver_id="{{ $driver->id }}">
                                                            {{ trim($route) }}
                                                            <i class="fas fa-times badge-close"></i>
                                                        </span>
                                                    @endforeach
                                                </td>

                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm assign"
                                                        title="Assign Route" data-driver_id="{{ $driver->id }}"
                                                        data-bus_id="" data-driver_name="{{ $driver->name }}">
                                                        <i class="bi bi-send-plus" style="color: white"></i>
                                                    </button>

                                                    <a href="/driver/edit/{{ $driver->id }}"
                                                        class="btn btn-primary btn-sm" title="Edit"
                                                        data-driver-id="{{ $driver->id }}"><i
                                                            class="bi bi-pencil-square"></i></a>
                                                    <span class="btn btn-danger btn-sm remove-driver pointer" title="Remove"
                                                        data-id="{{ $driver->id }}"
                                                        data-dinfo="Driver {{ $driver->name }} with ID {{ $driver->id }}"><i
                                                            class="bi bi-trash-fill"></i></span>

                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif



                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>


            </div>
        </div>
        <div id="assing-modal">
            <form class="needs-validation" novalidate="" action="/drivers/assignvehicle" method="POST"
                id="driver-assignroute">
                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Assign Route</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">


                                <input type="hidden" id="driver-id" name="driver_id">
                                <div class="form-group">
                                    <label class="form-label">Driver</label>
                                    <input type="text" class="form-control" id="driver-name" disabled="">
                                </div>


                                <div class="form-group">
                                    <label class="form-label">Assigned Routes</label>
                                    <select id="assigned_bus_id" class="form-control" name="route_id">
                                        <option value="0">Select</option>
                                        @if (isset($broutes))
                                            @if (is_array($broutes) && count($broutes) > 0)
                                                @foreach ($broutes as $route)
                                                    <option value="{{ $route->id }}">{{ $route->route_name }}
                                                        [{{ $route->route_source }}, {{ $route->route_destination }}]
                                                    </option>
                                                @endforeach
                                            @endif
                                        @endif
                                    </select>

                                </div>

                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default modal-close"
                                    data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="modal-save">Save</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->

            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <!--begin::JavaScript-->
    <script>
        $(document).ready(function() {
            $(".assign").click(function() {

                $("#driver-name").val($(this).data("driver_name"));
                $("#driver-id").val($(this).data("driver_id"));
                $("#modal-default").modal('show');

            });

            $(".modal-close").click(function() {
                $("#modal-default").modal('hide');
            });

            $("#modal-save").click(function() {

                //$("#driver-assignbus").submit();

                //$("#modal-default").modal('hide');
            });
            $(".remove-driver").on("click", function() {
                driverId = $(this).data("id");
                driverInfo = $(this).data("dinfo");

                Swal.fire({
                    title: "Are you sure?",
                    //text: "Do you want to remove <strong>" + driverInfo + "</strong>?",
                    html: `Do you want to remove <strong>${driverInfo}</strong>?`,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#loading").css('visibility', 'visible');
                        $.ajax({
                            url: '/drivers/' + driverId,
                            type: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {

                                // Remove row from table (optional)
                                $('#driver-row-' + driverId).remove();
                                $("#loading").css('visibility', 'hidden');
                                $('#driver-row-' + driverId).slideUp(400, function() {
                                    $(this).remove();
                                });
                            },
                            error: function(xhr) {
                                alert('Something went wrong!');
                                console.log(xhr.responseText);
                                $("#loading").css('visibility', 'hidden');
                            }
                        });
                    }
                });

            });

        });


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

        document.getElementById('driver-assignroute').addEventListener('submit', function(e) {

            e.preventDefault(); // prevent actual submit
            const form = this;
            const formData = new FormData(form);
            const token = $('input[name="_token"]').val();
            const isValid = validateBootstrapForm('driver-assignroute');

            // console.log(formData);

            if (isValid) {
                $("#loading").css('visibility', 'visible');
                $.ajax({
                    url: '/drivers/assignroute',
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

                            $("#modal-default").modal('hide');
                            $("#loading").css('visibility', 'hidden');

                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: data.message,
                                timer: 2500,
                                showConfirmButton: false,
                            });



                            //add assign label
                            let driverId = formData.get('driver_id');
                            let routeId = formData.get('route_id');
                            let routeText = $('#assigned_bus_id option:selected').text();

                            let opt = `
                                        <span class="custom-badge route assign-${driverId}"
                                            data-name="${routeText}"
                                            data-driver_id="${driverId}"
                                            data-route_id="${routeId}">
                                            ${routeText}
                                            <i class="fas fa-times badge-close"></i>
                                        </span>
                                    `;

                            $('#assign-area-' + driverId).append(opt);

                            form.reset();


                            // alert("Assigned");
                        } else {
                            $("#loading").css('visibility', 'hidden');
                            alert(data.message);

                        }
                    },
                    error: function(xhr) {
                        json = JSON.parse(xhr.responseText);
                        $("#loading").css('visibility', 'hidden');
                        Swal.fire({
                            icon: 'info',
                            title: 'Already Registered',
                            text: json.message,
                        });
                    }
                });
            } else {
                console.log('Form is not valid');
            }
        });
    </script>

    <script>
        //unassing
        $(document).on('click', ".route", function() {

            var driver_id = $(this).data('driver_id');
            var route_name = $(this).data('name');
            var span = $(this);


            Swal.fire({
                title: "Are you sure?",
                text: "You want to unassing route:  " + route_name,
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "No"
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#loading").css('visibility', 'visible');
                    $.ajax({
                        url: "/drivers/unassignroute",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            route_name: route_name,
                            driver_id: driver_id
                        },
                        success: function() {

                            //$("#route-" + route_id).remove();
                            $("#loading").css('visibility', 'hidden');
                            $(span).slideUp(400, function() {
                                $(this).remove();
                            });
                        }

                    });
                } else {
                    $("#loading").css('visibility', 'hidden');

                }
            });
        });
    </script>
@endsection
