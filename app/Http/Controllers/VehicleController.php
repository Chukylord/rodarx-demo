<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleController extends Controller
{
    private function commonDetails(array $overrides = []): array
    {
        return array_merge([
            'inventory_id' => 'RX-0001',
            'estado_general_puntaje' => 8,
            'unico_dueno' => 'Sí',
            'vendedor_verificado' => true,
            'verificacion_rostro' => 'Verificado',
            'destacado' => true,
            'extras' => [
                'Aire acondicionado',
                'Tapizado de cuero',
                'Pantalla',
                'Cámara retrovisora',
            ],
            'estado_items' => [
                ['label' => 'Caja', 'score' => 8],
                ['label' => 'Tracción', 'score' => 9],
                ['label' => 'Suspensión', 'score' => 8],
                ['label' => 'Aire acondicionado', 'score' => 9],
                ['label' => 'Ventilación', 'score' => 8],
                ['label' => 'Motor', 'score' => 8],
                ['label' => 'Tapizado e interior', 'score' => 7],
                ['label' => 'Detalles', 'score' => 8],
            ],
            'mantenimiento' => [
                'Último cambio de aceite' => '01/02/26',
                'Último cambio de correa' => '15/09/25',
                'Último cambio de filtros' => '01/02/26',
                'Cubiertas' => '50%',
                'Frenos' => '12/12/25',
                'VTV' => '20/03/26',
            ],
            'transferencia' => [
                'Patente' => 'Al día',
                'Verificación de chasis' => 'Sí',
            ],
            'detalles_publicacion' => [
                'Choque' => 'No',
                'Detalles' => 'Detalles mínimos de uso normal. Unidad lista para revisión del comprador y verificación documental.',
            ],
            'negociacion' => [
                'Oferta al comprador por motor',
                'Oferta al comprador por mantenimiento',
                'Oferta al vendedor por deuda administrativa',
            ],
        ], $overrides);
    }

    private function vehicles(): array
    {
        $vehicles = [
            [
                'id' => 1,
                'inventory_id' => 'RX-0001',
                'titulo' => 'Toyota Corolla 2020',
                'version' => 'XEI 2.0 CVT',
                'marca' => 'Toyota',
                'modelo' => 'Corolla',
                'anio' => 2020,
                'km' => '68.000',
                'precio' => 'USD 18.900',
                'ciudad' => 'Córdoba Capital',
                'provincia' => 'Córdoba',
                'combustible' => 'Nafta',
                'transmision' => 'Automática',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Particular',
                'vendedor_nombre' => 'Marina Peralta',
                'vendedor_apellido' => 'Peralta',
                'telefono' => '3515551234',
                'descripcion' => 'Sedán cuidado, segundo dueño, service al día y cubiertas en buen estado. Ideal para uso familiar y ciudad.',
                'detalle_overrides' => [],
            ],
            [
                'id' => 2,
                'inventory_id' => 'RX-0002',
                'titulo' => 'Volkswagen Amarok 2021',
                'version' => 'V6 Highline 4x4',
                'marca' => 'Volkswagen',
                'modelo' => 'Amarok',
                'anio' => 2021,
                'km' => '74.000',
                'precio' => 'USD 39.500',
                'ciudad' => 'Villa Carlos Paz',
                'provincia' => 'Córdoba',
                'combustible' => 'Diesel',
                'transmision' => 'Automática',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Agencia',
                'vendedor_nombre' => 'Cordoba Motors',
                'vendedor_apellido' => '',
                'telefono' => '3515559876',
                'descripcion' => 'Camioneta full con mantenimiento registrado, interior impecable y lista para ruta o trabajo.',
                'detalle_overrides' => [
                    'estado_general_puntaje' => 9,
                    'unico_dueno' => 'No',
                    'destacado' => true,
                ],
            ],
            [
                'id' => 3,
                'inventory_id' => 'RX-0003',
                'titulo' => 'Ford Ranger 2019',
                'version' => 'Limited 3.2 4x4',
                'marca' => 'Ford',
                'modelo' => 'Ranger',
                'anio' => 2019,
                'km' => '96.000',
                'precio' => 'USD 31.800',
                'ciudad' => 'Villa María',
                'provincia' => 'Córdoba',
                'combustible' => 'Diesel',
                'transmision' => 'Manual',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Agencia',
                'vendedor_nombre' => 'VM Automotores',
                'vendedor_apellido' => '',
                'telefono' => '3535557788',
                'descripcion' => 'Pick-up equipada, con buen historial de uso, caja manual y tracción 4x4 para trabajo o escapadas.',
                'detalle_overrides' => [
                    'estado_general_puntaje' => 8,
                    'unico_dueno' => 'No',
                    'destacado' => false,
                ],
            ],
            [
                'id' => 4,
                'inventory_id' => 'RX-0004',
                'titulo' => 'Chevrolet Cruze 2018',
                'version' => 'LTZ 1.4 Turbo',
                'marca' => 'Chevrolet',
                'modelo' => 'Cruze',
                'anio' => 2018,
                'km' => '112.000',
                'precio' => 'USD 15.700',
                'ciudad' => 'Río Cuarto',
                'provincia' => 'Córdoba',
                'combustible' => 'Nafta',
                'transmision' => 'Manual',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Particular',
                'vendedor_nombre' => 'Lucas Aimar',
                'vendedor_apellido' => 'Aimar',
                'telefono' => '3585552233',
                'descripcion' => 'Hatchback confortable, buen consumo, documentación lista para transferencia y accesorios originales.',
                'detalle_overrides' => [
                    'estado_general_puntaje' => 7,
                    'unico_dueno' => 'No',
                    'destacado' => false,
                ],
            ],
            [
                'id' => 5,
                'inventory_id' => 'RX-0005',
                'titulo' => 'Fiat Cronos 2022',
                'version' => 'Precision 1.3',
                'marca' => 'Fiat',
                'modelo' => 'Cronos',
                'anio' => 2022,
                'km' => '42.000',
                'precio' => '$ 18.900.000',
                'ciudad' => 'Córdoba Capital',
                'provincia' => 'Córdoba',
                'combustible' => 'Nafta',
                'transmision' => 'Manual',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Particular',
                'vendedor_nombre' => 'Sofia Molina',
                'vendedor_apellido' => 'Molina',
                'telefono' => '3515556677',
                'descripcion' => 'Unidad nacional, económica, con pantalla multimedia, sensores y uso mayormente urbano.',
                'detalle_overrides' => [
                    'estado_general_puntaje' => 9,
                    'unico_dueno' => 'Sí',
                    'destacado' => true,
                ],
            ],
            [
                'id' => 6,
                'inventory_id' => 'RX-0006',
                'titulo' => 'Peugeot 208 2021',
                'version' => 'Allure Pack',
                'marca' => 'Peugeot',
                'modelo' => '208',
                'anio' => 2021,
                'km' => '53.000',
                'precio' => '$ 17.500.000',
                'ciudad' => 'Alta Gracia',
                'provincia' => 'Córdoba',
                'combustible' => 'Nafta',
                'transmision' => 'Manual',
                'estado' => 'Usado',
                'vendedor_tipo' => 'Agencia',
                'vendedor_nombre' => 'AG Autos',
                'vendedor_apellido' => '',
                'telefono' => '3547555123',
                'descripcion' => 'Compacto moderno, muy buen estado general, equipamiento completo y financiación a consultar.',
                'detalle_overrides' => [
                    'estado_general_puntaje' => 8,
                    'unico_dueno' => 'Sí',
                    'destacado' => false,
                ],
            ],
        ];

        return array_map(function (array $vehicle) {
            $details = $this->commonDetails(array_merge(
                ['inventory_id' => $vehicle['inventory_id']],
                $vehicle['detalle_overrides'] ?? []
            ));

            unset($vehicle['detalle_overrides']);

            return array_merge($vehicle, $details);
        }, $vehicles);
    }

    public function home()
    {
        return view('welcome', [
            'vehicles' => $this->vehicles(),
        ]);
    }

    public function index(Request $request)
    {
        $vehicles = $this->vehicles();

        $orden = $request->get('orden', 'recomendados');

        if ($orden === 'menor_precio') {
            usort($vehicles, function ($a, $b) {
                return $this->precioNumero($a['precio']) <=> $this->precioNumero($b['precio']);
            });
        }

        if ($orden === 'mayor_precio') {
            usort($vehicles, function ($a, $b) {
                return $this->precioNumero($b['precio']) <=> $this->precioNumero($a['precio']);
            });
        }

        if ($orden === 'mas_recientes') {
            usort($vehicles, function ($a, $b) {
                return $b['anio'] <=> $a['anio'];
            });
        }

        if ($orden === 'menor_km') {
            usort($vehicles, function ($a, $b) {
                return $this->kmNumero($a['km']) <=> $this->kmNumero($b['km']);
            });
        }

        return view('vehicles.index', compact('vehicles', 'orden'));
    }

    public function show($id)
    {
        $vehicles = $this->vehicles();

        $vehicle = collect($vehicles)->firstWhere('id', (int) $id);

        if (!$vehicle) {
            abort(404);
        }

        return view('vehicles.show', compact('vehicle'));
    }

    public function premiumHome()
    {
        return view('premium.home', [
            'vehicles' => $this->premiumVehicles(),
        ]);
    }

    public function premiumIndex(Request $request)
    {
        $vehicles = $this->premiumVehicles();
        $orden = $request->get('orden', 'recomendados');

        if ($orden === 'menor_precio') {
            usort($vehicles, function ($a, $b) {
                return $this->precioNumero($a['precio']) <=> $this->precioNumero($b['precio']);
            });
        }

        if ($orden === 'mayor_precio') {
            usort($vehicles, function ($a, $b) {
                return $this->precioNumero($b['precio']) <=> $this->precioNumero($a['precio']);
            });
        }

        if ($orden === 'mas_recientes') {
            usort($vehicles, function ($a, $b) {
                return $b['anio'] <=> $a['anio'];
            });
        }

        if ($orden === 'menor_km') {
            usort($vehicles, function ($a, $b) {
                return $this->kmNumero($a['km']) <=> $this->kmNumero($b['km']);
            });
        }

        return view('premium.vehicles.index', compact('vehicles', 'orden'));
    }

    public function premiumShow($id)
    {
        $vehicle = collect($this->premiumVehicles())->firstWhere('id', (int) $id);

        if (!$vehicle) {
            abort(404);
        }

        return view('premium.vehicles.show', compact('vehicle'));
    }

    private function premiumVehicles(): array
    {
        $images = [
            'images/rodarx/premium/car-1.jpg',
            'images/rodarx/premium/car-2.jpg',
            'images/rodarx/premium/car-3.jpg',
            'images/rodarx/premium/car-4.jpg',
            'images/rodarx/premium/car-5.jpg',
            'images/rodarx/premium/hero-car.jpg',
        ];

        $consultas = [18, 31, 24, 12, 27, 16];
        $scores = [94, 91, 88, 82, 96, 90];

        $vehicles = $this->vehicles();

        return array_map(function (array $vehicle, int $index) use ($images, $consultas, $scores) {
            $badges = ['VERIFICADO'];

            if ($index % 2 === 0) {
                $badges[] = 'FINANCIACION';
            }

            if (($vehicle['estado_general_puntaje'] ?? 0) >= 8) {
                $badges[] = 'GARANTIA';
            }

            return array_merge($vehicle, [
                'imagen' => $images[$index % count($images)],
                'consultas' => $consultas[$index] ?? 14,
                'vistos' => 420 + ($index * 73),
                'score_confianza' => $scores[$index] ?? 87,
                'badges_premium' => $badges,
                'variacion_precio' => $index % 2 === 0 ? 'Bajo USD 1.000' : 'Precio estable',
                'demanda' => $index % 3 === 0 ? 'Alta demanda' : 'Buen ritmo de consultas',
                'categoria' => $index % 2 === 0 ? 'Oportunidad' : 'Destacado',
            ]);
        }, $vehicles, array_keys($vehicles));
    }

    private function precioNumero($precio): int
    {
        $numero = str_replace(['USD', '$', '.', ' '], '', $precio);

        return (int) $numero;
    }

    private function kmNumero($km): int
    {
        $numero = str_replace(['.', ' '], '', $km);

        return (int) $numero;
    }
}
