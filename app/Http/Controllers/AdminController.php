<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'vendedores_activos' => 18,
            'usuarios_sospechosos' => 3,
            'premium' => 6,
            'publicaciones_pendientes' => 7,
            'publicaciones_aceptadas' => 42,
            'publicaciones_rechazadas' => 4,
            'visitas' => 12840,
            'conversaciones' => 326,
            'ingresos_mes' => '$ 890.000',
        ];

        $publicaciones = [
            [
                'id' => 1,
                'vehiculo' => 'Toyota Corolla XEI 2.0',
                'vendedor' => 'Juan Pérez',
                'tipo_vendedor' => 'Particular',
                'ciudad' => 'Córdoba Capital',
                'precio' => 'USD 24.500',
                'estado' => 'Pendiente',
                'avance' => 95,
                'emoji' => '🚙',
            ],
            [
                'id' => 2,
                'vehiculo' => 'Volkswagen Amarok V6',
                'vendedor' => 'Córdoba Motors',
                'tipo_vendedor' => 'Agencia',
                'ciudad' => 'Villa Carlos Paz',
                'precio' => 'USD 38.900',
                'estado' => 'Aceptada',
                'avance' => 100,
                'emoji' => '🚗',
            ],
            [
                'id' => 3,
                'vehiculo' => 'Fiat Cronos Precision',
                'vendedor' => 'Sofía Molina',
                'tipo_vendedor' => 'Particular',
                'ciudad' => 'Córdoba Capital',
                'precio' => '$ 23.500.000',
                'estado' => 'Rechazada',
                'avance' => 70,
                'emoji' => '🚘',
            ],
            [
                'id' => 4,
                'vehiculo' => 'Ford Ranger Limited 4x4',
                'vendedor' => 'VM Automotores',
                'tipo_vendedor' => 'Agencia',
                'ciudad' => 'Villa María',
                'precio' => 'USD 46.000',
                'estado' => 'Pendiente',
                'avance' => 85,
                'emoji' => '🛻',
            ],
        ];

        $vendedores = [
            [
                'nombre' => 'Córdoba Motors',
                'tipo' => 'Agencia',
                'estado' => 'Premium',
                'ciudad' => 'Villa Carlos Paz',
                'publicaciones' => 10,
                'plan' => 'Agencia Premium',
            ],
            [
                'nombre' => 'VM Automotores',
                'tipo' => 'Agencia',
                'estado' => 'Activo',
                'ciudad' => 'Villa María',
                'publicaciones' => 6,
                'plan' => 'Agencia Básico',
            ],
            [
                'nombre' => 'Juan Pérez',
                'tipo' => 'Particular',
                'estado' => 'Activo',
                'ciudad' => 'Córdoba Capital',
                'publicaciones' => 1,
                'plan' => 'Particular',
            ],
            [
                'nombre' => 'Usuario Observado',
                'tipo' => 'Particular',
                'estado' => 'Sospechoso',
                'ciudad' => 'Río Cuarto',
                'publicaciones' => 2,
                'plan' => 'Particular',
            ],
        ];

        return view('admin.dashboard', compact('stats', 'publicaciones', 'vendedores'));
    }
}