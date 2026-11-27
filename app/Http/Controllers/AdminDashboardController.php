<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\User;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(
        Request $request,
        WeatherService $weatherService
    ) {
        // Cargo statistics
        $totalCargos = Cargo::count();

        $pendingCargos = Cargo::where('status', 'Pending')->count();

        $inTransitCargos = Cargo::where('status', 'In Transit')->count();

        $deliveredCargos = Cargo::where('status', 'Delivered')->count();

        $totalUsers = User::count();

        // Recent cargos
        $recentCargos = Cargo::latest()
            ->take(5)
            ->get();

        // Get searched city
        $city = $request->query('city');

        // Get weather
        $weatherResult = $weatherService->getCurrentWeather($city);

        return view('admin.dashboard', compact(
            'totalCargos',
            'pendingCargos',
            'inTransitCargos',
            'deliveredCargos',
            'totalUsers',
            'recentCargos',
            'weatherResult',
            'city'
        ));
    }
}