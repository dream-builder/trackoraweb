<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Throwable;
use App\Helpers\DatabaseErrorHandler;

class SchoolController extends Controller
{
    public function index(){
        $sql = "select * from schools";
        $result = DB::select($sql);
        return view('school.list', ['schools'=> $result]);
    }

    public function edit($id){
        $sql = "select * from schools where id='" . $id."'";
        $result = DB::select($sql);

        $sql = "select * from school_education_level order by level asc ";
        $edu_level = DB::select($sql);

        $sql = "select * from school_types order by type asc ";
        $school_type = DB::select($sql);


        return view('school.edit', ['school'=> $result[0], 'school_type'=>$school_type, 'edu_level'=>$edu_level]);
    }

    public function create(Request $request){
        $sql = "select * from school_education_level order by level asc ";
        $edu_level = DB::select($sql);

        $sql = "select * from school_types order by type asc ";
        $school_type = DB::select($sql);

        return view('school.create',['school_type'=>$school_type, 'edu_level'=>$edu_level]);
    }

     public function save(Request $request){
        try{
            $school_id = DB::table('schools')->insertGetId([
            'school_code'      => $request->input('school_code'),
            'school_name'      => $request->input('school_name'),
            'short_name'       => $request->input('short_name'),
            'school_type'      => $request->input('school_type'),
            'education_level'  => $request->input('education_level'),
            'school_board_id'  => $request->input('school_board_id'),
            'province_id'      => $request->input('province_id'),
            'district_id'      => $request->input('district_id'),
            'address'          => $request->input('address'),
            'lat'              => $request->input('lat'),
            'lng'              => $request->input('lng'),
            'website'          => $request->input('website'),
            'email'            => $request->input('email'),
            'phone'            => $request->input('phone'),
            'fax'              => $request->input('fax'),
            'established_year' => $request->input('established_year'),
            'school_status'    => $request->input('school_status', 'Active'),
            'logo'             => $request->input('logo'),
            'created_at'       => now(),
            'updated_at'       => now()
        ]);
         return response()->json([
                        'status' => 'success',
                        'message' => 'Information save successfully!'
                    ]);
                }catch (Throwable $e) {
                    return DatabaseErrorHandler::handle($e);
                }
     }

     public function update(Request $request){
        try {
            DB::table('schools')
                ->where('id', $request->input('id'))
                ->update([
                    'school_code'      => $request->input('school_code'),
                    'school_name'      => $request->input('school_name'),
                    'short_name'       => $request->input('short_name'),
                    'school_type'      => $request->input('school_type'),
                    'education_level'  => $request->input('education_level'),
                    'school_board_id'  => $request->input('school_board_id'),
                    'province_id'      => $request->input('province_id'),
                    'district_id'      => $request->input('district_id'),
                    'address'          => $request->input('address'),
                    'lat'              => $request->input('lat'),
                    'lng'              => $request->input('lng'),
                    'website'          => $request->input('website'),
                    'email'            => $request->input('email'),
                    'phone'            => $request->input('phone'),
                    'fax'              => $request->input('fax'),
                    'established_year' => $request->input('established_year'),
                    'school_status'    => $request->input('school_status'),
                    'logo'             => $request->input('logo'),
                    'updated_at'       => now()
                ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Information updated successfully!'
            ]);

        } catch (Throwable $e) {
            return DatabaseErrorHandler::handle($e);
        }
     }

     public function dashboard($id){

        $sql ="select * from school_view where id = '".$id."'";
        $school = DB::select($sql);

        $sql ="select * from students_view where school_id = '".$id."'";
        $students = DB::select($sql);

        $sql ="select * from route_view where school_id = '".$id."'";
        $routes = DB::select($sql);

        return view('school.dashboard',['school'=>$school[0],'students'=>$students,'routes'=>$routes]);
     }
}
