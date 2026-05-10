<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserService;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $mes             = $request->get('mes', now()->format('Y-m'));
        [$year, $month]  = explode('-', $mes);
        $mesSeleccionado = $mes;

        // Total clientes en BD — sin filtro de mes
        // Total clientes en BD — sin filtro de mes
        $clientesGenerales = UserService::whereIn('service_status', ['activo', 'suspendido', 'retirado'])->count();

        // Clientes con servicio activo histórico — sin filtro de mes
        $clientesActivos = UserService::where('service_status', 'activo')->count();

        // Solicitudes pendientes activas — sin filtro de mes
        $pendientes = ServiceRequest::whereIn('type', ['instalacion', 'revision', 'traslado', 'suspension', 'reinstalacion'])
            ->whereIn('request_status', ['pendiente', 'en_proceso'])
            ->count();

        // Preinscritos del mes seleccionado — por pre_registered_at
        $preinscritos = UserService::whereNotNull('pre_registered_at')
            ->whereMonth('pre_registered_at', $month)
            ->whereYear('pre_registered_at', $year)
            ->count();

        // Instalados del mes seleccionado
        $nuevosEsteMes = UserService::where('service_status', 'activo')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count();

        // Retirados del mes seleccionado
        $retiradosEsteMes = UserService::where('service_status', 'retirado')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count();

        return view('admin.dashboard', compact(
            'clientesGenerales',
            'clientesActivos',
            'preinscritos',
            'pendientes',
            'nuevosEsteMes',
            'retiradosEsteMes',
            'mesSeleccionado'
        ));
    }
}
