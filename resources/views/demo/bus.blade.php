@extends('layouts.app')
@section('content')
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Bus Demo</h3>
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
                    <div class="card card-outline mb-4">
                        <!--begin::Header-->
                        <div class="card-header">
                            <div class="card-title">
                                <div class="com-sm-4">
                                    Update bus postion

                                </div>
                            </div>
                        </div>
                        <!--end::Header-->

                        <div class="card-body ">

                            <label class="form-label">Select Bus</label>
                            <select id="bus" class="form-select">
                                <option selected="selected"></option>
                                @foreach ($routes as $route)
                                    <option class="form-control" value="{{ $route->id }}">{{ $route->route_name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>
                        <div class="card-footer">
                            <button class="btn btn-primary" id="start-demo">Start Demo</button>
                        </div>
                    </div>
                </div>

                {{-- MAP --}}

                <div class="col-sm-6">
                    <div class="card card-outline mb-4">
                        <!--begin::Header-->
                        <div class="card-header">
                            <div class="card-title">
                                <div class="com-sm-4">
                                    MAP
                                </div>
                            </div>
                        </div>
                        <!--end::Header-->

                        <div class="card-body ">
                            {{-- <div class="toolbar">
                                <strong>Trackora Bus Tracking</strong>
                                <span id="status">Ready</span>
                                <button id="start-demo" type="button">Start Simulation</button>
                            </div> --}}
                            <div id="map" style="height: 100vh; width: 100%;"></div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- <script>
        let index = 0;
        pos = [{
                "lat": 45.46454,
                "lng": -73.42955,
                "bearing": 43.08,
                "speed": 10
            },
            {
                "lat": 45.46469,
                "lng": -73.42935,
                "bearing": 134.32,
                "speed": 10
            },
            {
                "lat": 45.46419,
                "lng": -73.42862,
                "bearing": 134.1,
                "speed": 10
            },
            {
                "lat": 45.46298,
                "lng": -73.42684,
                "bearing": 314.49,
                "speed": 10
            },
            {
                "lat": 45.46329,
                "lng": -73.42729,
                "bearing": 134.59,
                "speed": 10
            },
            {
                "lat": 45.46273,
                "lng": -73.42648,
                "bearing": 221.75,
                "speed": 10
            },
            {
                "lat": 45.46229,
                "lng": -73.42704,
                "bearing": 309.99,
                "speed": 10
            },
            {
                "lat": 45.46239,
                "lng": -73.42721,
                "bearing": 225.53,
                "speed": 10
            },
            {
                "lat": 45.46197,
                "lng": -73.42782,
                "bearing": 226.45,
                "speed": 10
            },
            {
                "lat": 45.46155,
                "lng": -73.42845,
                "bearing": 223.37,
                "speed": 10
            },
            {
                "lat": 45.46106,
                "lng": -73.42911,
                "bearing": 226.45,
                "speed": 10
            },
            {
                "lat": 45.46058,
                "lng": -73.42983,
                "bearing": 235.06,
                "speed": 10
            },
            {
                "lat": 45.46009,
                "lng": -73.43083,
                "bearing": 226.01,
                "speed": 10
            },
            {
                "lat": 45.45902,
                "lng": -73.43241,
                "bearing": 224.99,
                "speed": 10
            },
            {
                "lat": 45.45862,
                "lng": -73.43298,
                "bearing": 225.15,
                "speed": 10
            },
            {
                "lat": 45.45765,
                "lng": -73.43437,
                "bearing": 224.65,
                "speed": 10
            },
            {
                "lat": 45.45694,
                "lng": -73.43537,
                "bearing": 225.24,
                "speed": 10
            },
            {
                "lat": 45.4563,
                "lng": -73.43629,
                "bearing": 228.0,
                "speed": 10
            },
            {
                "lat": 45.45618,
                "lng": -73.43648,
                "bearing": 242.6,
                "speed": 10
            },
            {
                "lat": 45.45614,
                "lng": -73.43659,
                "bearing": 251.6,
                "speed": 10
            },
            {
                "lat": 45.456,
                "lng": -73.43719,
                "bearing": 180.0,
                "speed": 10
            },
            {
                "lat": 45.45584,
                "lng": -73.43719,
                "bearing": 192.49,
                "speed": 10
            },
            {
                "lat": 45.45565,
                "lng": -73.43725,
                "bearing": 205.9,
                "speed": 10
            },
            {
                "lat": 45.45552,
                "lng": -73.43734,
                "bearing": 220.91,
                "speed": 10
            },
            {
                "lat": 45.45518,
                "lng": -73.43776,
                "bearing": 225.78,
                "speed": 10
            },
            {
                "lat": 45.45419,
                "lng": -73.43921,
                "bearing": 225.61,
                "speed": 10
            },
            {
                "lat": 45.45362,
                "lng": -73.44004,
                "bearing": 135.96,
                "speed": 10
            },
            {
                "lat": 45.45251,
                "lng": -73.43851,
                "bearing": 44.4,
                "speed": 10
            },
            {
                "lat": 45.45357,
                "lng": -73.43703,
                "bearing": 48.25,
                "speed": 10
            },
            {
                "lat": 45.45491,
                "lng": -73.43489,
                "bearing": 47.24,
                "speed": 10
            },
            {
                "lat": 45.45515,
                "lng": -73.43452,
                "bearing": 53.79,
                "speed": 10
            },
            {
                "lat": 45.45534,
                "lng": -73.43415,
                "bearing": 63.02,
                "speed": 10
            },
            {
                "lat": 45.45554,
                "lng": -73.43359,
                "bearing": 71.01,
                "speed": 10
            },
            {
                "lat": 45.45561,
                "lng": -73.4333,
                "bearing": 74.46,
                "speed": 10
            },
            {
                "lat": 45.45569,
                "lng": -73.43289,
                "bearing": 83.03,
                "speed": 10
            },
            {
                "lat": 45.45572,
                "lng": -73.43254,
                "bearing": 90.0,
                "speed": 10
            },
            {
                "lat": 45.45572,
                "lng": -73.43227,
                "bearing": 85.92,
                "speed": 10
            },
            {
                "lat": 45.45575,
                "lng": -73.43167,
                "bearing": 74.73,
                "speed": 10
            },
            {
                "lat": 45.45584,
                "lng": -73.4312,
                "bearing": 64.58,
                "speed": 10
            },
            {
                "lat": 45.45591,
                "lng": -73.43099,
                "bearing": 63.43,
                "speed": 10
            },
            {
                "lat": 45.45611,
                "lng": -73.43042,
                "bearing": 25.06,
                "speed": 10
            },
            {
                "lat": 45.45614,
                "lng": -73.4304,
                "bearing": 62.6,
                "speed": 10
            },
            {
                "lat": 45.45618,
                "lng": -73.43029,
                "bearing": 62.6,
                "speed": 10
            }
        ];

        function updatebus() {
            //canada
            // let pos = [{
            //         "lat": 45.46329,
            //         "lng": -73.42729
            //     },
            //     {
            //         "lat": 45.46273,
            //         "lng": -73.42648000000001
            //     },
            //     {
            //         "lat": 45.46273,
            //         "lng": -73.42648000000001
            //     },
            //     {
            //         "lat": 45.46229,
            //         "lng": -73.42704
            //     },
            //     {
            //         "lat": 45.46229,
            //         "lng": -73.42704
            //     },
            //     {
            //         "lat": 45.462390000000006,
            //         "lng": -73.42721
            //     },
            //     {
            //         "lat": 45.462390000000006,
            //         "lng": -73.42721
            //     },
            //     {
            //         "lat": 45.46197,
            //         "lng": -73.42782000000001
            //     },
            //     {
            //         "lat": 45.461920000000006,
            //         "lng": -73.42789
            //     },
            //     {
            //         "lat": 45.46155,
            //         "lng": -73.42845000000001
            //     },
            //     {
            //         "lat": 45.46132,
            //         "lng": -73.42875000000001
            //     },
            //     {
            //         "lat": 45.46106,
            //         "lng": -73.42911000000001
            //     },
            //     {
            //         "lat": 45.46067,
            //         "lng": -73.42969000000001
            //     },
            //     {
            //         "lat": 45.46058,
            //         "lng": -73.42983000000001
            //     },
            //     {
            //         "lat": 45.460330000000006,
            //         "lng": -73.43033000000001
            //     },
            //     {
            //         "lat": 45.46009,
            //         "lng": -73.43083
            //     },
            //     {
            //         "lat": 45.45989,
            //         "lng": -73.43115
            //     },
            //     {
            //         "lat": 45.459140000000005,
            //         "lng": -73.43223
            //     },
            //     {
            //         "lat": 45.459070000000004,
            //         "lng": -73.43233000000001
            //     },
            //     {
            //         "lat": 45.45902,
            //         "lng": -73.43241
            //     },
            //     {
            //         "lat": 45.45890000000001,
            //         "lng": -73.43258
            //     },
            //     {
            //         "lat": 45.45862,
            //         "lng": -73.43298
            //     },
            //     {
            //         "lat": 45.458130000000004,
            //         "lng": -73.43365
            //     },
            //     {
            //         "lat": 45.45765,
            //         "lng": -73.43437
            //     },
            //     {
            //         "lat": 45.45727,
            //         "lng": -73.43492
            //     },
            //     {
            //         "lat": 45.45718,
            //         "lng": -73.43505
            //     },
            //     {
            //         "lat": 45.45712,
            //         "lng": -73.43514
            //     },
            //     {
            //         "lat": 45.45694,
            //         "lng": -73.43537
            //     },
            //     {
            //         "lat": 45.456880000000005,
            //         "lng": -73.43546
            //     },
            //     {
            //         "lat": 45.4564,
            //         "lng": -73.43615000000001
            //     },
            //     {
            //         "lat": 45.45638,
            //         "lng": -73.43618000000001
            //     },
            //     {
            //         "lat": 45.456300000000006,
            //         "lng": -73.43629
            //     },
            //     {
            //         "lat": 45.45622,
            //         "lng": -73.43641000000001
            //     },
            //     {
            //         "lat": 45.45618,
            //         "lng": -73.43648
            //     },
            //     {
            //         "lat": 45.456160000000004,
            //         "lng": -73.43654000000001
            //     },
            //     {
            //         "lat": 45.456140000000005,
            //         "lng": -73.43659000000001
            //     },
            //     {
            //         "lat": 45.45611,
            //         "lng": -73.43667
            //     },
            //     {
            //         "lat": 45.45609,
            //         "lng": -73.43677000000001
            //     },
            //     {
            //         "lat": 45.456070000000004,
            //         "lng": -73.43685
            //     },
            //     {
            //         "lat": 45.456,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.456,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.455960000000005,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.455920000000006,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.45588,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.45584,
            //         "lng": -73.43719
            //     },
            //     {
            //         "lat": 45.45579,
            //         "lng": -73.4372
            //     },
            //     {
            //         "lat": 45.455740000000006,
            //         "lng": -73.43721000000001
            //     },
            //     {
            //         "lat": 45.455690000000004,
            //         "lng": -73.43723
            //     },
            //     {
            //         "lat": 45.455650000000006,
            //         "lng": -73.43725
            //     },
            //     {
            //         "lat": 45.455600000000004,
            //         "lng": -73.43727000000001
            //     },
            //     {
            //         "lat": 45.455560000000006,
            //         "lng": -73.43730000000001
            //     },
            //     {
            //         "lat": 45.45552000000001,
            //         "lng": -73.43734
            //     },
            //     {
            //         "lat": 45.45544,
            //         "lng": -73.43743
            //     },
            //     {
            //         "lat": 45.455180000000006,
            //         "lng": -73.43776000000001
            //     },
            //     {
            //         "lat": 45.45468,
            //         "lng": -73.43849
            //     },
            //     {
            //         "lat": 45.454190000000004,
            //         "lng": -73.43921
            //     },
            //     {
            //         "lat": 45.454130000000006,
            //         "lng": -73.43931
            //     },
            //     {
            //         "lat": 45.45375000000001,
            //         "lng": -73.43986000000001
            //     },
            //     {
            //         "lat": 45.45369,
            //         "lng": -73.43995000000001
            //     },
            //     {
            //         "lat": 45.45369,
            //         "lng": -73.43995000000001
            //     },
            //     {
            //         "lat": 45.45362,
            //         "lng": -73.44004000000001
            //     },
            //     {
            //         "lat": 45.45347,
            //         "lng": -73.43984
            //     },
            //     {
            //         "lat": 45.45338,
            //         "lng": -73.4397
            //     },
            //     {
            //         "lat": 45.45327,
            //         "lng": -73.43955000000001
            //     },
            //     {
            //         "lat": 45.452510000000004,
            //         "lng": -73.43851000000001
            //     },
            //     {
            //         "lat": 45.452510000000004,
            //         "lng": -73.43851000000001
            //     },
            //     {
            //         "lat": 45.45257,
            //         "lng": -73.43842000000001
            //     },
            //     {
            //         "lat": 45.452630000000006,
            //         "lng": -73.43834000000001
            //     },
            //     {
            //         "lat": 45.45268,
            //         "lng": -73.43827
            //     },
            //     {
            //         "lat": 45.453570000000006,
            //         "lng": -73.43703000000001
            //     },
            //     {
            //         "lat": 45.45391,
            //         "lng": -73.43646000000001
            //     },
            //     {
            //         "lat": 45.454280000000004,
            //         "lng": -73.43589
            //     },
            //     {
            //         "lat": 45.454370000000004,
            //         "lng": -73.43575000000001
            //     },
            //     {
            //         "lat": 45.454910000000005,
            //         "lng": -73.43489000000001
            //     },
            //     {
            //         "lat": 45.45499,
            //         "lng": -73.43476000000001
            //     },
            //     {
            //         "lat": 45.45515,
            //         "lng": -73.43452
            //     },
            //     {
            //         "lat": 45.455220000000004,
            //         "lng": -73.43439000000001
            //     },
            //     {
            //         "lat": 45.45534000000001,
            //         "lng": -73.43415
            //     },
            //     {
            //         "lat": 45.455450000000006,
            //         "lng": -73.43387000000001
            //     },
            //     {
            //         "lat": 45.455540000000006,
            //         "lng": -73.43359000000001
            //     },
            //     {
            //         "lat": 45.45559,
            //         "lng": -73.43338
            //     },
            //     {
            //         "lat": 45.45561000000001,
            //         "lng": -73.4333
            //     },
            //     {
            //         "lat": 45.455690000000004,
            //         "lng": -73.43289
            //     },
            //     {
            //         "lat": 45.45572000000001,
            //         "lng": -73.43254
            //     },
            //     {
            //         "lat": 45.45572000000001,
            //         "lng": -73.43238000000001
            //     },
            //     {
            //         "lat": 45.45572000000001,
            //         "lng": -73.43227
            //     },
            //     {
            //         "lat": 45.45573,
            //         "lng": -73.43204
            //     },
            //     {
            //         "lat": 45.45573,
            //         "lng": -73.43195
            //     },
            //     {
            //         "lat": 45.455740000000006,
            //         "lng": -73.43180000000001
            //     },
            //     {
            //         "lat": 45.45575,
            //         "lng": -73.43167000000001
            //     },
            //     {
            //         "lat": 45.455760000000005,
            //         "lng": -73.43159
            //     },
            //     {
            //         "lat": 45.45584,
            //         "lng": -73.4312
            //     },
            //     {
            //         "lat": 45.45590000000001,
            //         "lng": -73.43101
            //     },
            //     {
            //         "lat": 45.45591,
            //         "lng": -73.43099000000001
            //     },
            //     {
            //         "lat": 45.45609,
            //         "lng": -73.43049
            //     },
            //     {
            //         "lat": 45.45609,
            //         "lng": -73.43047
            //     },
            //     {
            //         "lat": 45.456100000000006,
            //         "lng": -73.43044
            //     },
            //     {
            //         "lat": 45.45611,
            //         "lng": -73.43042000000001
            //     },
            //     {
            //         "lat": 45.456120000000006,
            //         "lng": -73.4304
            //     },
            //     {
            //         "lat": 45.45613,
            //         "lng": -73.4304
            //     },
            //     {
            //         "lat": 45.456140000000005,
            //         "lng": -73.4304
            //     },
            //     {
            //         "lat": 45.45618,
            //         "lng": -73.43029
            //     }
            // ];
            //dhaka
            // let pos = [{
            //         "lat": 23.76390,
            //         "lng": 90.42500
            //     },
            //     {
            //         "lat": 23.76360,
            //         "lng": 90.42420
            //     },
            //     {
            //         "lat": 23.76310,
            //         "lng": 90.42330
            //     },
            //     {
            //         "lat": 23.76250,
            //         "lng": 90.42240
            //     },
            //     {
            //         "lat": 23.76180,
            //         "lng": 90.42150
            //     },
            //     {
            //         "lat": 23.76110,
            //         "lng": 90.42050
            //     },
            //     {
            //         "lat": 23.76020,
            //         "lng": 90.41950
            //     },
            //     {
            //         "lat": 23.75920,
            //         "lng": 90.41850
            //     },
            //     {
            //         "lat": 23.75820,
            //         "lng": 90.41730
            //     },
            //     {
            //         "lat": 23.75720,
            //         "lng": 90.41600
            //     },
            //     {
            //         "lat": 23.75620,
            //         "lng": 90.41460
            //     },
            //     {
            //         "lat": 23.75510,
            //         "lng": 90.41300
            //     },
            //     {
            //         "lat": 23.75400,
            //         "lng": 90.41130
            //     },
            //     {
            //         "lat": 23.75290,
            //         "lng": 90.40950
            //     },
            //     {
            //         "lat": 23.75180,
            //         "lng": 90.40760
            //     },
            //     {
            //         "lat": 23.75080,
            //         "lng": 90.40560
            //     },
            //     {
            //         "lat": 23.74990,
            //         "lng": 90.40350
            //     },
            //     {
            //         "lat": 23.74910,
            //         "lng": 90.40130
            //     },
            //     {
            //         "lat": 23.74850,
            //         "lng": 90.39900
            //     },
            //     {
            //         "lat": 23.74790,
            //         "lng": 90.39660
            //     },
            //     {
            //         "lat": 23.74740,
            //         "lng": 90.39420
            //     },
            //     {
            //         "lat": 23.74690,
            //         "lng": 90.39170
            //     },
            //     {
            //         "lat": 23.74650,
            //         "lng": 90.38920
            //     },
            //     {
            //         "lat": 23.74610,
            //         "lng": 90.38670
            //     },
            //     {
            //         "lat": 23.74580,
            //         "lng": 90.38420
            //     },
            //     {
            //         "lat": 23.74560,
            //         "lng": 90.38180
            //     },
            //     {
            //         "lat": 23.74550,
            //         "lng": 90.37950
            //     },
            //     {
            //         "lat": 23.74530,
            //         "lng": 90.37750
            //     },
            //     {
            //         "lat": 23.74510,
            //         "lng": 90.37600
            //     }
            // ];



            let data = {
                //"_token": "{{ csrf_token() }}",
                "user_id": 1006,
                "id": "bus1",
                "lat": pos[index].lat,
                "lng": pos[index].lng,
                "latitude": pos[index].lat,
                "longitude": pos[index].lng,
                "speed": pos[index].speed,
                "bearing": pos[index].bearing,
                "name": 'Shahed'
            };

            //let param = JSON.stringify(data);

            index++; //increase

            // $("#loading").css('visibility', 'visible');
            $.ajax({

                //url: '/api/setlivelocation',

                url: 'api/vehicles/location/store/bus1', // '/api/saveuserlocation', old api commented
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {

                },
                error: function(xhr) {

                }
            });
        }



        $(document).ready(function() {
            let intervalId = null;

            $("#start-demo").click(function() {

                if (intervalId === null) {
                    // Start the interval
                    intervalId = setInterval(updatebus, 2000);
                    $("#start-demo").html('Updating Bus position...');
                } else {
                    // Stop the interval
                    clearInterval(intervalId);
                    intervalId = null;
                    $("#start-demo").html('Start');
                }

            });
        });

        // Paste your complete existing let pos = [...] array here.
        // let pos = [{
        //         lat: 45.46454,
        //         lng: -73.42955,
        //         bearing: 43.08,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46469,
        //         lng: -73.42935,
        //         bearing: 134.32,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46419,
        //         lng: -73.42862,
        //         bearing: 134.1,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46298,
        //         lng: -73.42684,
        //         bearing: 314.49,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46329,
        //         lng: -73.42729,
        //         bearing: 134.59,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46273,
        //         lng: -73.42648,
        //         bearing: 221.75,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46229,
        //         lng: -73.42704,
        //         bearing: 309.99,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46239,
        //         lng: -73.42721,
        //         bearing: 225.53,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46197,
        //         lng: -73.42782,
        //         bearing: 226.45,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46155,
        //         lng: -73.42845,
        //         bearing: 223.37,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46106,
        //         lng: -73.42911,
        //         bearing: 226.45,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46058,
        //         lng: -73.42983,
        //         bearing: 235.06,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.46009,
        //         lng: -73.43083,
        //         bearing: 226.01,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45902,
        //         lng: -73.43241,
        //         bearing: 224.99,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45862,
        //         lng: -73.43298,
        //         bearing: 225.15,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45765,
        //         lng: -73.43437,
        //         bearing: 224.65,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45694,
        //         lng: -73.43537,
        //         bearing: 225.24,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.4563,
        //         lng: -73.43629,
        //         bearing: 228.0,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45618,
        //         lng: -73.43648,
        //         bearing: 242.6,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45614,
        //         lng: -73.43659,
        //         bearing: 251.6,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.456,
        //         lng: -73.43719,
        //         bearing: 180.0,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45584,
        //         lng: -73.43719,
        //         bearing: 192.49,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45565,
        //         lng: -73.43725,
        //         bearing: 205.9,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45552,
        //         lng: -73.43734,
        //         bearing: 220.91,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45518,
        //         lng: -73.43776,
        //         bearing: 225.78,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45419,
        //         lng: -73.43921,
        //         bearing: 225.61,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45362,
        //         lng: -73.44004,
        //         bearing: 135.96,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45251,
        //         lng: -73.43851,
        //         bearing: 44.4,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45357,
        //         lng: -73.43703,
        //         bearing: 48.25,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45491,
        //         lng: -73.43489,
        //         bearing: 47.24,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45515,
        //         lng: -73.43452,
        //         bearing: 53.79,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45534,
        //         lng: -73.43415,
        //         bearing: 63.02,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45554,
        //         lng: -73.43359,
        //         bearing: 71.01,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45561,
        //         lng: -73.4333,
        //         bearing: 74.46,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45569,
        //         lng: -73.43289,
        //         bearing: 83.03,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45572,
        //         lng: -73.43254,
        //         bearing: 90.0,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45572,
        //         lng: -73.43227,
        //         bearing: 85.92,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45575,
        //         lng: -73.43167,
        //         bearing: 74.73,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45584,
        //         lng: -73.4312,
        //         bearing: 64.58,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45591,
        //         lng: -73.43099,
        //         bearing: 63.43,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45611,
        //         lng: -73.43042,
        //         bearing: 25.06,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45614,
        //         lng: -73.4304,
        //         bearing: 62.6,
        //         speed: 10
        //     },
        //     {
        //         lat: 45.45618,
        //         lng: -73.43029,
        //         bearing: 62.6,
        //         speed: 10
        //     }
        // ];

        function initMap() {
            const map = new google.maps.Map(
                document.getElementById("map"), {
                    zoom: 15,
                    center: {
                        lat: pos[0].lat,
                        lng: pos[0].lng
                    },
                    mapTypeId: "roadmap",
                    mapTypeControl: true,
                    streetViewControl: false,
                    fullscreenControl: true
                }
            );

            // Convert GPS points to Google Maps LatLng coordinates.
            const path = pos.map(point => ({
                lat: point.lat,
                lng: point.lng
            }));

            // Draw the route line.
            const routeLine = new google.maps.Polyline({
                path: path,
                geodesic: false,
                strokeColor: "#1565C0",
                strokeOpacity: 0.9,
                strokeWeight: 5,
                map: map
            });

            // Automatically fit all points in the map.
            const bounds = new google.maps.LatLngBounds();

            path.forEach(point => bounds.extend(point));
            map.fitBounds(bounds);

            // Start marker.
            new google.maps.Marker({
                position: path[0],
                map: map,
                title: "Bus Route Start",
                label: "S"
            });

            // End marker.
            new google.maps.Marker({
                position: path[path.length - 1],
                map: map,
                title: "Bus Route End",
                label: "E"
            });

            // Add clickable GPS point markers.
            const infoWindow = new google.maps.InfoWindow();

            pos.forEach((point, index) => {
                const marker = new google.maps.Marker({
                    position: {
                        lat: point.lat,
                        lng: point.lng
                    },
                    map: map,
                    title: `GPS Point ${index + 1}`,
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 4,
                        fillColor: "#FFFFFF",
                        fillOpacity: 1,
                        strokeColor: "#1565C0",
                        strokeWeight: 2
                    }
                });

                marker.addListener("click", () => {
                    infoWindow.setContent(`
                    <div style="font-size:14px;line-height:1.6">
                        <strong>GPS Point ${index + 1}</strong><br>
                        Latitude: ${point.lat}<br>
                        Longitude: ${point.lng}<br>
                        Bearing: ${point.bearing}°<br>
                        Speed: ${point.speed} km/h
                    </div>
                `);

                    infoWindow.open({
                        map: map,
                        anchor: marker
                    });
                });
            });

            console.log("Route points:", pos.length);
            console.log("Polyline created:", routeLine);
        }
    </script> --}}
    {{-- <script>
        // --------------------------------------------------
        // 1. SIMULATED GPS DATA
        // --------------------------------------------------

        const pos = [{
                lat: 45.46454,
                lng: -73.42955,
                bearing: 43.08,
                speed: 10
            },
            {
                lat: 45.46469,
                lng: -73.42935,
                bearing: 134.32,
                speed: 10
            },
            {
                lat: 45.46419,
                lng: -73.42862,
                bearing: 134.1,
                speed: 10
            },
            {
                lat: 45.46298,
                lng: -73.42684,
                bearing: 314.49,
                speed: 10
            },
            {
                lat: 45.46329,
                lng: -73.42729,
                bearing: 134.59,
                speed: 10
            },
            {
                lat: 45.46273,
                lng: -73.42648,
                bearing: 221.75,
                speed: 10
            },
            {
                lat: 45.46229,
                lng: -73.42704,
                bearing: 309.99,
                speed: 10
            },
            {
                lat: 45.46239,
                lng: -73.42721,
                bearing: 225.53,
                speed: 10
            },
            {
                lat: 45.46197,
                lng: -73.42782,
                bearing: 226.45,
                speed: 10
            },
            {
                lat: 45.46155,
                lng: -73.42845,
                bearing: 223.37,
                speed: 10
            },
            {
                lat: 45.46106,
                lng: -73.42911,
                bearing: 226.45,
                speed: 10
            },
            {
                lat: 45.46058,
                lng: -73.42983,
                bearing: 235.06,
                speed: 10
            },
            {
                lat: 45.46009,
                lng: -73.43083,
                bearing: 226.01,
                speed: 10
            },
            {
                lat: 45.45902,
                lng: -73.43241,
                bearing: 224.99,
                speed: 10
            },
            {
                lat: 45.45862,
                lng: -73.43298,
                bearing: 225.15,
                speed: 10
            },
            {
                lat: 45.45765,
                lng: -73.43437,
                bearing: 224.65,
                speed: 10
            },
            {
                lat: 45.45694,
                lng: -73.43537,
                bearing: 225.24,
                speed: 10
            },
            {
                lat: 45.4563,
                lng: -73.43629,
                bearing: 228.0,
                speed: 10
            },
            {
                lat: 45.45618,
                lng: -73.43648,
                bearing: 242.6,
                speed: 10
            },
            {
                lat: 45.45614,
                lng: -73.43659,
                bearing: 251.6,
                speed: 10
            },
            {
                lat: 45.456,
                lng: -73.43719,
                bearing: 180.0,
                speed: 10
            },
            {
                lat: 45.45584,
                lng: -73.43719,
                bearing: 192.49,
                speed: 10
            },
            {
                lat: 45.45565,
                lng: -73.43725,
                bearing: 205.9,
                speed: 10
            },
            {
                lat: 45.45552,
                lng: -73.43734,
                bearing: 220.91,
                speed: 10
            },
            {
                lat: 45.45518,
                lng: -73.43776,
                bearing: 225.78,
                speed: 10
            },
            {
                lat: 45.45419,
                lng: -73.43921,
                bearing: 225.61,
                speed: 10
            },
            {
                lat: 45.45362,
                lng: -73.44004,
                bearing: 135.96,
                speed: 10
            },
            {
                lat: 45.45251,
                lng: -73.43851,
                bearing: 44.4,
                speed: 10
            },
            {
                lat: 45.45357,
                lng: -73.43703,
                bearing: 48.25,
                speed: 10
            },
            {
                lat: 45.45491,
                lng: -73.43489,
                bearing: 47.24,
                speed: 10
            },
            {
                lat: 45.45515,
                lng: -73.43452,
                bearing: 53.79,
                speed: 10
            },
            {
                lat: 45.45534,
                lng: -73.43415,
                bearing: 63.02,
                speed: 10
            },
            {
                lat: 45.45554,
                lng: -73.43359,
                bearing: 71.01,
                speed: 10
            },
            {
                lat: 45.45561,
                lng: -73.4333,
                bearing: 74.46,
                speed: 10
            },
            {
                lat: 45.45569,
                lng: -73.43289,
                bearing: 83.03,
                speed: 10
            },
            {
                lat: 45.45572,
                lng: -73.43254,
                bearing: 90.0,
                speed: 10
            },
            {
                lat: 45.45572,
                lng: -73.43227,
                bearing: 85.92,
                speed: 10
            },
            {
                lat: 45.45575,
                lng: -73.43167,
                bearing: 74.73,
                speed: 10
            },
            {
                lat: 45.45584,
                lng: -73.4312,
                bearing: 64.58,
                speed: 10
            },
            {
                lat: 45.45591,
                lng: -73.43099,
                bearing: 63.43,
                speed: 10
            },
            {
                lat: 45.45611,
                lng: -73.43042,
                bearing: 25.06,
                speed: 10
            },
            {
                lat: 45.45614,
                lng: -73.4304,
                bearing: 62.6,
                speed: 10
            },
            {
                lat: 45.45618,
                lng: -73.43029,
                bearing: 62.6,
                speed: 10
            }
        ];

        // --------------------------------------------------
        // 2. GLOBAL VARIABLES
        // --------------------------------------------------

        let map = null;
        let busMarker = null;
        let busInfoWindow = null;
        let index = 0;
        let intervalId = null;

        // Custom bus-shaped vector marker.
        // Its default orientation points north (0 degrees).
        const BUS_ICON_PATH =
            "M -12,-15 L 12,-15 Q 16,-15 16,-10 " +
            "L 16,11 L 12,11 L 12,15 L 7,15 L 7,11 " +
            "L -7,11 L -7,15 L -12,15 L -12,11 " +
            "L -16,11 L -16,-10 Q -16,-15 -12,-15 Z " +
            "M -11,-11 L 11,-11 L 11,-2 L -11,-2 Z";

        function createBusIcon(bearing) {
            return {
                path: BUS_ICON_PATH,
                fillColor: "#F44336",
                fillOpacity: 1,
                strokeColor: "#FFFFFF",
                strokeWeight: 2,
                scale: 1,
                rotation: Number(bearing) || 0,
                anchor: new google.maps.Point(0, 0)
            };
        }

        // --------------------------------------------------
        // 3. INITIALIZE GOOGLE MAP
        // --------------------------------------------------

        function initMap() {
            const mapElement = document.getElementById("map");

            if (!mapElement) {
                console.error('Map container "#map" not found.');
                return;
            }

            map = new google.maps.Map(mapElement, {
                zoom: 15,
                center: {
                    lat: pos[0].lat,
                    lng: pos[0].lng
                },
                mapTypeId: "roadmap",
                mapTypeControl: true,
                streetViewControl: false,
                fullscreenControl: true
            });

            // Draw the complete route.
            const path = pos.map(point => ({
                lat: point.lat,
                lng: point.lng
            }));

            new google.maps.Polyline({
                path: path,
                geodesic: false,
                strokeColor: "#1565C0",
                strokeOpacity: 0.9,
                strokeWeight: 5,
                map: map
            });

            // Zoom to show the full route.
            const bounds = new google.maps.LatLngBounds();

            path.forEach(point => bounds.extend(point));

            map.fitBounds(bounds);

            // Start marker.
            new google.maps.Marker({
                position: path[0],
                map: map,
                title: "Route Start",
                label: "S"
            });

            // End marker.
            new google.maps.Marker({
                position: path[path.length - 1],
                map: map,
                title: "Route End",
                label: "E"
            });

            // Create ONE bus marker.
            busMarker = new google.maps.Marker({
                position: path[0],
                map: map,
                title: "Trackora School Bus",
                icon: createBusIcon(pos[0].bearing),
                zIndex: 9999
            });

            // Bus details popup.
            busInfoWindow = new google.maps.InfoWindow();

            busMarker.addListener("click", function() {
                const current = pos[
                    index === 0 ? pos.length - 1 : index - 1
                ];

                busInfoWindow.setContent(`
                <div style="font-size:14px;line-height:1.7">
                    <strong>Trackora School Bus</strong><br>
                    Latitude: ${current.lat}<br>
                    Longitude: ${current.lng}<br>
                    Speed: ${current.speed} km/h<br>
                    Bearing: ${current.bearing}&deg;
                </div>
            `);

                busInfoWindow.open({
                    map: map,
                    anchor: busMarker
                });
            });

            // document.getElementById("status").textContent =
            //     "Ready — " + pos.length + " GPS points";

            console.log("Map initialized.");
            console.log("GPS points:", pos.length);
        }

        // --------------------------------------------------
        // 4. UPDATE BUS POSITION AND SEND API REQUEST
        // --------------------------------------------------

        function updatebus() {
            if (!map || !busMarker || pos.length === 0) {
                console.warn("Map or bus marker is not initialized.");
                return;
            }

            // Current simulated GPS position.
            const current = pos[index];

            const newPosition = {
                lat: current.lat,
                lng: current.lng
            };

            // Update existing marker position.
            busMarker.setPosition(newPosition);

            // Rotate marker to match GPS bearing.
            busMarker.setIcon(createBusIcon(current.bearing));

            busMarker.setTitle(
                `Bus | Speed: ${current.speed} km/h | Bearing: ${current.bearing}°`
            );

            // Optional: follow the bus with the map.
            // Uncomment the next line if desired.
            // map.panTo(newPosition);

            // document.getElementById("status").textContent =
            //     `Point ${index + 1}/${pos.length} | ` +
            //     `Speed: ${current.speed} km/h | ` +
            //     `Bearing: ${current.bearing}°`;

            // // Payload for your Laravel API.
            const data = {
                user_id: 1006,
                id: $("#bus").val(),
                lat: current.lat,
                lng: current.lng,
                latitude: current.lat,
                longitude: current.lng,
                speed: current.speed,
                bearing: current.bearing,
                name: "Shahed"
            };

            // Move to next point. Loop back after the last point.
            index = (index + 1) % pos.length;

            // Send location to Laravel.
            $.ajax({
                url: "/api/vehicles/location/store/bus1",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(data),

                success: function(response) {
                    console.log("Location sent successfully:", response);
                },

                error: function(xhr) {
                    console.error(
                        "Location API failed:",
                        xhr.status,
                        xhr.responseText
                    );
                }
            });
        }

        // --------------------------------------------------
        // 5. START / STOP SIMULATION
        // --------------------------------------------------

        $(document).ready(function() {
            $("#start-demo").on("click", function() {
                if (intervalId === null) {
                    // Update immediately, then every two seconds.
                    updatebus();

                    intervalId = setInterval(updatebus, 2000);

                    $(this).text("Stop Simulation");
                } else {
                    clearInterval(intervalId);
                    intervalId = null;

                    $(this).text("Start Simulation");

                    document.getElementById("status").textContent =
                        "Simulation stopped";
                }
            });
        });
    </script> --}}

    <script>
        // --------------------------------------------------
        // 1. SIMULATED GPS DATA
        // --------------------------------------------------

        const pos = [{
                lat: 45.46454,
                lng: -73.42955,
                bearing: 43.08,
                speed: 10
            },
            {
                lat: 45.46469,
                lng: -73.42935,
                bearing: 134.32,
                speed: 10
            },
            {
                lat: 45.46419,
                lng: -73.42862,
                bearing: 134.1,
                speed: 10
            },
            {
                lat: 45.46298,
                lng: -73.42684,
                bearing: 314.49,
                speed: 10
            },
            {
                lat: 45.46329,
                lng: -73.42729,
                bearing: 134.59,
                speed: 10
            },
            {
                lat: 45.46273,
                lng: -73.42648,
                bearing: 221.75,
                speed: 10
            },
            {
                lat: 45.46229,
                lng: -73.42704,
                bearing: 309.99,
                speed: 10
            },
            {
                lat: 45.46239,
                lng: -73.42721,
                bearing: 225.53,
                speed: 10
            },
            {
                lat: 45.46197,
                lng: -73.42782,
                bearing: 226.45,
                speed: 10
            },
            {
                lat: 45.46155,
                lng: -73.42845,
                bearing: 223.37,
                speed: 10
            },
            {
                lat: 45.46106,
                lng: -73.42911,
                bearing: 226.45,
                speed: 10
            },
            {
                lat: 45.46058,
                lng: -73.42983,
                bearing: 235.06,
                speed: 10
            },
            {
                lat: 45.46009,
                lng: -73.43083,
                bearing: 226.01,
                speed: 10
            },
            {
                lat: 45.45902,
                lng: -73.43241,
                bearing: 224.99,
                speed: 10
            },
            {
                lat: 45.45862,
                lng: -73.43298,
                bearing: 225.15,
                speed: 10
            },
            {
                lat: 45.45765,
                lng: -73.43437,
                bearing: 224.65,
                speed: 10
            },
            {
                lat: 45.45694,
                lng: -73.43537,
                bearing: 225.24,
                speed: 10
            },
            {
                lat: 45.4563,
                lng: -73.43629,
                bearing: 228.0,
                speed: 10
            },
            {
                lat: 45.45618,
                lng: -73.43648,
                bearing: 242.6,
                speed: 10
            },
            {
                lat: 45.45614,
                lng: -73.43659,
                bearing: 251.6,
                speed: 10
            },
            {
                lat: 45.456,
                lng: -73.43719,
                bearing: 180.0,
                speed: 10
            },
            {
                lat: 45.45584,
                lng: -73.43719,
                bearing: 192.49,
                speed: 10
            },
            {
                lat: 45.45565,
                lng: -73.43725,
                bearing: 205.9,
                speed: 10
            },
            {
                lat: 45.45552,
                lng: -73.43734,
                bearing: 220.91,
                speed: 10
            },
            {
                lat: 45.45518,
                lng: -73.43776,
                bearing: 225.78,
                speed: 10
            },
            {
                lat: 45.45419,
                lng: -73.43921,
                bearing: 225.61,
                speed: 10
            },
            {
                lat: 45.45362,
                lng: -73.44004,
                bearing: 135.96,
                speed: 10
            },
            {
                lat: 45.45251,
                lng: -73.43851,
                bearing: 44.4,
                speed: 10
            },
            {
                lat: 45.45357,
                lng: -73.43703,
                bearing: 48.25,
                speed: 10
            },
            {
                lat: 45.45491,
                lng: -73.43489,
                bearing: 47.24,
                speed: 10
            },
            {
                lat: 45.45515,
                lng: -73.43452,
                bearing: 53.79,
                speed: 10
            },
            {
                lat: 45.45534,
                lng: -73.43415,
                bearing: 63.02,
                speed: 10
            },
            {
                lat: 45.45554,
                lng: -73.43359,
                bearing: 71.01,
                speed: 10
            },
            {
                lat: 45.45561,
                lng: -73.4333,
                bearing: 74.46,
                speed: 10
            },
            {
                lat: 45.45569,
                lng: -73.43289,
                bearing: 83.03,
                speed: 10
            },
            {
                lat: 45.45572,
                lng: -73.43254,
                bearing: 90.0,
                speed: 10
            },
            {
                lat: 45.45572,
                lng: -73.43227,
                bearing: 85.92,
                speed: 10
            },
            {
                lat: 45.45575,
                lng: -73.43167,
                bearing: 74.73,
                speed: 10
            },
            {
                lat: 45.45584,
                lng: -73.4312,
                bearing: 64.58,
                speed: 10
            },
            {
                lat: 45.45591,
                lng: -73.43099,
                bearing: 63.43,
                speed: 10
            },
            {
                lat: 45.45611,
                lng: -73.43042,
                bearing: 25.06,
                speed: 10
            },
            {
                lat: 45.45614,
                lng: -73.4304,
                bearing: 62.6,
                speed: 10
            },
            {
                lat: 45.45618,
                lng: -73.43029,
                bearing: 62.6,
                speed: 10
            }
        ];

        // --------------------------------------------------
        // 2. GLOBAL VARIABLES
        // --------------------------------------------------

        let map = null;
        let busMarker = null;
        let busInfoWindow = null;
        let index = 0;
        let intervalId = null;

        // --------------------------------------------------
        // BUS IMAGE MARKER
        // --------------------------------------------------

        // Place your transparent, top-view bus PNG here:
        // public/assets/images/school_bus.png
        const BUS_IMAGE_URL = "/images/school_bus_top.png";
        const BUS_ICON_SIZE = 64;
        const BUS_IMAGE_SIZE = 52;

        const busImage = new Image();
        busImage.src = BUS_IMAGE_URL;

        function createBusIcon(bearing) {
            if (!busImage.complete || !busImage.naturalWidth) {
                console.warn("Bus image is not loaded yet:", BUS_IMAGE_URL);
                return null;
            }

            // Draw the PNG onto a canvas so the image itself can rotate.
            // Google Maps Marker image icons do not support a rotation property.
            const canvas = document.createElement("canvas");
            canvas.width = BUS_ICON_SIZE;
            canvas.height = BUS_ICON_SIZE;

            const context = canvas.getContext("2d");
            const angle = (Number(bearing) || 0) * Math.PI / 180;

            context.translate(BUS_ICON_SIZE / 2, BUS_ICON_SIZE / 2);
            context.rotate(angle);
            context.drawImage(
                busImage,
                -BUS_IMAGE_SIZE / 2,
                -BUS_IMAGE_SIZE / 2,
                BUS_IMAGE_SIZE,
                BUS_IMAGE_SIZE
            );

            return {
                url: canvas.toDataURL("image/png"),
                scaledSize: new google.maps.Size(BUS_ICON_SIZE, BUS_ICON_SIZE),
                anchor: new google.maps.Point(BUS_ICON_SIZE / 2, BUS_ICON_SIZE / 2)
            };
        }

        function createBusMarker(initialPosition, initialBearing) {
            const icon = createBusIcon(initialBearing);

            if (!icon) {
                console.error("Could not create bus marker. Check the bus PNG path.");
                return;
            }

            // Create ONE bus marker.
            busMarker = new google.maps.Marker({
                position: initialPosition,
                map: map,
                title: "Trackora School Bus",
                icon: icon,
                zIndex: 9999
            });

            // Bus details popup.
            busInfoWindow = new google.maps.InfoWindow();

            busMarker.addListener("click", function() {
                const current = pos[
                    index === 0 ? pos.length - 1 : index - 1
                ];

                busInfoWindow.setContent(`
                    <div style="font-size:14px;line-height:1.7">
                        <strong>Trackora School Bus</strong><br>
                        Latitude: ${current.lat}<br>
                        Longitude: ${current.lng}<br>
                        Speed: ${current.speed} km/h<br>
                        Bearing: ${current.bearing}&deg;
                    </div>
                `);

                busInfoWindow.open({
                    map: map,
                    anchor: busMarker
                });
            });
        }

        // --------------------------------------------------
        // 3. INITIALIZE GOOGLE MAP
        // --------------------------------------------------

        function initMap() {
            const mapElement = document.getElementById("map");

            if (!mapElement) {
                console.error('Map container "#map" not found.');
                return;
            }

            map = new google.maps.Map(mapElement, {
                zoom: 15,
                center: {
                    lat: pos[0].lat,
                    lng: pos[0].lng
                },
                mapTypeId: "roadmap",
                mapTypeControl: true,
                streetViewControl: false,
                fullscreenControl: true
            });

            // Draw the complete route.
            const path = pos.map(point => ({
                lat: point.lat,
                lng: point.lng
            }));

            new google.maps.Polyline({
                path: path,
                geodesic: false,
                strokeColor: "#1565C0",
                strokeOpacity: 0.9,
                strokeWeight: 5,
                map: map
            });

            // Zoom to show the full route.
            const bounds = new google.maps.LatLngBounds();

            path.forEach(point => bounds.extend(point));

            map.fitBounds(bounds);

            // Start marker.
            new google.maps.Marker({
                position: path[0],
                map: map,
                title: "Route Start",
                label: "S"
            });

            // End marker.
            new google.maps.Marker({
                position: path[path.length - 1],
                map: map,
                title: "Route End",
                label: "E"
            });

            // Load the bus PNG before creating its marker.
            if (busImage.complete && busImage.naturalWidth > 0) {
                createBusMarker(path[0], pos[0].bearing);
            } else {
                busImage.onload = function() {
                    createBusMarker(path[0], pos[0].bearing);
                    console.log("Bus image loaded:", BUS_IMAGE_URL);
                };

                busImage.onerror = function() {
                    console.error("Unable to load bus image:", BUS_IMAGE_URL);
                };
            }

            // document.getElementById("status").textContent =
            //     "Ready — " + pos.length + " GPS points";

            console.log("Map initialized.");
            console.log("GPS points:", pos.length);
        }

        // --------------------------------------------------
        // 4. UPDATE BUS POSITION AND SEND API REQUEST
        // --------------------------------------------------

        function updatebus() {
            if (!map || !busMarker || pos.length === 0) {
                console.warn("Map or bus marker is not initialized yet.");
                return;
            }

            // Current simulated GPS position.
            const current = pos[index];

            const newPosition = {
                lat: current.lat,
                lng: current.lng
            };

            // Update existing marker position.
            busMarker.setPosition(newPosition);

            // Rotate marker to match GPS bearing.
            busMarker.setIcon(createBusIcon(current.bearing));

            busMarker.setTitle(
                `Bus | Speed: ${current.speed} km/h | Bearing: ${current.bearing}°`
            );

            // Optional: follow the bus with the map.
            // Uncomment the next line if desired.
            // map.panTo(newPosition);

            // document.getElementById("status").textContent =
            //     `Point ${index + 1}/${pos.length} | ` +
            //     `Speed: ${current.speed} km/h | ` +
            //     `Bearing: ${current.bearing}°`;

            // // Payload for your Laravel API.
            const data = {
                user_id: 1006,
                id: $("#bus").val(),
                lat: current.lat,
                lng: current.lng,
                latitude: current.lat,
                longitude: current.lng,
                speed: current.speed,
                bearing: current.bearing,
                name: "Shahed"
            };

            // Move to next point. Loop back after the last point.
            index = (index + 1) % pos.length;

            // Send location to Laravel.
            $.ajax({
                url: "/api/vehicles/location/store/bus1",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(data),

                success: function(response) {
                    console.log("Location sent successfully:", response);
                },

                error: function(xhr) {
                    console.error(
                        "Location API failed:",
                        xhr.status,
                        xhr.responseText
                    );
                }
            });
        }

        // --------------------------------------------------
        // 5. START / STOP SIMULATION
        // --------------------------------------------------

        $(document).ready(function() {
            $("#start-demo").on("click", function() {
                if (intervalId === null) {
                    // Update immediately, then every two seconds.
                    updatebus();

                    intervalId = setInterval(updatebus, 2000);

                    $(this).text("Stop Simulation");
                } else {
                    clearInterval(intervalId);
                    intervalId = null;

                    $(this).text("Start Simulation");

                    document.getElementById("status").textContent =
                        "Simulation stopped";
                }
            });
        });
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD_h4klMI1w_Jeueab7FBZ3TAQbc2OJPs0&callback=initMap"></script>
@endsection
