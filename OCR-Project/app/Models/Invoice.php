<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    
    protected $table='invoices';
     protected $primaryKey='invoice_id';
      public $timestamps = false;
      protected $fillable = [
        'invoice_id',
        'fileNameHashing',
        'uploadedDate',
        'uploadedTime'
    ];

    protected $casts = [
        'uploadedDate'=>'date',
        'uploadedTime'=>'datetime:h:i:s'
    ];

}
