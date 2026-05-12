<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\UserService;
use App\Models\User;
use Illuminate\Http\Request;

class PendingController extends Controller
{
    // Mostrar solicitudes pendientes
    public function index()
    {
        $requests = ServiceRequest::with(['userService.user', 'userService.service'])
            ->whereIn('type', ['instalacion', 'revision', 'traslado', 'suspension', 'reinstalacion'])
            ->whereIn('request_status', ['pendiente', 'en_proceso'])
            ->paginate(16);

        return view('admin.pending.index', compact('requests'));
    }

    // Editar solicitud
    public function edit($id)
    {
        $serviceRequest = ServiceRequest::with([
            'userService.user',
            'userService.service',
            'userService.contract',
            'userService.serviceReference',
            'technicians',
        ])->findOrFail($id);

        $userService = $serviceRequest->userService;
        $user        = $userService->user;

        $technicians = User::role('Técnico')->get();
        $equipment   = $userService->equipment()->latest()->first();
        $services    = \App\Models\Service::orderBy('name')->get();
        $prices      = \App\Models\ServicePrice::orderBy('price')->get();
        $reference   = $userService->serviceReference ?? null;

        return view('admin.pending.edit', compact(
            'serviceRequest',
            'technicians',
            'equipment',
            'services',
            'prices',
            'reference',
        ));
    }

