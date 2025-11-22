<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Str;
use Illuminate\Support\Str; // ✅ This is correct now
use Illuminate\Support\Facades\Storage;


class JobApplicationController extends Controller
{
    public function showForm()
    {
        return view('pages/apply');
    }

    public function applications()
    {
        $applications = JobApplication::orderBy('created_at', 'desc')->get();
        return view('admin/applications', [
            'applications' => $applications
        ]);
    }


    public function download_csv()
    {
        $data = JobApplication::all();
        return view('admin/datacsv', [
            'data' => $data
        ]);
    }


    public function application($id)
    {
        $application = JobApplication::find($id);
        return view('admin/application', [
            'application' => $application
        ]);
    }

    public function store(Request $request)
{
    Log::info('This is  working');
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'contact' => 'required|string|max:20',
        'email' => 'required|email',
        'experience' => 'required|in:Yes,No',
        'job_category' => 'required|string|max:100',
        'position' => 'nullable|string|max:100',
        'cv' => 'nullable|file|mimes:pdf,doc,docx|max:1020',
        'video' => 'nullable|file|mimes:mp4,mov,avi,webm|max:20480',
        'reference_code' => 'nullable|string|max:100',
    ]);
    
   

    $cvPath = null;
    $videoPath = null;

    // ✅ Handle CV upload
    if ($request->hasFile('cv')) {
        $cvFile = $request->file('cv'); 
        $cvPath = $cvFile->store('cvs', 's3');
        Storage::disk('s3')->setVisibility($cvPath, 'public');
        $cvUrl = Storage::disk('s3')->url($cvPath);

        Log::info("CV " . $cvUrl);

    }

 

    // ✅ Handle Video upload
    if ($request->hasFile('video')) {
        $videoFile = $request->file('video');
        $videoPath = $videoFile->store('videos', 's3');
        Storage::disk('s3')->setVisibility($videoPath, 'public');
        $videoUrl = Storage::disk('s3')->url($videoPath);
        Log::info("Video " . $videoUrl);

    }

    // ✅ Store application
    JobApplication::create([
        'name' => $request->name,
        'contact' => $request->contact,
        'email' => $request->email,
        'experience' => $request->experience,
        'job_category' => $request->job_category,
        'position' => $request->position,
        'cv' => $cvUrl ?? "",
        'video' => $videoUrl ?? "",
        'reference_code' => $request->reference_code ?? '',
    ]);

    return back()->with('success', 'Application submitted successfully!');
}

    

}
