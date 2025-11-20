<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\AppointmentStoreRequest;
use App\Http\Requests\AppointmentUpdateRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends BaseController
{
    /**
     * Server-side DataTables endpoint.
     * Accepts DataTables server side params and returns JSON.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Appointment::class);
        $user = $request->user();

        $params = [
            'draw'          => (int) $request->input('draw', 0),
            'start'         => (int) $request->input('start', 0),
            'length'        => (int) $request->input('length', 10),
            'search'        => $request->input('search.value'),
            'orderColumnIdx' => (int) $request->input('order.0.column', 0),
            'orderDir'      => $request->input('order.0.dir', 'desc'),
            'columns'       => $request->input('columns', []),
            'status'       => $request->input('status', null),
            'clinician_id' => $request->input('clinician_id', null),
        ];

        // Base query
        $query = Appointment::with('clinician')
            ->forClinician($user);

        // Search filter
        if (!empty($params['search'])) {
            $search = $params['search'];

            $query->where(function ($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                    ->orWhere('clinic_location', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('appointment_date', 'like', "%{$search}%")
                    ->orWhereHas('clinician', function ($clinician) use ($search) {
                        $clinician->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (!empty($params['status'])) {
            $query->where('status', $params['status']);
        }

        if (!empty($params['clinician_id'])) {
            $query->where('clinician_id', $params['clinician_id']);
        }

        $recordsTotal = $query->count();

        // Sorting
        $orderColumn = 'id';
        if (
            isset($params['columns'][$params['orderColumnIdx']]['data']) &&
            !empty($params['columns'][$params['orderColumnIdx']]['data'])
        ) {
            $orderColumn = $params['columns'][$params['orderColumnIdx']]['data'];
        }

        $items = $query->orderBy($orderColumn, $params['orderDir'])
            ->skip($params['start'])
            ->take($params['length'])
            ->get();

        return response()->json([
            'draw'            => (int)$params['draw'],
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data'            => $items,
        ]);
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(AppointmentStoreRequest $request)
    {
        $this->authorize('create', Appointment::class);

        try {
            $data = $request->validated();

            if (!$request->user()->isAdmin()) {
                $data['clinician_id'] = $request->user()->id;
            }

            $appointment = Appointment::create($data);

            return $this->successResponse($appointment, 'Appointment created.');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create appointment: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Display the specified appointment.
     */
    public function show($id)
    {
        $appointment = Appointment::with('clinician')->find($id);
        if (!$appointment) {
            return $this->errorResponse('Appointment not exist', 404);
        }

        $this->authorize('view', $appointment);
        return $this->successResponse($appointment);
    }

    /**
     * Update the specified appointment in storage.
     */
    public function update(AppointmentUpdateRequest $request, $id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return $this->errorResponse('Appointment not exist', 404);
        }

        $this->authorize('update', $appointment);

        try {
            $data = $request->validated();

            if (!$request->user()->isAdmin()) {
                $data['clinician_id'] = $appointment->clinician_id;
            }

            $appointment->update($data);
            return $this->successResponse($appointment, 'Appointment updated.');
        } catch (\Exception $e) {
            return $this->errorResponse('Something went wrong while updating appointment.', 500);
        }
    }

    /**
     * Remove the specified appointment from storage.
     */
    public function destroy(Request $request, $id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            return $this->errorResponse('Appointment not exist', 404);
        }

        $this->authorize('delete', $appointment);

        $appointment->delete();
        return $this->successResponse(null, 'Appointment deleted.');
    }
}
