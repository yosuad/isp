<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserService;
use App\Models\ServiceRequest;
use App\Models\Service;
use App\Models\ServicePrice;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AdminClientController extends Controller
{
    // Mostrar clientes activos
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = User::role('Cliente')
            ->whereHas('userServices', function ($q) {
                $q->where('service_status', 'activo');
            })
            ->with('userServices.service');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('document_number', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(16);
        $users->appends(['search' => $search]);

        return view('admin.clients.index', compact('users', 'search'));
    }

    // Editar cliente
    public function edit($id)
    {
        $user        = User::with(['userServices.service', 'userServices.servicePrice'])->findOrFail($id);
        $userService = $user->userServices->first();
        $services    = Service::with('prices')->get();
        $prices      = ServicePrice::orderBy('price')->get();

        return view('admin.clients.edit', compact('user', 'userService', 'services', 'prices'));
    }

    // Actualizar cliente
    public function update(Request $request, $id)
    {
        $user        = User::findOrFail($id);
        $userService = $user->userServices()->where('service_status', 'activo')->first();

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'document_type'   => 'required|string|max:50',
            'document_number' => 'required|string|max:50|unique:users,document_number,' . $user->id,
            'mobile'          => 'required|string|max:20',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'service_id'      => 'required|exists:services,id',
            'price'           => 'required|exists:service_prices,id',
            'visit_schedule'  => 'nullable|in:am,pm',
        ], [
            'document_number.unique' => 'Este número de documento ya está registrado por otro usuario.',
            'email.unique'           => 'Este correo electrónico ya está registrado por otro usuario.',
        ]);

        \DB::beginTransaction();

        try {
            // 1. Actualizar usuario
            $user->update([
                'name'            => $validated['name'],
                'document_type'   => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'mobile'          => $validated['mobile'],
                'phone'           => $validated['phone'] ?? null,
                'email'           => $validated['email'],
            ]);

            // 2. Actualizar servicio
            $userService->update([
                'service_id'       => $validated['service_id'],
                'service_price_id' => $validated['price'],
                'visit_schedule'   => $validated['visit_schedule'] ?? null,
            ]);

            \DB::commit();

            return redirect()
                ->route('clients.edit', $user->id)
                ->with('success', 'Cliente actualizado correctamente.');
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al actualizar: ' . $e->getMessage()]);
        }
    }
    

    // Eliminar cliente
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            foreach ($user->userServices as $service) {
                $service->serviceRequests()->delete();
                $service->delete();
            }

            $user->delete();

            return redirect()
                ->route('clients.index')
                ->with('success', "El usuario {$user->name} fue eliminado correctamente.");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar el usuario.');
        }
    }

    //  nueva solicitud
    public function review($id)
    {
        $user        = User::with([
            'userServices.service',
            'userServices.servicePrice',
            'userServices.contract',
            'userServices.equipment',
            'userServices.serviceReference',
        ])->findOrFail($id);

        $userService = $user->userServices()->where('service_status', 'activo')->first();
        $equipment   = $userService->equipment()->latest()->first();

        $historial = $userService
            ->serviceRequests()
            ->with('technicians')
            ->orderBy('created_at', 'desc')
            ->get();

        $technicians = \App\Models\User::role('Técnico')->get();

        return view('admin.clients.review', compact(
            'user',
            'userService',
            'equipment',
            'historial',
            'technicians',
        ));
    }


    // Crear nueva solicitud para cliente activo (revisión, traslado o corte)
    public function createRequest(Request $request, $id)
    {
        $user        = User::findOrFail($id);
        $userService = $user->userServices()->where('service_status', 'activo')->firstOrFail();

        $request->validate([
            'type'             => 'required|in:revision,traslado,corte',
            'visit_date'       => 'nullable|date',
            'visit_time_start' => 'nullable|string',
            'note'             => 'nullable|string|max:500',
        ]);

        ServiceRequest::create([
            'user_service_id'  => $userService->id,
            'type'             => $request->input('type'),
            'request_status'   => 'pendiente',
            'visit_date'       => $request->input('visit_date'),
            'visit_time_start' => $request->input('visit_time_start'),
            'note'             => $request->input('note'),
        ]);

        return redirect()
            ->route('clients.review', $id)
            ->with('success', 'Solicitud creada correctamente. Aparecerá en Pendientes.');
    }
}
