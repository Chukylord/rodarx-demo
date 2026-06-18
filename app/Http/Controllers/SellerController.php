<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function dashboard()
    {
        $vehicles = [
            [
                'id' => 1,
                'titulo' => 'Toyota Corolla XEI 2.0',
                'precio' => 'USD 24.500',
                'anio' => 2022,
                'km' => '38.000',
                'estado' => 'Aceptada',
                'estado_color' => 'green',
                'avance' => 100,
                'visitas' => 248,
                'consultas' => 13,
                'emoji' => '🚙',
            ],
            [
                'id' => 2,
                'titulo' => 'Ford Ranger Limited 4x4',
                'precio' => 'USD 46.000',
                'anio' => 2023,
                'km' => '21.000',
                'estado' => 'Pendiente',
                'estado_color' => 'amber',
                'avance' => 85,
                'visitas' => 0,
                'consultas' => 0,
                'emoji' => '🛻',
            ],
            [
                'id' => 3,
                'titulo' => 'Fiat Cronos Precision',
                'precio' => '$ 23.500.000',
                'anio' => 2024,
                'km' => '8.500',
                'estado' => 'Rechazada',
                'estado_color' => 'red',
                'avance' => 70,
                'visitas' => 0,
                'consultas' => 0,
                'emoji' => '🚘',
            ],
        ];

        return view('seller.dashboard', compact('vehicles'));
    }

    public function create()
    {
        return view('seller.create');
    }

    public function store(Request $request)
    {
        return redirect()
            ->route('seller.dashboard')
            ->with('success', 'Vehículo cargado correctamente. La publicación quedó pendiente de aprobación.');
    }

    public function plan()
    {
        $planActual = [
            'nombre' => 'Agencia Básico',
            'precio' => '$ 39.999',
            'vencimiento' => '28/06/2026',
            'publicaciones_maximas' => 10,
            'publicaciones_usadas' => 3,
            'estado' => 'Activo',
        ];

        $planes = [
            [
                'nombre' => 'Particular',
                'precio' => '$ 9.999',
                'periodo' => '30 días',
                'publicaciones' => '1 publicación activa',
                'descripcion' => 'Ideal para una persona que quiere vender su vehículo.',
                'destacado' => false,
            ],
            [
                'nombre' => 'Agencia Básico',
                'precio' => '$ 39.999',
                'periodo' => 'mensual',
                'publicaciones' => 'Hasta 10 publicaciones',
                'descripcion' => 'Pensado para agencias pequeñas o medianas.',
                'destacado' => true,
            ],
            [
                'nombre' => 'Agencia Premium',
                'precio' => '$ 79.999',
                'periodo' => 'mensual',
                'publicaciones' => 'Hasta 30 publicaciones',
                'descripcion' => 'Mayor exposición, destacadas y mejor posicionamiento.',
                'destacado' => false,
            ],
        ];

        return view('seller.plan', compact('planActual', 'planes'));
    }

    public function metrics()
    {
        $stats = [
            'visitas_totales' => 1248,
            'consultas_totales' => 64,
            'publicaciones_activas' => 3,
            'tasa_contacto' => '5.1%',
        ];

        $vehiculos = [
            [
                'titulo' => 'Toyota Corolla XEI 2.0',
                'estado' => 'Aceptada',
                'visitas' => 620,
                'consultas' => 31,
                'favoritos' => 18,
                'emoji' => '🚙',
            ],
            [
                'titulo' => 'Ford Ranger Limited 4x4',
                'estado' => 'Pendiente',
                'visitas' => 410,
                'consultas' => 21,
                'favoritos' => 12,
                'emoji' => '🛻',
            ],
            [
                'titulo' => 'Fiat Cronos Precision',
                'estado' => 'Rechazada',
                'visitas' => 218,
                'consultas' => 12,
                'favoritos' => 7,
                'emoji' => '🚘',
            ],
        ];

        $semanal = [
            ['dia' => 'Lun', 'visitas' => 120],
            ['dia' => 'Mar', 'visitas' => 180],
            ['dia' => 'Mié', 'visitas' => 150],
            ['dia' => 'Jue', 'visitas' => 230],
            ['dia' => 'Vie', 'visitas' => 260],
            ['dia' => 'Sáb', 'visitas' => 190],
            ['dia' => 'Dom', 'visitas' => 118],
        ];

        return view('seller.metrics', compact('stats', 'vehiculos', 'semanal'));
    }

    public function premiumCreate()
    {
        return view('premium.seller.create');
    }

    public function premiumDashboard()
    {
        $vehicles = [
            [
                'titulo' => 'Toyota Corolla XEI 2.0',
                'precio' => 'USD 24.500',
                'estado' => 'Activa',
                'avance' => 82,
                'visitas' => 624,
                'consultas' => 18,
                'ranking' => 'Top 20%',
                'insight' => '+18% visitas vs semana pasada',
                'image' => 'images/rodarx/premium/car-1.jpg',
            ],
            [
                'titulo' => 'Ford Ranger Limited 4x4',
                'precio' => 'USD 46.000',
                'estado' => 'En revision',
                'avance' => 68,
                'visitas' => 312,
                'consultas' => 7,
                'ranking' => 'Alta demanda',
                'insight' => 'Subir 3 fotos mas puede aumentar consultas',
                'image' => 'images/rodarx/premium/car-3.jpg',
            ],
            [
                'titulo' => 'Fiat Cronos Precision',
                'precio' => '$ 23.500.000',
                'estado' => 'Activa',
                'avance' => 91,
                'visitas' => 438,
                'consultas' => 12,
                'ranking' => 'Buen precio',
                'insight' => '5 contactos por WhatsApp esta semana',
                'image' => 'images/rodarx/premium/car-5.jpg',
            ],
        ];

        return view('premium.seller.dashboard', compact('vehicles'));
    }

    public function premiumPlan()
    {
        return view('premium.seller.plan');
    }
}
