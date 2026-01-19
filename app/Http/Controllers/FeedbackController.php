<?php

namespace App\Http\Controllers;

use App\Models\Feedback; // Make sure Model exists
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // PUBLIC: View reviews
    public function index()
    {
        return response()->json(Feedback::with('appointment.client')->get());
    }

    // CLIENT ONLY: Submit review
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,appointment_id',
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string'
        ]);

        // Security Check: Does this appointment belong to this user?
        $appointment = Appointment::findOrFail($request->appointment_id);
        
        if ($appointment->client_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized: You can only rate your own appointments.'], 403);
        }

        if ($appointment->status !== 'Completed') {
             return response()->json(['message' => 'You can only rate completed appointments.'], 400);
        }

        Feedback::create($request->all());

        return response()->json(['message' => 'Thank you for your feedback!'], 201);
    }
}