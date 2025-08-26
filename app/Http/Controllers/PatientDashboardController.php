<?php

// PatientDashboardController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientDashboardController extends Controller
{
    public function index()
    {
        return view('patient.patient-dashboard');
    }
    public function showbook()
    {
        return view('patient.book-appointment');
    }
    public function viewappointment()
    {
        return view('patient.view-appointment');
    }
    public function chatcall()
    {
        return view('patient.video-call');
    }
    public function feedback()
    {
        return view('patient.give-feedback');
    }
    public function precription()
    {
        return view('patient.view-precription');
    }
}
