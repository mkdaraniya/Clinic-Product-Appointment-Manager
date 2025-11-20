@section('form')
    <div class="mb-3">
        <label class="form-label">Patient Name</label>
        <input type="text" id="patient_name" name="patient_name" class="form-control">
        <div class="invalid-feedback" id="error_patient_name"></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Clinic Location</label>
        <input type="text" id="clinic_location" name="clinic_location" class="form-control">
        <div class="invalid-feedback" id="error_clinic_location"></div>
    </div>

    @if (auth()->user()->isAdmin())
        <div class="mb-3">
            <label class="form-label">Clinician</label>
            <select id="clinician_id" class="form-select" name="clinician_id">
                <option value="">Select Clinician</option>
            </select>
            <div class="invalid-feedback" id="error_clinician_id"></div>
        </div>
    @else
        <input type="hidden" name="clinician_id" id="clinician_id" value="{{ auth()->id() }}">
    @endif

    <div class="mb-3">
        <label class="form-label">Appointment Date</label>
        <input type="date" name="appointment_date" id="appointment_date" class="form-control">
        <div class="invalid-feedback" id="error_appointment_date"></div>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select id="status" class="form-select" name="status">
            <option value="booked">Booked</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <div class="invalid-feedback" id="error_status"></div>
    </div>
@endsection
