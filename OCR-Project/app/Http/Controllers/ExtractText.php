<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Facades\File;
// use Illuminate\Support\Str;
// use App\Services\Files\DocumentService;
use App\Services\OCERService\OCRAPI;
use Throwable;
class ExtractText extends Controller
{
      public function extractText(Request $req){
            //    $memeType = $req->file('file')->getMimeType();
            //    $extention = Str::of($memeType)->explode('/')[1];
            //    return response()->json([
            //        'status'=>'Ok',
            //        'type'=>"The extention type  {$extention}"
            //    ],200);
            $file = $req->file('file');
            $originalName = $file->getClientOriginalName();
            $path = $file->storeAs('uploads', $originalName, 'local');
            $ocr = new OCRAPI($path);
            $response = $ocr->getExtractedText();            
            try{
                $response = $ocr->getExtractedText();
                if($response[0]){
                return response()->json(['res'=>$response[1],"message"=>"OK"]);
               }
            return response()->json(['res'=>"There is an issue","message"=>$response[1]]);
              
            }catch(Throwable $e){
               
                     return response()->json(['res'=>"There is an issue","message"=>$e->getMessage()]);
            }
      }
}
