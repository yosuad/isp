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
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'document_type'   => 'required|string|max:50',
            'document_number' => 'required|string|max:50|unique:users,document_number,' . $user->id,
            'mobile'          => 'required|string|max:20',
            'phone'           => 'nullable|string|max:20',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'document_file'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'document_number.unique' => 'Este número de documento ya está registrado por otro usuario.',
            'email.unique'           => 'Este correo electrónico ya está registrado por otro usuario.',
        ]);

        \DB::beginTransaction();

        try {
            $user->update([
                'name'            => $validated['name'],
                'document_type'   => $validated['document_type'],
                'document_number' => $validated['document_number'],
                'mobile'          => $validated['mobile'],
                'phone'           => $validated['phone'] ?? null,
                'email'           => $validated['email'],
            ]);

            if ($request->hasFile('document_file')) {
                if ($user->document_file && Storage::disk('local')->exists($user->document_file)) {
                    Storage::disk('local')->delete($user->document_file);
                }

                $path = $request->file('document_file')->storeAs(
                    "user_files/user_{$user->id}",
                    'cedula_' . time() . '.' . $request->file('document_file')->extension()
                );

                $user->update(['document_file' => $path]);
            }

            \DB::commit();

            return redirect()
                ->route('clients.edit', $user->id)
                ->with('success', 'Usuario actualizado correctamente.');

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
}