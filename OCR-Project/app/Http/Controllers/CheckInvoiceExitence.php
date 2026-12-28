<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Actions\CreateInvoices\CreateInvoice;
use Throwable;
class CheckInvoiceExitence extends Controller
{
    public function check(Request $req){
        
            try{
                   $name = $req->input('name');
                   $hashing = hash_hmac('sha256', $name, config('app.key'));
                   $limitedHashingValue = substr($hashing, 0, 60);
                   $in = new CreateInvoice($limitedHashingValue );
                   if($in->isExsit()){
                        
                       return response()->json([
                            'message'=>'Sucess',
                            'exist'=>true,
                            'value'=>$limitedHashingValue ,
                            'length'=>strlen($limitedHashingValue)
                        ],200);
                   }
                   $date = now()->toDateString();
                   $time = now()->toTimeString();
                   $invoice_id=Str::random(6);
                   $newRecord = [
                       'invoice_id'=>$invoice_id,
                       'fileNameHashing'=>$limitedHashingValue ,
                       'uploadedDate'=>$date,
                       'uploadedTime'=>$time
                   ];
                    $in->createNewInvoice($newRecord);
                    return response()->json([
                      'message'=>'Sucess',
                      'exist'=>false,
                      'value'=>$limitedHashingValue,
                      'length'=>strlen($limitedHashingValue)
                ],200); 
            }catch(Throwable $e){
                return response()->json([
                      'message'=>'There is an issue:'.$e->getMessage()
                ],500);
            }
    }
}
