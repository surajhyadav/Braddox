<?php


use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/jobs', [PageController::class, 'jobs'])->name('jobs');
Route::get('/clients', [PageController::class, 'clients'])->name('clients');

Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/recruitment', [PageController::class, 'recruitment'])->name('recruitment');
Route::get('/placement', [PageController::class, 'placement'])->name('placement');
Route::get('/outsource', [PageController::class, 'outsource'])->name('outsource');
Route::get('/payroll', [PageController::class, 'payroll'])->name('payroll');
Route::get('/chatsupport', [PageController::class, 'chatsupport'])->name('chatsupport');

Route::get('/study', [PageController::class, 'study'])->name('study');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');


Route::get('/apply', [JobApplicationController::class, 'showForm'])->name('apply');
Route::post('/apply', [JobApplicationController::class, 'store'])->name('apply.store');



// Route::post('/fileupload', function () {
    
//     request()->validate([
//         'file' => 'required|file|max:5120',
//     ]);

//     $file = request()->file('file');
//     $path = $file->store('uploads', 's3');
//     Storage::disk('s3')->setVisibility($path, 'public');
//     $url = Storage::disk('s3')->url($path);

//     return response()->json([
//         'message' => 'File uploaded successfully!',
//         'path' => $path,
//         'url' => $url,
//     ]);

// });


require __DIR__ . '/admin.php';
