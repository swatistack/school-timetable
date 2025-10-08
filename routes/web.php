<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TimetableController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/timetable', [TimetableController::class,'index'])->name('timetable.index');
Route::get('/timetable/fetch', [TimetableController::class,'fetch'])->name('timetable.fetch');
Route::post('/timetable/store', [TimetableController::class,'store'])->name('timetable.store');
Route::post('/timetable/update', [TimetableController::class,'update'])->name('timetable.update');
Route::delete('/timetable/delete/{id}', [TimetableController::class,'destroy'])->name('timetable.delete');