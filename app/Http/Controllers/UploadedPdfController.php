<?php

namespace App\Http\Controllers;

use App\Models\UploadedPdf;
use Illuminate\Http\Request;

class UploadedPdfController extends Controller
{
    public function index()
    {
        // Fetch all uploads with user & course/subject names
        $uploads = UploadedPdf::with(['user', 'course', 'subject', 'section', 'session'])
            ->orderBy('id', 'DESC')
            ->get();

        return view('admin.uploads.index', compact('uploads'));
    }
    
}
