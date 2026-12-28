<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckInvoiceExitence;
use App\Http\Controllers\ExtractText;
Route::get('/', function () {
    return view('welcome');
});
Route::post('/checkInvoiceExitence',[CheckInvoiceExitence::class,'check']);
Route::post('/extract',[ExtractText::class,'extractText']);