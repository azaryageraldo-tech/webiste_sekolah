<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;

class StudentRegistrationController extends Controller
{
    public function index()
    {
        $registrations = StudentRegistration::latest()->paginate(10);
        return view('admin.registrations.index', compact('registrations'));
    }

    public function show(StudentRegistration $registration)
    {
        return view('admin.registrations.show', compact('registration'));
    }

    public function updateStatus(Request $request, StudentRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,verified,accepted,rejected',
        ]);

        $registration->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}