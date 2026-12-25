@extends('layouts.app')
@section('content')
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Schools</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('student.create') }}">Add New</a></li>
                        <li class="breadcrumb-item" aria-current="page">Show All</li>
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

                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>School Name</th>
                                        <th>Code</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($schools as $school)
                                        <tr id="school-{{ $school->id }}">
                                            <td>{{ $school->school_name }}</td>
                                            <td>{{ $school->school_code }}</td>
                                            <td>{{ $school->phone }}</td>
                                            <td>{{ $school->email }}</td>
                                            <td>{{ $school->address }}</td>
                                            <td>
                                                <span class="pointer">
                                                    <a href="/school/dashboard/{{ $school->id }}" class="text-primary"
                                                        title="Dashboard"><i class="bi bi-window-dock"></i></a>
                                                </span>
                                                <span class="pointer">
                                                    <a href="/school/edit/{{ $school->id }}" class="text-primary"
                                                        title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                </span>

                                                {{-- <span data-route_id="{{ $school->id }}"
                                                    data-name="{{ $school->school_name }}" class="route-remove pointer"
                                                    style="color: red"><i class="bi bi-trash-fill"></i></span> --}}
                                            </td>
                                        </tr>
                                    @endforeach




                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>

    <style>
        .pointer {
            cursor: pointer;
        }
    </style>
@endsection

@section('scripts')
    {{-- <script>
        $(document).ready(function() {
            $(".route-detail").click(function() {

                $("#loading").css('visibility', 'visible');

                var route_id = $(this).data('route_id');

                $.ajax({

                    url: '/routes/view?route_id=' + route_id,
                    method: 'GET',
                    contentType: 'application/json',
                    //data: JSON.stringify(data),
                    success: function(response) {

                        $("#route-detail-modal-body").html(response);
                        $("#route-detail-modal").modal("show");
                        $("#loading").css('visibility', 'hidden');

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




            });

            $(".route-remove").click(function() {

                var route_id = $(this).data('route_id');
                var route_name = $(this).data('name');


                Swal.fire({
                    title: "Are you sure?",
                    text: "You want to remove route:  " + route_name,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $("#loading").css('visibility', 'visible');
                        $.ajax({
                            url: "/routes/delete",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                route_id: route_id
                            },
                            success: function() {

                                $("#route-" + route_id).remove();
                                $("#loading").css('visibility', 'hidden');
                                Swal.fire("Deleted!", "Route has been removed",
                                    "success");
                            }
                        });
                    } else {
                        $("#loading").css('visibility', 'hidden');
                        //Swal.fire("Cancelled", "Your data is safe!", "info");
                    }
                });
            });
        });
    </script> --}}
@endsection
