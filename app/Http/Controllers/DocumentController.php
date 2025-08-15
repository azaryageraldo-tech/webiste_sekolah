<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Setting;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $documents = Document::latest()->get();
        
        return view('documents.index', [
            'title' => 'Download Dokumen',
            'settings' => $settings,
            'documents' => $documents,
        ]);
    }
}
