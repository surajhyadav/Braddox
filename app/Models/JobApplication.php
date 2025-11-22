<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    // app/Models/JobApplication.php

   protected $fillable = [
        'name',
        'contact',
        'email',
        'experience',
        'job_category',
        'position',
        'cv',
        'video',
        'reference_code',
    ];

}
