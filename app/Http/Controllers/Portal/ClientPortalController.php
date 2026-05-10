<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{

    public function contract()
    {
        $user        = auth()->user();
        $userService = $user->userServices()->latest()->first();
        $contract    = $userService ? $userService->contract : null;

        return view('portal.contract', compact('user', 'userService', 'contract'));
    }


    public function index()
    {
        $user        = auth()->user();
        $userService = $user->userServices()->latest()->first();
        $contract    = $userService ? $userService->contract : null;

        return view('portal.index', compact('user', 'userService', 'contract'));
    }

    public function password()
    {
        return view('portal.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|min:8|confirmed',
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.min'                      => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'                => 'Las contraseñas no coinciden.',
        ]);

        auth()->user()->update([
            'password' => $request->password,
        ]);

        return redirect()
            ->route('portal.password')
            ->with('success', 'Contraseña actualizada correctamente.');
    }

    public function sign(Request $request)
    {
        $user        = auth()->user();
        $userService = $user->userServices()->latest()->first();
        $contract    = $userService->contract;

        if (!$contract) {
            return back()->withErrors(['error' => 'No tienes un contrato asignado.']);
        }

        // Guardar firma
        $signatureData = $request->input('signature');
        $image         = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $signatureData));
        $path          = "user_files/user_{$user->id}/firma_" . time() . '.png';
        \Storage::disk('local')->put($path, $image);

        $contract->update([
            'signature' => $path,
            'signed_at' => now(),
        ]);

        return redirect()
            ->route('portal.index')
            ->with('success', 'Contrato firmado correctamente.');
    }
}
