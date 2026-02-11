<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('user_id', Auth::id())
            ->latest('appointment_datetime')
            ->paginate(10)
            ->through(fn ($appointment) => [
                'id' => $appointment->id,
                'patient_name' => $appointment->patient_name,
                'doctor_name' => $appointment->doctor_name,
                'appointment_datetime' => $appointment->appointment_datetime,
                'status' => $appointment->status,
            ]);

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments,
        ]);
    }

    public function create()
    {
        return Inertia::render('Appointments/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'appointment_datetime' => 'required|date',
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        Appointment::create($data);

        return redirect()->route('appointments.index')->with('success', 'Appointment created successfully.');
    }

    public function edit(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        return Inertia::render('Appointments/Edit', [
            'appointment' => $appointment,
        ]);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        $data = $request->validate([
            'patient_name' => 'required|string|max:255',
            'doctor_name' => 'required|string|max:255',
            'appointment_datetime' => 'required|date',
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        $this->authorizeAppointment($appointment);

        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully.');
    }

    protected function authorizeAppointment(Appointment $appointment): void
    {
        abort_unless($appointment->user_id === Auth::id(), 403);
    }
}
