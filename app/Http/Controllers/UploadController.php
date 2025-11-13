<?php

namespace App\Http\Controllers;

use App\Events\ExcelDataUpload;
use App\Jobs\ProcessExcelData;
use Illuminate\Http\Request;

class UploadController extends Controller
{
	public function index(){
		return view('upload');
	}

    public function store(request $request){
        $data = $request->input('data');

        if(!$data || !is_array($data)){
            return response()->json(['Error'=> 'invalid data', 400 ]);
        }

        ProcessExcelData::dispatch($data);

        return response()->json([
            'status' => 'OK',
            'count' => count($data),
            'message' => 'Data broadcast berhasil'
        ]);
    }
}
