<?php

namespace App\Services\OCERService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;
class OCRAPI
{
    private $file;
    public function __construct($file)
    {
        $this->file = $file;
    }

    public function getExtractedText():array{
       try {
             $payload=[
                'file'=>$this->file
             ];
             $response = Http::acceptJson()->post('http://127.0.0:5000/upload', $payload);
             if($response->successful()){
                   [true,$response];
             }
        return [false,"There is no data"];
        } catch (Throwable $e) {
            return [false,$e->getMessage()];
        }
    }
}
