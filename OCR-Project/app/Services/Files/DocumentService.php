<?php

namespace App\Services\Files;

class DocumentService
{
    private string $extention;
    private array $allowedType = ["png","jpeg","pdf"];
    
    public function __construct(string $extention)
    {
        $this->extention = $extention;
    }

    public function checkFileType():bool{
        if(in_array($this->extention,$this->allowedType,true)){
            return true;
        }
        return false;
    }
}
