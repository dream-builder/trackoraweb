    @extends('layouts.app')
    @section('content')
        <style>
            body {
                font-family: 'Nunito', sans-serif;
                background: #f4f6fa;
                color: #17233f;
            }

            .content-wrapper {
                background: #f4f6fa;
            }



            .content-header h1 {
                font-size: 25px;
                font-weight: 800;
            }

            .dashboard-card {
                background: #fff;
                border-radius: 12px;
                border: 1px solid #e7ebf2;
                box-shadow: 0 2px 8px rgba(30, 50, 90, .045);
                margin-bottom: 15px;
                overflow: hidden;
            }

            .dashboard-card .card-header {
                background: #fff;
                border-bottom: 1px solid #edf0f5;
                padding: 14px 17px;
            }

            .dashboard-card .card-title {
                font-size: 16px;
                font-weight: 800;
                margin: 0;
            }

            .dashboard-card .card-body {
                padding: 16px;
            }

            .stat-card {
                border-radius: 12px;
                padding: 16px;
                min-height: 100px;
                display: flex;
                align-items: center;
                margin-bottom: 15px;
                border: 1px solid transparent;
                box-shadow: 1px 1px 1px #aaa;
            }

            .stat-card .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 22px;
                margin-right: 13px;
                flex-shrink: 0;
            }

            .stat-card h6 {
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 4px;
            }

            .stat-card h3 {
                font-size: 25px;
                font-weight: 800;
                margin: 0;
            }

            .stat-blue {
                background: #e8f3ff;
                color: #0866d9;
            }

            .stat-blue .stat-icon {
                background: #d4e8ff;
            }

            .stat-green {
                background: #e6f8f0;
                color: #07975a;
            }

            .stat-green .stat-icon {
                background: #d0f2e2;
            }

            .stat-purple {
                background: #f1eaff;
                color: #8751df;
            }

            .stat-purple .stat-icon {
                background: #e5d8ff;
            }

            .stat-orange {
                background: #fff3e5;
                color: #e58a16;
            }

            .stat-orange .stat-icon {
                background: #ffe7c5;
            }

            .stat-red {
                background: #ffebef;
                color: #e33e5c;
            }

            .stat-red .stat-icon {
                background: #ffd9e1;
            }

            .stat-cyan {
                background: #e5f7fa;
                color: #0795a8;
            }

            .stat-cyan .stat-icon {
                background: #cff0f5;
            }

            .school-cover {
                height: 112px;
                background:
                    linear-gradient(120deg,
                        rgba(23, 76, 131, 0.85),
                        rgba(49, 139, 208, 0.2)),
                    url('/images/school_building.jpg');

                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 42px;
            }

            .school-logo {
                width: 76px;
                height: 76px;

                background:
                    linear-gradient(120deg,
                        rgba(23, 76, 131, 0.25),
                        rgba(49, 139, 208, 0.10)),
                    url('/images/school_logo.png');

                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;

                border: 4px solid white;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 32px;
                color: #174c83;
                box-shadow: 0 2px 8px #0002;
                overflow: hidden;
            }

            .school-info {
                margin-top: -35px;
                position: relative;
                padding: 0 16px 10px;
            }

            .school-info h4 {
                font-size: 18px;
                font-weight: 800;
                margin-top: 7px;
            }

            .info-row {
                display: flex;
                justify-content: space-between;
                padding: 7px 0;
                border-bottom: 1px solid #edf0f5;
                font-size: 13px;
            }

            .info-row:last-child {
                border: none;
            }

            .info-row strong {
                font-weight: 800;
            }

            .map-container {
                height: 265px;
                background: #e4edf2;
                border-radius: 8px;
                overflow: hidden;
                position: relative;
            }

            #liveMap {
                height: 100%;
                width: 100%;
            }

            .map-label {
                position: absolute;
                top: 12px;
                left: 12px;
                z-index: 2;
                background: white;
                padding: 6px 10px;
                border-radius: 6px;
                font-size: 12px;
                box-shadow: 0 2px 5px #0002;
            }

            .live-dot {
                width: 8px;
                height: 8px;
                display: inline-block;
                border-radius: 50%;
                background: #19bd77;
                margin-right: 5px;
            }

            .overview-box {
                background: #f8f9fc;
                border-radius: 10px;
                padding: 13px 5px;
                text-align: center;
                margin-bottom: 10px;
            }

            .overview-box i {
                font-size: 23px;
                margin-bottom: 7px;
            }

            .overview-box h4 {
                font-size: 23px;
                font-weight: 800;
                margin: 3px 0;
            }

            .overview-box small {
                font-weight: 700;
                font-size: 12px;
            }

            .status-chip {
                display: inline-block;
                padding: 4px 10px;
                border-radius: 20px;
                font-size: 11px;
                font-weight: 800;
                white-space: nowrap;
            }

            .chip-green {
                background: #d9f7e8;
                color: #07864e;
            }

            .chip-blue {
                background: #dcecff;
                color: #0964ca;
            }

            .chip-purple {
                background: #eee3ff;
                color: #7a40d0;
            }

            .chip-orange {
                background: #fff0d9;
                color: #ca7a0c;
            }

            .chip-red {
                background: #ffe0e5;
                color: #d32e4d;
            }

            .chip-gray {
                background: #edf0f5;
                color: #68758b;
            }

            .table td,
            .table th {
                padding: 10px 8px;
                vertical-align: middle;
                font-size: 12px;
                border-top: 1px solid #edf0f5;
            }

            .table thead th {
                background: #f5f7fb;
                border: none;
                font-weight: 800;
            }

            .student-avatar {
                width: 30px;
                height: 30px;
                border-radius: 50%;
                background: #e6efff;
                color: #2672d9;
                display: inline-flex;
                justify-content: center;
                align-items: center;
                font-weight: 800;
                margin-right: 5px;
            }

            .route-item {
                display: flex;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #edf0f5;
                font-size: 13px;
            }

            .route-item:last-child {
                border: none;
            }

            .route-code {
                min-width: 65px;
                text-align: center;
                background: #e6f1ff;
                color: #176bd1;
                border-radius: 20px;
                padding: 5px 8px;
                font-weight: 800;
                margin-right: 12px;
            }

            .route-name {
                flex: 1;
            }

            .progress {
                height: 9px;
                border-radius: 10px;
                background: #e8edf4;
            }

            .progress-bar {
                border-radius: 10px;
            }

            .alert-item {
                padding: 10px 0;
                border-bottom: 1px solid #edf0f5;
                font-size: 12px;
            }

            .alert-item:last-child {
                border: none;
            }

            .alert-item small {
                color: #8993a4;
            }

            .quick-action {
                display: block;
                text-align: center;
                padding: 15px 5px;
                border-radius: 10px;
                text-decoration: none !important;
                font-size: 12px;
                font-weight: 800;
                min-height: 85px;
            }

            .quick-action i {
                display: block;
                font-size: 23px;
                margin-bottom: 8px;
            }

            .quick-blue {
                background: #e8f1ff;
                color: #176bd1;
            }

            .quick-purple {
                background: #f0e9ff;
                color: #8051d1;
            }

            .quick-green {
                background: #e4f8ef;
                color: #07975a;
            }

            .quick-orange {
                background: #fff0df;
                color: #d98518;
            }

            .btn-view {
                font-size: 12px;
                font-weight: 800;
            }

            @media(max-width: 767px) {
                .content-header h1 {
                    font-size: 21px;
                }

                .stat-card h3 {
                    font-size: 21px;
                }
            }

            .badge {
                font-weight: bold;
            }

            .badge.active {
                background-color: #28a745;
            }

            .badge.inactive {
                background-color: #dc3545;
            }

            .badge.picked_up {
                background-color: #17a2b8;
            }

            .badge.dropped_off {
                background-color: #ffc107;
                color: #212529;
            }
        </style>
        <!-- Main Content -->
        <div class="content-wrapper">

            <section class="content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-8">
                            <h1>&nbsp</h1>
                            <p class="text-muted mb-0">&nbsp</p>
                        </div>
                        <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                            <span class="status-chip chip-green">
                                <i class="fas fa-circle mr-1"></i> System Online
                            </span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <!-- BLOCK 1: STUDENT STATISTICS -->
                    <div class="row">

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-blue">
                                <div class="stat-icon"><i class="fa fa-users"></i></div>
                                <div>
                                    <h6>Total Students</h6>
                                    <h3>{{ $school->total_students }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-green">
                                <div class="stat-icon"><i class="fas fa-bus"></i></div>
                                <div>
                                    <h6>Travelling Today</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-purple">
                                <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <h6>Picked Up</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-orange">
                                <div class="stat-icon"><i class="fas fa-flag-checkered"></i></div>
                                <div>
                                    <h6>Dropped Off</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-cyan">
                                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                                <div>
                                    <h6>Active Students</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-red">
                                <div class="stat-icon"><i class="fas fa-user-times"></i></div>
                                <div>
                                    <h6>Inactive Students</h6>
                                    <h3>0</h3>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- BLOCK 2: SCHOOL + MAP + ROUTES OVERVIEW -->
                    <div class="row">

                        <!-- School Information -->
                        <div class="col-lg-4">
                            <div class="dashboard-card h-100">

                                <div class="school-cover">

                                </div>

                                <div class="school-info">
                                    <div class="school-logo">

                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <h4>{{ $school->school_name }}</h4>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i>
                                                {{ $school->address }}
                                            </small>
                                        </div>
                                        {{-- <a href="#" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a> --}}
                                    </div>

                                    <span class="badge badge-primary mt-2">{{ $school->short_name }}</span>

                                    <div class="mt-3">
                                        <div class="info-row">
                                            <span><i class="fas fa-school mr-1"></i> School Code </span>
                                            <strong>{{ $school->school_code }}</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-chalkboard mr-1"></i> Level</span>
                                            <strong>{{ $school->education_level }}</strong>
                                        </div>

                                        <div class="info-row">
                                            <span><i class="fas fa-phone mr-1"></i> Contact</span>
                                            <strong>{{ $school->phone }}</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-envelope mr-1"></i> Email</span>
                                            <strong>{{ $school->email }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Live Tracking -->
                        <div class="col-lg-8">
                            <div class="dashboard-card h-100">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-map-marked-alt text-primary mr-2"></i>
                                        Live Tracking
                                    </h3>
                                    <div class="card-tools">
                                        <span class="status-chip chip-green">
                                            <span class="live-dot"></span> Live
                                        </span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="map-container">
                                        <div class="map-label">
                                            <span class="live-dot"></span> 22 Active Buses
                                        </div>
                                        <div id="liveMap"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-bus text-primary"></i> Buses
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-map-marker-alt text-success"></i> Stops
                                        </small>
                                        <a href="#" class="btn-view">Full Map <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Travel Chart -->
                        {{-- <div class="col-lg-4">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-chart-pie text-primary mr-2"></i>
                                        Today's Overview
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div style="height:225px">
                                        <canvas id="travelChart"></canvas>
                                    </div>
                                    <div class="mt-2">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><i class="fas fa-circle text-primary mr-2"></i>Travelling</span>
                                            <strong>892 (71.5%)</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><i class="fas fa-circle text-success mr-2"></i>Picked Up</span>
                                            <strong>846 (67.8%)</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><i class="fas fa-circle text-purple mr-2"></i>Dropped Off</span>
                                            <strong>712 (57.1%)</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-circle text-secondary mr-2"></i>Not Travelled</span>
                                            <strong>356 (28.5%)</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}


                    </div>

                    <!-- BLOCK 3: STUDENTS + ROUTES + CHART -->
                    <div class="row" style="margin-top: 17px;">

                        <!-- Recent Students -->
                        <div class="col-lg-4">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-user-graduate text-primary mr-2"></i>
                                        Student List (Recent)
                                    </h3>
                                    <div class="card-tools">
                                        <a href="/student/school/{{ $school->id }}" class="btn-view">View
                                            All</a>
                                    </div>
                                </div>

                                <div class="card-body table-responsive p-0">
                                    {{-- {{ var_dump($students) }} --}}

                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Student</th>
                                                <th>Class</th>
                                                <th>Gender</th>
                                                <th>Route</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="student-status">
                                            @forelse ($students as $student)
                                                @php
                                                    // Demo status (replace with actual student travel status)
                                                    $status = 'Waiting';

                                                    $statusColors = [
                                                        'Picked Up' => 'green',
                                                        'Travelling' => 'blue',
                                                        'Dropped Off' => 'purple',
                                                        'Waiting' => 'orange',
                                                        'Absent' => 'red',
                                                    ];

                                                    $statusColor = $statusColors[$status] ?? 'gray';
                                                @endphp

                                                <tr>
                                                    <td>{{ $student->id }}</td>

                                                    <td>
                                                        <span class="student-avatar">
                                                            {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                                        </span>
                                                        <strong>{{ $student->full_name }}</strong>
                                                    </td>

                                                    <td>{{ $student->class }}</td>

                                                    <td>{{ $student->gender }}</td>

                                                    <td>
                                                        <span class="text-muted"></span>
                                                    </td>

                                                    <td id="s-{{ $student->id }}">
                                                        <span class="status-chip chip-{{ $statusColor }}">
                                                            {{ $status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted py-4">
                                                        <i class="fas fa-user-graduate fa-2x mb-2"></i>
                                                        <br>
                                                        No students found.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>

                        <!-- Routes -->
                        <div class="col-lg-4">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-route text-primary mr-2"></i>
                                        Routes
                                    </h3>
                                    <div class="card-tools">
                                        <a href="#" class="btn-view">View All</a>
                                    </div>
                                </div>

                                <div class="card-body">

                                    @foreach ($routes as $route)
                                        <div class="route-item">
                                            <span class="route-code">{{ $route->route_name }}</span>
                                            <div class="route-name">
                                                <strong>{{ $route->total_students }}</strong>
                                                <small class="text-muted d-block">
                                                    Students
                                                </small>
                                            </div>
                                            <i class="fas fa-bus text-primary"></i>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Routes & Buses Overview -->
                        <div class="col-lg-4">
                            <div class="dashboard-card h-100">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-route text-primary mr-2"></i>
                                        Routes & Buses Overview
                                    </h3>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="overview-box">
                                                <i class="fas fa-route text-primary"></i>
                                                <h4>28</h4>
                                                <small>Total Routes</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="overview-box">
                                                <i class="fas fa-bus text-info"></i>
                                                <h4>24</h4>
                                                <small>Total Buses</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="overview-box">
                                                <i class="fas fa-bus text-success"></i>
                                                <h4>22</h4>
                                                <small>Active Buses</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="overview-box">
                                                <i class="fas fa-bus text-danger"></i>
                                                <h4>2</h4>
                                                <small>Inactive Buses</small>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong class="text-sm">Ongoing Trips Today</strong>
                                        <strong class="text-sm">22 / 24 buses</strong>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: 92%"></div>
                                    </div>
                                    <small class="text-muted mt-2 d-block">92% of buses are operational</small>
                                </div>
                            </div>
                        </div>



                    </div>



                </div>
            </section>
        </div>
    @endsection

    @section('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
        <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ $mapConfig['MAP_KEY'] }}&callback=initMap">
        </script>

        <script>
            function initMap() {
                const map = new google.maps.Map(document.getElementById('liveMap'), {
                    center: {
                        lat: {{ $school->lat }},
                        lng: {{ $school->lng }}
                    },
                    zoom: 13,
                    mapTypeControl: false,
                    streetViewControl: false
                });

                // Replace these demo coordinates with live vehicle locations.
                // const buses = [{
                //         lat: 23.7937,
                //         lng: 90.4066
                //     },
                //     {
                //         lat: 23.7808,
                //         lng: 90.4152
                //     },
                //     {
                //         lat: 23.8103,
                //         lng: 90.4125
                //     }
                // ];

                // buses.forEach((position) => {
                //     new google.maps.Marker({
                //         position,
                //         map,
                //         title: 'School Bus',
                //         label: 'B'
                //     });
                // });
            }
        </script>

        {{-- <script>
            // Today's travel chart
            const ctx = document.getElementById('travelChart').getContext('2d');

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Travelling', 'Picked Up', 'Dropped Off', 'Not Travelled'],
                    datasets: [{
                        data: [892, 846, 712, 356],
                        backgroundColor: [
                            '#2672d9',
                            '#19b978',
                            '#9560e8',
                            '#a5afbf'
                        ],
                        borderWidth: 0,
                        hoverOffset: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        </script> --}}

        <script>
            $(document).ready(function() {

                // Student IDs
                const studentIds = [1013, 1014, 1006];

                function getStudentLocations() {

                    $.ajax({
                        url: 'http://192.168.0.112/api/v1/student/location',
                        type: 'GET',
                        data: {
                            student_ids: studentIds
                        },
                        dataType: 'json',

                        success: function(response) {

                            console.log('Student Locations:', response);

                            if (response.success && response.data.length > 0) {

                                $.each(response.data, function(index, item) {

                                    let studentId = item.student_id;
                                    let location = item.location;

                                    let latitude = parseFloat(location.latitude);
                                    let longitude = parseFloat(location.longitude);
                                    let status = location.status;
                                    let timestamp = location.timestamp;

                                    // console.log('Student ID:', studentId);
                                    // console.log('Latitude:', latitude);
                                    // console.log('Longitude:', longitude);
                                    // console.log('Status:', status);
                                    // console.log('Timestamp:', timestamp);

                                    // Update student marker on Google Map
                                    // updateStudentMarker(
                                    //     studentId,
                                    //     latitude,
                                    //     longitude,
                                    //     status
                                    // );

                                    row = '<span class="badge ' + status + '">' +
                                        ucfirst(status) + '</span>';

                                    $("#s-" + studentId).html(row);

                                });

                            }


                        },

                        error: function(xhr, status, error) {
                            console.error('Location API Error:', error);
                        }
                    });
                }

                // Execute immediately
                getStudentLocations();

                // Repeat every 5 seconds
                setInterval(function() {
                    getStudentLocations();
                }, 5000);

            });
        </script>
    @endsection
