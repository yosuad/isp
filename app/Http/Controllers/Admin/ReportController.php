<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tipo  = $request->get('tipo', 'preinscrito');
        $desde = $request->get('desde');
        $hasta = $request->get('hasta');

        $query = UserService::with('user', 'service');

        if ($tipo === 'preinscrito') {
            $query->whereNotNull('pre_registered_at');
            if ($desde) $query->whereDate('pre_registered_at', '>=', $desde);
            if ($hasta) $query->whereDate('pre_registered_at', '<=', $hasta);
        } else {
            $query->where('service_status', $tipo);
            if ($desde) $query->whereDate('created_at', '>=', $desde);
            if ($hasta) $query->whereDate('created_at', '<=', $hasta);
        }

        $resultados = $query->orderBy('created_at', 'desc')->paginate(16);       
        $total      = $query->count();

        return view('admin.reports.index', compact('resultados', 'total', 'tipo', 'desde', 'hasta'));
    }
}
