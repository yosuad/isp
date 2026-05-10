<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserService;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\ServiceReference;

class ClientController extends Controller
{
    public function create()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        $services = Service::with('prices')->get();
        return view('admin.clients.form', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'document_type'   => 'required|string|max:21',
            'document_number' => 'required|string|max:30|unique:users,document_number',
            'mobile'          => 'required|string|max:16',
            'phone'           => 'nullable|string|max:16',
            'email'           => 'required|email|unique:users,email',           
            'address'         => 'required|string|max:255',
            'neighborhood'    => 'nullable|string|max:100',
            'stratum'         => 'nullable|string|max:20',
            'service_id'      => 'required|exists:services,id',
            'visit_schedule'  => 'nullable|string|max:50',
            'ref_nombre'      => 'nullable|string|max:150',
            'ref_telefono'    => 'nullable|string|max:20',
        ], [
            'name.required'            => 'El nombre completo es obligatorio.',
            'name.max'                 => 'El nombre no puede superar los 255 caracteres.',
            'document_type.required'   => 'El tipo de documento es obligatorio.',
            'document_number.required' => 'El número de documento es obligatorio.',
            'document_number.max'      => 'El número de documento no puede superar los 30 caracteres.',
            'document_number.unique'   => 'Este número de documento ya está registrado.',
            'mobile.required'          => 'El número de celular es obligatorio.',
            'mobile.max'               => 'El celular no puede superar los 16 caracteres.',
            'phone.max'                => 'El teléfono no puede superar los 16 caracteres.',
            'email.required'           => 'El correo electrónico es obligatorio.',
            'email.email'              => 'Debes ingresar un correo válido.',
            'email.unique'             => 'Este correo electrónico ya está registrado.',
            'address.required'         => 'La dirección es obligatoria.',
            'service_id.required'      => 'El servicio es obligatorio.',
        ]);

        \DB::beginTransaction();

        try {
            $user = User::create([
                'name'            => $validated['name'],
                'document_type'   => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'mobile'          => $validated['mobile'],
                'phone'           => $validated['phone'] ?? null,
                'email'           => $validated['email'],                
            ]);

            $user->assignRole('Cliente');

            $service = Service::with('prices')->findOrFail($validated['service_id']);
            $price   = $service->prices->first();

            $userService = UserService::create([
                'user_id'           => $user->id,
                'service_id'        => $validated['service_id'],
                'service_price_id'  => $price->id,
                'address'           => $validated['address'],
                'neighborhood'      => $validated['neighborhood'] ?? null,
                'stratum'           => $validated['stratum'] ?? null,
                'visit_schedule'    => $validated['visit_schedule'] ?? null,
                'service_status'    => 'preinscrito',
                'pre_registered_at' => now(),
            ]);

            if ($request->filled('ref_nombre')) {
                ServiceReference::create([
                    'user_service_id' => $userService->id,
                    'name'            => $request->ref_nombre,
                    'phone'           => $request->ref_telefono,
                ]);
            }

            \DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Tu solicitud fue recibida. Pronto nos comunicaremos contigo.')
                ->with('redirect_url', 'https://www.cablenetuniversat.com/');
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }
}
