<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RentalController;
use App\Http\Controllers\EnquiryController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/','index'); 
Route::post('/store-image',[RentalController::class,'storeImage'])->name('images.store');
Route::get('lists',[RentalController::class,'listnew'])->name('lists');
Route::get('edits/{id}',[RentalController::class,'showdata']);

Route::post('edit',[RentalController::class,'update']);

Route::get('delete/{id}',[RentalController::class,'delete']);



Route::view('enquiry','add_enquiry'); 
Route::post('/enquiry',[EnquiryController::class,'adddata']);
Route::get('/add_enquiry', [EnquiryController::class, 'showEnquiryForm']);
Route::get('e_list',[EnquiryController::class,'enquiry_listnew'])->name('e_list');
Route::get('e_edits/{id}',[EnquiryController::class,'showEnquirydata']);

Route::post('e_edits',[EnquiryController::class,'enquiryupdate']);
Route::get('delete/{id}',[EnquiryController::class,'enq_delete']);
