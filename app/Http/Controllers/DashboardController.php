<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalProducts = Product::when(!$user->isAdmin(), function ($query) use ($user) {
            return $query->where('user_id', $user->id);
        })->count();

        $totalAppointments = Appointment::when(!$user->isAdmin(), function ($query) use ($user) {
            return $query->where('clinician_id', $user->id);
        })->count();

        $upcomingAppointments = Appointment::when(!$user->isAdmin(), function ($query) use ($user) {
            return $query->where('clinician_id', $user->id);
        })
            ->whereDate('appointment_date', '>=', Carbon::today())
            ->whereDate('appointment_date', '<=', Carbon::today()->addDays(7))
            ->count();


        return view('dashboard', [
            'user' => $user,
            'totalProducts' => $totalProducts,
            'totalAppointments' => $totalAppointments,
            'upcomingAppointments' => $upcomingAppointments,
        ]);
    }
}
