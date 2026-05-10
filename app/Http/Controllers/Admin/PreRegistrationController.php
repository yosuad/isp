<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\ServicePrice;
use App\Models\UserService;
use App\Models\ServiceRequest;
use App\Models\ServiceReference;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class PreRegistrationController extends Controller
{

    public function create()
    {
        $services = Service::with('prices')->get();
        return view('admin.pre_registration.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'document_type'   => 'required|string|max:50',
            'document_number' => 'required|string|max:50|unique:users,document_number',
            'mobile'          => 'required|string|max:20',
            'phone'           => 'nullable|string|max:20',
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
            'document_type.required'   => 'El tipo de documento es obligatorio.',
            'document_number.required' => 'El número de documento es obligatorio.',
            'document_number.unique'   => 'Este número de documento ya está registrado.',
            'mobile.required'          => 'El celular es obligatorio.',
            'email.required'           => 'El correo es obligatorio.',
            'email.unique'             => 'Este correo ya está registrado.',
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
                ->route('pre_registration.index')
                ->with('success', "El usuario {$user->name} fue registrado correctamente.");
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }

    public function index()
    {
        $users = User::role('Cliente')
            ->whereHas('userServices', function ($q) {
                $q->where('service_status', 'preinscrito');
            })
            ->paginate(16);

        return view('admin.pre_registration.index', compact('users'));
    }

    public function edit($id)
    {
        $user        = User::with(['userServices.serviceReference'])->findOrFail($id);
        $userService = $user->userServices->first();
        $reference   = $userService->serviceReference ?? null;
        $services    = Service::all();
        $prices      = ServicePrice::orderBy('price')->get();

        return view('admin.pre_registration.edit', compact('user', 'userService', 'reference', 'services', 'prices'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'document_type'     => 'required|string|max:50',
            'document_number'   => 'required|string|max:50|unique:users,document_number,' . $user->id,
            'mobile'            => 'required|string|max:20',
            'phone'             => 'nullable|string|max:20',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'address'           => 'required|string|max:255',
            'neighborhood'      => 'nullable|string|max:100',
            'stratum'           => 'nullable|string|max:20',
            'service_id'        => 'required|exists:services,id',
            'price'             => 'required|exists:service_prices,id',
            'service_status'    => 'required|string',
            'visit_schedule'    => 'nullable|string|max:50',
            'installation_date' => $request->service_status !== 'preinscrito' ? 'required|date' : 'nullable|date',
            'document_file'     => $request->service_status !== 'preinscrito' && !$user->document_file ? 'required|file|mimes:pdf,jpg,jpeg,png|max:2048' : 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'service_file'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'ref_nombre'        => 'nullable|string|max:150',
            'ref_telefono'      => 'nullable|string|max:20',
        ], [
            'name.required'              => 'El nombre completo es obligatorio.',
            'document_type.required'     => 'El tipo de documento es obligatorio.',
            'document_number.required'   => 'El número de documento es obligatorio.',
            'document_number.unique'     => 'Este número de documento ya está registrado por otro usuario.',
            'mobile.required'            => 'El número de celular es obligatorio.',
            'email.required'             => 'El correo electrónico es obligatorio.',
            'email.email'                => 'Debes ingresar un correo válido.',
            'email.unique'               => 'Este correo electrónico ya está registrado por otro usuario.',
            'address.required'           => 'La dirección es obligatoria.',
            'service_id.required'        => 'El servicio es obligatorio.',
            'price.required'             => 'El precio es obligatorio.',
            'service_status.required'    => 'El estado del servicio es obligatorio.',
            'installation_date.required' => 'La fecha de instalación es obligatoria para cambiar el estado.',
            'document_file.required'     => 'La cédula o documento es obligatorio para cambiar el estado.',
        ]);

        \DB::beginTransaction();

        try {
            // 1. Actualizar datos del usuario
            $user->update([
                'name'            => $validated['name'],
                'document_type'   => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'mobile'          => $validated['mobile'],
                'phone'           => $validated['phone'] ?? null,
                'email'           => $validated['email'],
            ]);

            // 2. Guardar cédula si viene
            if ($request->hasFile('document_file')) {
                if ($user->document_file && Storage::exists($user->document_file)) {
                    Storage::delete($user->document_file);
                }

                $folderName = "user_{$user->id}";
                $path = $request->file('document_file')->storeAs(
                    "user_files/{$folderName}",
                    'cedula_' . time() . '.' . $request->file('document_file')->extension()
                );

                $user->update(['document_file' => $path]);
            }

            // 3. Actualizar o crear user_service
            $userService = UserService::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'service_id'        => $validated['service_id'],
                    'service_price_id'  => $validated['price'],
                    'address'           => $validated['address'],
                    'neighborhood'      => $validated['neighborhood'] ?? null,
                    'stratum'           => $validated['stratum'] ?? null,
                    'visit_schedule'    => $validated['visit_schedule'] ?? null,
                    'service_status'    => $validated['service_status'],
                    'installation_date' => $validated['installation_date'] ?? null,
                ]
            );

            // 4. Guardar cuenta de servicios si viene
            if ($request->hasFile('service_file')) {
                if ($userService->service_file && Storage::exists($userService->service_file)) {
                    Storage::delete($userService->service_file);
                }

                $folderName = "user_{$user->id}";
                $servicePath = $request->file('service_file')->storeAs(
                    "user_files/{$folderName}",
                    'servicio_' . time() . '.' . $request->file('service_file')->extension()
                );

                $userService->update(['service_file' => $servicePath]);
            }

            // 5. Actualizar o crear referencia
            if ($request->filled('ref_nombre')) {
                ServiceReference::updateOrCreate(
                    ['user_service_id' => $userService->id],
                    [
                        'name'  => $request->ref_nombre,
                        'phone' => $request->ref_telefono,
                    ]
                );
            }

            // 6. Crear service_request si el estado es pendiente
            if ($validated['service_status'] === 'pendiente') {
                ServiceRequest::firstOrCreate(
                    ['user_service_id' => $userService->id, 'type' => 'instalacion'],
                    ['request_status' => 'pendiente']
                );
            }

            \DB::commit();

            // 7. Redirigir según el estado
            if ($validated['service_status'] === 'preinscrito') {
                return redirect()
                    ->route('pre_registration.edit', $user->id)
                    ->with('success', "El usuario {$user->name} fue actualizado correctamente.");
            }

            return redirect()
                ->route('pending.index')
                ->with('success', "El usuario {$user->name} fue actualizado correctamente.");
        } catch (\Throwable $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => 'Error al guardar: ' . $e->getMessage()]);
        }
    }

    // permitir a cajera subir documentos para completar preinscripción
    public function upload($id)
    {
        $user        = User::findOrFail($id);
        $userService = $user->userServices()->first();

        return view('admin.pre_registration.upload', compact('user', 'userService'));
    }

    public function uploadStore(Request $request, $id)
    {
        $user        = User::findOrFail($id);
        $userService = $user->userServices()->first();

        if ($request->hasFile('document_file')) {
            $path = $request->file('document_file')->store("user_{$user->id}", 'local');
            $user->update(['document_file' => $path]);
        }

        if ($request->hasFile('service_file')) {
            $path = $request->file('service_file')->store("user_{$user->id}", 'local');
            $userService->update(['service_file' => $path]);
        }

        return redirect()
            ->route('pre_registration.index')
            ->with('success', 'Documentos subidos correctamente.');
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()
                ->back()
                ->with('success', "El preinscrito {$user->name} fue eliminado correctamente.");
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Ocurrió un error al eliminar. Intenta nuevamente.');
        }
    }
}
