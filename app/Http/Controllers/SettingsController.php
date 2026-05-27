<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show()
    {
        $emergencyOpen = Setting::where('key', 'emergency_open')->first();
        return view('admin.settings.show', compact('emergencyOpen'));
    }

    public function update(Request $request)
    {
        // Se establece el valor a '1' si la casilla está marcada, o '0' si no lo está.
        $emergencyOpenValue = $request->has('emergency_open') ? '1' : '0';
        
        // Con updateOrCreate, el código es más seguro y conciso.
        // Buscará un registro con 'key' => 'emergency_open' y lo actualizará,
        // o lo creará si no existe con el valor que le pasamos.
        Setting::updateOrCreate(
            ['key' => 'emergency_open'],
            ['value' => $emergencyOpenValue]
        );

        return back()->with('success', 'Configuración de solicitudes actualizada.');
    }
}