    // REVISIONES Y SOLICITUDES EN PROCESO
    public function review(string $id)
    {
        $serviceRequest = ServiceRequest::with([
            'userService.user',
            'userService.service',
            'userService.contract',
            'technicians',
        ])->findOrFail($id);

        $userService = $serviceRequest->userService;
        $equipment   = $userService->equipment()->latest()->first();
        $technicians = \App\Models\User::role('Tecnico')->get();

        $historial = $userService
            ->serviceRequests()
            ->with('technicians')
            ->where('id', '!=', $serviceRequest->id)
            ->where('request_status', 'cancelado')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pending.review', compact(
            'serviceRequest',
            'userService',
            'equipment',
            'technicians',
            'historial',
        ));
    }

    // update edit pending
    public function updateClient(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);
        $userService    = $serviceRequest->userService;
        $user           = $userService->user;

        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'document_type'     => 'required|string',
            'document_number'   => 'required|string|max:50',
            'mobile'            => 'required|string|max:20',
            'phone'             => 'nullable|string|max:20',
            'email'             => 'required|email|max:255',
            'address'           => 'required|string|max:255',
            'neighborhood'      => 'nullable|string|max:100',
            'stratum'           => 'nullable|string',
            'service_id'        => 'required|exists:services,id',
            'price'             => 'required|exists:service_prices,id',
            'installation_date' => 'nullable|date',
            'visit_schedule'    => 'nullable|in:am,pm',
            'ref_nombre'        => 'nullable|string|max:255',
            'ref_telefono'      => 'nullable|string|max:20',
            'contract_number'   => 'nullable|string|max:100',
            'document_file'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'service_file'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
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

            // 2. Actualizar user_service
            $userService->update([
                'address'           => $validated['address'],
                'neighborhood'      => $validated['neighborhood'] ?? null,
                'stratum'           => $validated['stratum'] ?? null,
                'service_id'        => $validated['service_id'],
                'service_price_id'  => $validated['price'],
                'installation_date' => $validated['installation_date'] ?? null,
                'visit_schedule'    => $validated['visit_schedule'] ?? null,
            ]);

            // 3. Referencia personal
            if (!empty($validated['ref_nombre'])) {
                $userService->serviceReference()->updateOrCreate(
                    ['user_service_id' => $userService->id],
                    [
                        'name'  => $validated['ref_nombre'],
                        'phone' => $validated['ref_telefono'] ?? null,
                    ]
                );
            }

            // 4. Número de contrato
            if (!empty($validated['contract_number'])) {
                $contratoExistente = \App\Models\Contract::where('contract_number', $validated['contract_number'])
                    ->where('user_service_id', '!=', $userService->id)
                    ->exists();

                if ($contratoExistente) {
                    \DB::rollBack();
                    return back()
                        ->withErrors(['error' => 'El número de contrato ' . $validated['contract_number'] . ' ya está registrado.'])
                        ->withInput();
                }
                \App\Models\Contract::updateOrCreate(
                    ['user_service_id' => $userService->id],
                    ['contract_number' => $validated['contract_number']]
                );
            }

            // 5. Documento de identidad
            if ($request->hasFile('document_file')) {
                $path = $request->file('document_file')->store("user_{$user->id}", 'local');
                $user->update(['document_file' => $path]);
            }

            // 6. Cuenta de servicios
            if ($request->hasFile('service_file')) {
                $path = $request->file('service_file')->store("user_{$user->id}", 'local');
                $userService->update(['service_file' => $path]);
            }

            \DB::commit();

            return redirect()
                ->route('pending.edit', $serviceRequest->id)
                ->with('success', 'Cliente actualizado correctamente.');
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }



    // update review
    public function updateReview(Request $request, $id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);

        $validated = $request->validate([
            'type'             => 'required|string',
            'request_status'   => 'required|string',
            'visit_date'       => 'nullable|date',
            'visit_time_start' => 'nullable|string',
            'contract_number'  => 'nullable|string|max:100',
            'equipment_type'   => 'nullable|string',
            'equipment_serial' => 'nullable|string|max:100',
            'note'             => 'nullable|string|max:500',
            'technicians'      => 'nullable|array',
            'technicians.*'    => 'exists:users,id',
        ]);

        // Validar nota obligatoria si se marca como completado
        if ($validated['request_status'] === 'completado' && empty($validated['note'])) {
            return back()->withErrors(['error' => 'Debe ingresar una nota con las novedades antes de marcar como completado.']);
        }

        \DB::beginTransaction();

        try {
            // Si se reprograma — marcar actual como cancelado y crear nueva solicitud
            if ($request->filled('reprogramar')) {
                $tecnicosActuales = $serviceRequest->technicians->pluck('id')->toArray();

                $serviceRequest->update([
                    'request_status' => 'cancelado',
                    'note'           => $request->input('nota_cancelada') ?? null,
                ]);

                $nuevo = ServiceRequest::create([
                    'user_service_id'  => $serviceRequest->user_service_id,
                    'type'             => $serviceRequest->type,
                    'request_status'   => 'pendiente',
                    'visit_date'       => $validated['visit_date'] ?? null,
                    'visit_time_start' => $validated['visit_time_start'] ?? null,
                    'note'             => null,
                ]);

                // Mantener los mismos técnicos en la nueva solicitud
                $nuevo->technicians()->sync($tecnicosActuales);

                \DB::commit();

                return redirect()
                    ->route('pending.index')
                    ->with('success', 'Solicitud actualizada correctamente.');
            }

            // 1. Actualizar la solicitud
            $serviceRequest->update([
                'type'             => $validated['type'],
                'request_status'   => $validated['request_status'],
                'visit_date'       => $validated['visit_date'] ?? null,
                'visit_time_start' => $validated['visit_time_start'] ?? null,
                'note'             => $validated['note'] ?? null,
            ]);

            // 2. Actualizar fecha de instalación en user_service
            if ($validated['visit_date']) {
                $serviceRequest->userService->update([
                    'installation_date' => $validated['visit_date'],
                ]);
            }

            // 3. Guardar contrato si viene número
            if (!empty($validated['contract_number'])) {
                $contratoExistente = \App\Models\Contract::where('contract_number', $validated['contract_number'])
                    ->where('user_service_id', '!=', $serviceRequest->user_service_id)
                    ->exists();

                if ($contratoExistente) {
                    \DB::rollBack();
                    return back()->withErrors(['error' => 'El número de contrato ' . $validated['contract_number'] . ' ya está registrado.']);
                }

                \App\Models\Contract::updateOrCreate(
                    ['user_service_id' => $serviceRequest->user_service_id],
                    ['contract_number' => $validated['contract_number']]
                );
            }

            // 4. Guardar equipo si viene serial
            if (!empty($validated['equipment_serial'])) {
                $equipoExistente = \App\Models\Equipment::where('serial', $validated['equipment_serial'])
                    ->where('user_service_id', '!=', $serviceRequest->user_service_id)
                    ->exists();

                if ($equipoExistente) {
                    \DB::rollBack();
                    return back()->withErrors(['error' => 'El serial ' . $validated['equipment_serial'] . ' ya está asignado a otro cliente.']);
                }

                \App\Models\Equipment::updateOrCreate(
                    ['user_service_id' => $serviceRequest->user_service_id],
                    [
                        'type'        => $validated['equipment_type'] ?? 'otro',
                        'serial'      => $validated['equipment_serial'],
                        'assigned_at' => now(),
                    ]
                );
            }

            // 5. Sincronizar técnicos
            $serviceRequest->technicians()->sync($validated['technicians'] ?? []);

            // 6. Si la solicitud se completa, activar el servicio
            if ($validated['request_status'] === 'completado') {
                $serviceRequest->userService->update([
                    'service_status' => 'activo',
                    'activated_at'   => now(),
                ]);
            }

            \DB::commit();

            return redirect()
                ->route('pending.review', $serviceRequest->id)
                ->with('success', 'Solicitud actualizada correctamente.');
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }


    // HABILITAR PORTAL DE USUARIO
    public function enablePortal($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);
        $userService    = $serviceRequest->userService;

        if (!$userService->contract || !$userService->contract->contract_number) {
            return redirect()
                ->route('pending.edit', $id)
                ->withErrors(['error' => 'Debes asignar un número de contrato antes de habilitar el portal.']);
        }

        $userService->update(['portal_enabled' => true]);

        $password       = 'Cablenet' . now()->year;
        $user           = $userService->user;
        $user->password = bcrypt($password);
        $user->save();

        return redirect()
            ->route('pending.edit', $id)
            ->with('success', 'Portal habilitado correctamente. Contraseña: ' . $password);
    }

    // RESTABLECER CONTRASEÑA DEL CLIENTE
    public function resetPassword($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);
        $user           = $serviceRequest->userService->user;
        $password       = 'Cablenet' . now()->year;

        $user->update(['password' => bcrypt($password)]);

        return redirect()
            ->route('pending.edit', $id)
            ->with('success', 'Contraseña restablecida correctamente. Nueva contraseña: ' . $password);
    }




    // Eliminar solicitud
    public function destroy($id)
    {
        try {
            $request = ServiceRequest::findOrFail($id);
            $request->userService->update(['service_status' => 'descartado']);

            $request->delete();

            return redirect()
                ->route('pending.index')
                ->with('success', 'Solicitud eliminada y cliente marcado como descartado.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error al eliminar la solicitud.');
        }
    }

    public function clearSignature($id)
    {
        $serviceRequest = ServiceRequest::findOrFail($id);
        $contract       = $serviceRequest->userService->contract;

        if ($contract) {
            if ($contract->signature && \Storage::disk('local')->exists($contract->signature)) {
                \Storage::disk('local')->delete($contract->signature);
            }
            $contract->update([
                'signature' => null,
                'signed_at' => null,
            ]);
        }

        return redirect()
            ->route('pending.edit', $id)
            ->with('success', 'Firma eliminada. El cliente puede volver a firmar.');
    }
}
