<?php

namespace App\Actions\CreateInvoices;
use App\Models\Invoice;
class CreateInvoice
{
    private string $hashValue;
    public function __construct(string $hashValue)
    {
        $this->hashValue=$hashValue;
    }

    public function isExsit():bool{
        $res = Invoice::where('fileNameHashing',$this->hashValue)->exists();
        if($res){
            return true;
        }
        return false;
    }

    public function createNewInvoice(array $data){
           
            Invoice::create($data);
    }
}
