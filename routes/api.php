<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationManager;
use Illuminate\Support\Facades\Redis;
use App\Http\Controllers\RedisManagerController;
use App\Http\Controllers\APIController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/getlivelocation', [LocationManager::class, 'getlivelocation'])->name('locationmanager');
Route::get('/savelivelocation', [LocationManager::class, 'savelivelocation']);
Route::get('/getrouteinfo', [LocationManager::class, 'getrouteinfo']);



//Radis Implimentation 10 Oct 2026 -  new API for store and get Location using Redis
//Route::post('/location/store', [RedisManagerController::class, 'setUserLocation']);
//Route::get('/location/{user_id}', [RedisManagerController::class, 'getUserLocation']);

Route::post('/vehicles/location/store/{id}', function (Request $request, string $id) {


    $data = $request->validate([
        'latitude'  => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'speed'     => 'required|numeric|min:0',
        'bearing'   => 'required|numeric|between:0,360',
    ]);

    $data['vehicle_id'] = $id;
    $data['timestamp'] = now()->toIso8601String();
    $data['status'] = $data['speed'] > 0 ? 'moving' : 'stopped';

    $key = "trackora:vehicle:{$id}";

    Redis::set($key, json_encode($data));

    return response()->json([
        'success' => true,
        'message' => 'Vehicle location saved',
        'data' => $data,
    ]);
});

Route::get('/vehicles/location/{id}', function (string $id) {
    $key = "trackora:vehicle:{$id}";

    $json = Redis::get($key);

    if (!$json) {
        return response()->json([
            'success' => false,
            'message' => 'Vehicle location not found',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => json_decode($json, true),
    ]);
});





// This new API will be used in New Driver App

Route::get('/v1/get_route_by_driver_id', [APIController::class, 'get_route_by_driver_id']);
Route::get('/v1/get_route_by_id', [APIController::class, 'get_route_by_id']);
Route::get('/v1/get_student_by_route_id', [APIController::class, 'get_student_by_route_id']);


//Store Student Location in redis
Route::post('/v1/student/location/store/{id}', function (Request $request, string $id) {

    $data = $request->validate([
        'latitude'  => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'status'    => 'required|string|in:active,inactive,picked_up,dropped_off',
    ]);

    $data['student_id'] = $id;
    $data['timestamp'] = now()->toIso8601String();

    $key = "trackora:student:{$id}";

    Redis::set($key, json_encode($data));

    return response()->json([
        'success' => true,
        'message' => 'Student location saved successfully',
        'data'    => $data,
    ]);
});

Route::get('/v1/student/location/{id}', function (string $id) {

    $key = "trackora:student:{$id}";

    $location = Redis::get($key);

    if (!$location) {
        return response()->json([
            'success' => false,
            'message' => 'Student location not found',
            'data'    => null,
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Student location retrieved successfully',
        'data'    => json_decode($location, true),
    ]);
});

Route::get('/v1/student/location', function (Request $request) {

    // Receive student IDs array
    $studentIds = $request->input('student_ids', []);

    // If array is empty, do not execute Redis
    if (empty($studentIds)) {
        return response()->json([
            'success' => true,
            'message' => 'No student IDs provided',
            'data' => []
        ]);
    }

    // Validate array
    $request->validate([
        'student_ids' => 'required|array',
        'student_ids.*' => 'required|integer'
    ]);

    // Remove duplicate IDs
    $studentIds = array_unique($studentIds);

    // Generate Redis keys
    $keys = array_map(
        fn($id) => "trackora:student:$id",
        $studentIds
    );

    // Retrieve multiple locations
    $locations = Redis::mget($keys);

    $result = [];

    foreach ($studentIds as $index => $id) {

        if ($locations[$index] !== null) {
            $result[] = [
                'student_id' => $id,
                'location' => json_decode($locations[$index], true)
            ];
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Student locations retrieved successfully',
        'data' => $result
    ]);

});
