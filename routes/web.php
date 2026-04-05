<?php
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية بتروح فوراً للمهام
Route::get('/', function () { return redirect()->route('tasks.index'); });

// العمليات الأساسية (Add, Edit, Delete)
Route::resource('tasks', TaskController::class);

// روابط الأرشفة (Soft Delete)
Route::get('trashed-tasks', [TaskController::class, 'trashed'])->name('tasks.trashed');
Route::get('tasks/{id}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
Route::delete('tasks/{id}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.forceDelete');