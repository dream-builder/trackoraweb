

{{-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trackora | School Dashboard</title>

    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #f4f6fa;
            color: #17233f;
        }

        .content-wrapper {
            background: #f4f6fa;
        }

        .main-sidebar {
            background: #102b52;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, .1) !important;
        }

        .brand-text {
            font-weight: 800 !important;
        }

        .nav-sidebar .nav-link {
            border-radius: 7px;
            margin-bottom: 5px;
        }

        .nav-sidebar .nav-link.active {
            background: #2672d9 !important;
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
            background: linear-gradient(120deg, #174c83, #318bd0);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 42px;
        }

        .school-logo {
            width: 76px;
            height: 76px;
            background: white;
            border: 4px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #174c83;
            box-shadow: 0 2px 8px #0002;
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
    </style>
</head> --}}

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item d-none d-sm-inline-block">
                    <span class="nav-link">
                        <i class="far fa-calendar-alt mr-1"></i>
                        {{ now()->format('D, d M Y') }}
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-user-circle mr-1"></i>
                        School Admin
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">

            <a href="{{ url('/dashboard') }}" class="brand-link">
                <i class="fas fa-bus-alt ml-3 mr-2"></i>
                <span class="brand-text">Trackora</span>
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <i class="fas fa-school text-white fa-2x"></i>
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">My School</a>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}" class="nav-link active">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-graduate"></i>
                                <p>Students</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-route"></i>
                                <p>Routes & Buses</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-map-marked-alt"></i>
                                <p>Live Trips</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-calendar-check"></i>
                                <p>Attendance</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon far fa-bell"></i>
                                <p>Notifications</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>Reports</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>School Settings</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="content-wrapper">

            <section class="content-header">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-sm-8">
                            <h1><i class="fas fa-school text-primary mr-2"></i> My School</h1>
                            <p class="text-muted mb-0">School Transport Management Dashboard</p>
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
                                <div class="stat-icon"><i class="fas fa-users"></i></div>
                                <div>
                                    <h6>Total Students</h6>
                                    <h3>1,248</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-green">
                                <div class="stat-icon"><i class="fas fa-bus"></i></div>
                                <div>
                                    <h6>Travelling Today</h6>
                                    <h3>892</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-purple">
                                <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <h6>Picked Up</h6>
                                    <h3>846</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-orange">
                                <div class="stat-icon"><i class="fas fa-flag-checkered"></i></div>
                                <div>
                                    <h6>Dropped Off</h6>
                                    <h3>712</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-cyan">
                                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                                <div>
                                    <h6>Active Students</h6>
                                    <h3>1,210</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 col-6">
                            <div class="stat-card stat-red">
                                <div class="stat-icon"><i class="fas fa-user-times"></i></div>
                                <div>
                                    <h6>Inactive Students</h6>
                                    <h3>38</h3>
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
                                    <i class="fas fa-school"></i>
                                </div>

                                <div class="school-info">
                                    <div class="school-logo">
                                        <i class="fas fa-book-open"></i>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h4>My School</h4>
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt"></i>
                                                Banani, Dhaka, Bangladesh
                                            </small>
                                        </div>
                                        <a href="#" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </div>

                                    <span class="badge badge-primary mt-2">CBSE</span>

                                    <div class="mt-3">
                                        <div class="info-row">
                                            <span><i class="fas fa-school mr-1"></i> School Code</span>
                                            <strong>MS-1001</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-chalkboard mr-1"></i> Classes</span>
                                            <strong>Play to Grade 12</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-chalkboard-teacher mr-1"></i> Teachers</span>
                                            <strong>86</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-phone mr-1"></i> Contact</span>
                                            <strong>+880 2 9876543</strong>
                                        </div>
                                        <div class="info-row">
                                            <span><i class="fas fa-envelope mr-1"></i> Email</span>
                                            <strong>info@myschool.edu.bd</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Live Tracking -->
                        <div class="col-lg-4">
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
                                        <a href="#" class="btn-view">Full Map <i
                                                class="fas fa-arrow-right"></i></a>
                                    </div>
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

                    <!-- BLOCK 3: STUDENTS + ROUTES + CHART -->
                    <div class="row">

                        <!-- Recent Students -->
                        <div class="col-lg-4">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-user-graduate text-primary mr-2"></i>
                                        Student List (Recent)
                                    </h3>
                                    <div class="card-tools">
                                        <a href="#" class="btn-view">View All</a>
                                    </div>
                                </div>

                                <div class="card-body table-responsive p-0">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Student</th>
                                                <th>Class</th>
                                                <th>Route</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $students = [
                                                    ['1006', 'Rashmi Ahmed', 'Grade 2', 'R-201', 'Picked Up', 'green'],
                                                    ['1007', 'Arman Hossain', 'Grade 3', 'R-201', 'Travelling', 'blue'],
                                                    [
                                                        '1011',
                                                        'Nabila Khan',
                                                        'Grade 2',
                                                        'R-203',
                                                        'Dropped Off',
                                                        'purple',
                                                    ],
                                                    ['1023', 'Faiz Rahman', 'Grade 4', 'R-204', 'Travelling', 'blue'],
                                                    ['1030', 'Aisha Noor', 'Grade 1', 'R-205', 'Waiting', 'orange'],
                                                ];
                                            @endphp

                                            @foreach ($students as $student)
                                                <tr>
                                                    <td>{{ $student[0] }}</td>
                                                    <td>
                                                        <span class="student-avatar">
                                                            {{ strtoupper(substr($student[1], 0, 1)) }}
                                                        </span>
                                                        <strong>{{ $student[1] }}</strong>
                                                    </td>
                                                    <td>{{ $student[2] }}</td>
                                                    <td>{{ $student[3] }}</td>
                                                    <td>
                                                        <span class="status-chip chip-{{ $student[5] }}">
                                                            {{ $student[4] }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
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
                                    @php
                                        $routes = [
                                            ['R-201', 'Banani - School', 42, 'primary'],
                                            ['R-202', 'Gulshan - School', 38, 'success'],
                                            ['R-203', 'Mohakhali - School', 40, 'purple'],
                                            ['R-204', 'Niketon - School', 36, 'orange'],
                                        ];
                                    @endphp

                                    @foreach ($routes as $route)
                                        <div class="route-item">
                                            <span class="route-code">{{ $route[0] }}</span>
                                            <div class="route-name">
                                                <strong>{{ $route[1] }}</strong>
                                                <small class="text-muted d-block">
                                                    {{ $route[2] }} Students
                                                </small>
                                            </div>
                                            <i class="fas fa-bus text-primary"></i>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Travel Chart -->
                        <div class="col-lg-4">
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
                        </div>

                    </div>

                    <!-- BLOCK 4: ATTENDANCE + BUS STATUS + ALERTS + ACTIONS -->
                    <div class="row">

                        <!-- Attendance -->
                        <div class="col-lg-3 col-md-6">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-calendar-check text-success mr-2"></i>
                                        Attendance Today
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong class="text-sm">Present</strong>
                                        <strong>1,210 (97%)</strong>
                                    </div>
                                    <div class="progress mb-3">
                                        <div class="progress-bar bg-success" style="width:97%"></div>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <strong class="text-sm">Absent</strong>
                                        <strong>38 (3%)</strong>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-danger" style="width:3%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bus Status -->
                        <div class="col-lg-3 col-md-6">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-bus text-primary mr-2"></i>
                                        Buses Status
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span><i class="fas fa-circle text-success mr-2"></i>On Trip</span>
                                        <strong>22</strong>
                                    </div>
                                    <div class="d-flex justify-content-between mb-3">
                                        <span><i class="fas fa-circle text-primary mr-2"></i>Idle</span>
                                        <strong>0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span><i class="fas fa-circle text-warning mr-2"></i>Maintenance</span>
                                        <strong>2</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Alerts -->
                        <div class="col-lg-3 col-md-6">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="far fa-bell text-warning mr-2"></i>
                                        Alerts & Notifications
                                    </h3>
                                    <div class="card-tools">
                                        <a href="#" class="btn-view">View All</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="alert-item">
                                        <i class="fas fa-exclamation-circle text-danger mr-2"></i>
                                        Bus B-014 is offline for 12 mins
                                        <small class="float-right">10:24 AM</small>
                                    </div>
                                    <div class="alert-item">
                                        <i class="fas fa-exclamation-triangle text-warning mr-2"></i>
                                        Route R-203 running 8 mins late
                                        <small class="float-right">09:50 AM</small>
                                    </div>
                                    <div class="alert-item">
                                        <i class="fas fa-info-circle text-primary mr-2"></i>
                                        New student added: Aisha Noor
                                        <small class="float-right">09:15 AM</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-lg-3 col-md-6">
                            <div class="dashboard-card">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-bolt text-warning mr-2"></i>
                                        Quick Actions
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6 mb-2">
                                            <a href="#" class="quick-action quick-blue">
                                                <i class="fas fa-user-plus"></i>
                                                Add Student
                                            </a>
                                        </div>
                                        <div class="col-6 mb-2">
                                            <a href="#" class="quick-action quick-purple">
                                                <i class="fas fa-route"></i>
                                                Add Route
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="quick-action quick-green">
                                                <i class="fas fa-bus"></i>
                                                Add Bus
                                            </a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="quick-action quick-orange">
                                                <i class="fas fa-comment-dots"></i>
                                                Send Message
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </section>
        </div>



    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <script>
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
    </script>

    <!-- Google Maps: Add your API key and initialize map -->
    <!--
<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap">
</script>

<script>
    function initMap() {
        const map = new google.maps.Map(document.getElementById('liveMap'), {
            center: {
                lat: 23.7937,
                lng: 90.4066
            },
            zoom: 13,
            mapTypeControl: false,
            streetViewControl: false
        });

        // Replace these demo coordinates with live vehicle locations.
        const buses = [{
                lat: 23.7937,
                lng: 90.4066
            },
            {
                lat: 23.7808,
                lng: 90.4152
            },
            {
                lat: 23.8103,
                lng: 90.4125
            }
        ];

        buses.forEach((position) => {
            new google.maps.Marker({
                position,
                map,
                title: 'School Bus',
                label: 'B'
            });
        });
    }
</script>
-->

</body>

</html>
