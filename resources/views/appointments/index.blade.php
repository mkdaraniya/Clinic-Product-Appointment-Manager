@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Appointments</h3>
            <button class="btn btn-primary" id="btnCreate">New Appointment</button>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="mb-3 row g-2 align-items-center">
                    <div class="col-auto">
                        <select id="filterStatus" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            <option value="booked">Booked</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    {{-- Show clinician filter only for admins --}}
                    @php $isAdmin = auth()->user() ? auth()->user()->isAdmin() : false; @endphp
                    @if ($isAdmin)
                        <div class="col-auto">
                            <select id="filterClinician" class="form-select form-select-sm">
                                <option value="">All Clinicians</option>
                            </select>
                        </div>
                    @endif
                </div>

                <table id="appointmentsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th data-field="patient_name">Patient</th>
                            <th data-field="clinic_location">Clinic</th>
                            <th data-field="clinician">Clinician</th>
                            <th data-field="appointment_date">Date</th>
                            <th data-field="status">Status</th>
                            <th data-field="actions">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (() => {
                const apiBase = '{{ url('/api/v1') }}';
                const isAdmin = @json($isAdmin);

                // clinician dropdown
                if (isAdmin) {
                    setDropdown('#filterClinician', `${apiBase}/lookups/clinicians`, 'All Clinicians');
                    setDropdown('#clinician_id', `${apiBase}/lookups/clinicians`, '-- Select Clinician --');
                }

                // submit form handler
                submitForm("#recordForm", `${apiBase}/appointments`, function(res) {
                    $("#recordModal").modal("hide");
                    $("#appointmentsTable").DataTable().ajax.reload();
                }, null, validateAppointmentForm);

                // New appointment button
                $("#btnCreate").on("click", function() {
                    $('#recordForm').attr('action', `${apiBase}/appointments`);
                    $('#_method').val('POST');
                    openModal("Create Appointment");
                });

                // DataTable columns for appointments
                let columns = [{
                        data: 'patient_name'
                    },
                    {
                        data: 'clinic_location'
                    },
                    {
                        data: 'clinician.name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'appointment_date'
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            if (data === 'booked') return '<span class="badge bg-primary">Booked</span>';
                            if (data === 'completed') return '<span class="badge bg-success">Completed</span>';
                            if (data === 'cancelled') return '<span class="badge bg-secondary">Cancelled</span>';
                            return `<span class="badge bg-light text-dark">${data}</span>`;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return `
                                <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${data.id}">Edit</button>
                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${data.id}">Delete</button>
                            `;
                        }
                    }
                ];

                initDataTable($('#appointmentsTable'), `${apiBase}/appointments`, columns);

                // filter patient name
                $('#filterPatient').on('input', function() {
                    const q = $(this).val();
                    const table = $('#appointmentsTable').DataTable();
                    // Apply search to first searchable column (global search could be used)
                    table.search(q).draw();
                });

                // Status filter
                $('#filterStatus').on('change', function() {
                    const status = $(this).val();
                    let newUrl = `${apiBase}/appointments`;
                    if (status) newUrl += `?status=${encodeURIComponent(status)}`;
                    if (isAdmin && $('#filterClinician').val()) {
                        newUrl += `${status ? '&' : '?'}clinician_id=${$('#filterClinician').val()}`;
                    }
                    $('#appointmentsTable').DataTable().ajax.url(newUrl).load();
                });

                // Clinician filter (admin only)
                $('#filterClinician').on('change', function() {
                    const clinicianId = $(this).val();
                    let newUrl = `${apiBase}/appointments`;
                    if (clinicianId) newUrl += `?clinician_id=${clinicianId}`;
                    $('#appointmentsTable').DataTable().ajax.url(newUrl).load();
                });

                // Edit appointment
                $('#appointmentsTable').on('click', '.btn-edit', async function() {
                    const id = this.dataset.id;
                    const btn = $(this);
                    btn.prop("disabled", true);

                    let body = null;
                    try {
                        const res = await fetch(`${apiBase}/appointments/${id}`, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        body = await res.json();
                        if (!res.ok || body.success !== true) {
                            btn.prop("disabled", false);
                            return handleApiError(res, body);
                        }
                    } catch (err) {
                        btn.prop("disabled", false);
                        return Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Unable to contact server."
                        });
                    }

                    const appointment = body.data;
                    $('#recordForm').attr('action', `${apiBase}/appointments/${appointment.id}`);
                    $("#_method").val("PUT");
                    $('#recordId').val(appointment.id);
                    $('#patient_name').val(appointment.patient_name);
                    $('#clinic_location').val(appointment.clinic_location);
                    $('#appointment_date').val(appointment.appointment_date);
                    $('#status').val(appointment.status);

                    if (isAdmin) {
                        setDropdown("#clinician_id", `${apiBase}/lookups/clinicians`, 'Select Clinician',
                            function() {
                                $('#clinician_id').val(appointment.clinician_id);
                            });
                    }

                    $("#modalTitle").text("Edit Appointment");
                    $("#recordModal").modal("show");
                    btn.prop("disabled", false);
                });

                // Delete appointment
                $('#appointmentsTable').on('click', '.btn-delete', function(e) {
                    e.stopImmediatePropagation();
                    if ($(this).prop('disabled')) return;
                    const id = this.dataset.id;
                    initDelete($('#appointmentsTable'), `{{ route('api.appointments.destroy', '') }}/${id}`);
                });

            })();

            // Appointment client validation
            function validateAppointmentForm(form) {
                form.find(".is-invalid").removeClass("is-invalid");
                form.find(".text-danger strong").text("");

                let isValid = true;

                const patient = $("#patient_name").val()?.trim();
                const clinic = $("#clinic_location").val()?.trim();
                const appointmentDate = $("#appointment_date").val()?.trim();
                const status = $("#status").val();
                const clinicianId = $("#clinician_id").length ? $("#clinician_id").val() : null;

                if (!patient || patient.length < 2) {
                    isValid = false;
                    $("#patient_name").addClass("is-invalid");
                    $("#error_patient_name").text("Patient name is required (min 2 chars).");
                }

                if (!clinic || clinic.length < 2) {
                    isValid = false;
                    $("#clinic_location").addClass("is-invalid");
                    $("#error_clinic_location").text("Clinic location is required.");
                }

                // Date validation
                if (!appointmentDate) {
                    isValid = false;
                    $("#appointment_date").addClass("is-invalid");
                    $("#error_appointment_date").text("Appointment date is required.");
                } else {
                    const selected = new Date(appointmentDate);
                    const now = new Date();
                    // Clear time portion because we are only comparing dates
                    selected.setHours(0, 0, 0, 0);
                    now.setHours(0, 0, 0, 0);

                    if (selected < now) {
                        isValid = false;
                        $("#appointment_date").addClass("is-invalid");
                        $("#error_appointment_date").text("Appointment time cannot be in the past.");
                    }
                }

                if (!['booked', 'completed', 'cancelled'].includes(status)) {
                    isValid = false;
                    $("#status").addClass("is-invalid");
                    $("#error_status").text("Invalid status.");
                }

                // If clinician dropdown exists (admin), require selection
                if ($("#clinician_id").length && !clinicianId) {
                    isValid = false;
                    $("#clinician_id").addClass("is-invalid");
                    $("#error_clinician_id").text("Please select a clinician.");
                }

                return isValid;
            }
        </script>
    @endpush
@endsection

@include('appointments.form')
@include('layouts.modal')
