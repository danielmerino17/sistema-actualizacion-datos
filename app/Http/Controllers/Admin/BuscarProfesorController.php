<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Profesor\ProfesorController;
use App\Models\PersonaContacto;
use App\Models\Rol;
use App\Support\ExportadorExcel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * Pantalla de búsqueda y control de actualización del administrador.
 */
class BuscarProfesorController extends Controller
{
    private const MAXIMO_RESULTADOS = 50;

    public function __invoke(Request $request): Response|RedirectResponse
    {
        $busqueda = [
            'nombre' => trim((string) $request->query('nombre', '')),
            'numero_trabajador' => trim((string) $request->query('numero_trabajador', '')),
            'rfc' => mb_strtoupper(trim((string) $request->query('rfc', ''))),
        ];

        // Primera vez que se abre la pantalla: formulario + tabla de estado de actualización.
        if (! $request->hasAny(array_keys($busqueda))) {
            return $this->pantalla($busqueda);
        }

        $this->validar($busqueda);

        $resultados = $this->buscar($busqueda, (int) $request->user()->usua_id_usuario);

        if ($resultados->count() === 1) {
            return to_route('admin.profesores.datos-personales.index', [
                'profesor' => $resultados->first()->peco_id_usuario,
            ]);
        }

        if ($resultados->isEmpty()) {
            throw ValidationException::withMessages([
                'busqueda' => 'No se encontró ningún profesor con esos datos.',
            ]);
        }

        return $this->pantalla($busqueda, $resultados->map(fn (PersonaContacto $persona) => [
            'id' => $persona->peco_id_usuario,
            'numeroTrabajador' => $persona->peco_numero_trabajador,
            'nombre' => trim("{$persona->peco_nombre} {$persona->peco_apellido_paterno} {$persona->peco_apellido_materno}"),
        ])->values()->all());
    }

    /**
     * Descarga el reporte en Excel de profesores filtrados por estado de actualización.
     */
    public function excel(Request $request, ExportadorExcel $exportador): BinaryFileResponse
    {
        $estado = (string) $request->query('estado', 'todos');

        if (! in_array($estado, ['todos', 'actualizados', 'pendientes'], true)) {
            $estado = 'todos';
        }

        $profesores = $this->obtenerProfesores($estado);

        $etiquetas = [
            'todos' => [
                'titulo' => 'Reporte de actualización de profesores (General)',
                'filtro' => 'General (Todos)',
                'archivo' => 'ReporteActualizacion_Profesores_General.xlsx',
            ],
            'actualizados' => [
                'titulo' => 'Profesores con datos actualizados',
                'filtro' => 'Actualizados',
                'archivo' => 'ReporteActualizacion_Profesores_Actualizados.xlsx',
            ],
            'pendientes' => [
                'titulo' => 'Profesores pendientes de actualizar',
                'filtro' => 'Pendientes',
                'archivo' => 'ReporteActualizacion_Profesores_Pendientes.xlsx',
            ],
        ];

        $filas = array_map(
            fn (array $profesor): array => [
                $profesor['nombre'],
                $profesor['rfc'],
                $profesor['numeroTrabajador'],
                $profesor['ultimaActualizacion'],
                $profesor['actualizado'] ? 'Actualizado' : 'Pendiente',
            ],
            $profesores,
        );

        return $exportador->descargarReporte(
            nombreArchivo: $etiquetas[$estado]['archivo'],
            titulo: $etiquetas[$estado]['titulo'],
            metadatos: [
                ['Filtro:', $etiquetas[$estado]['filtro']],
                ['Total de profesores:', count($profesores)],
            ],
            columnas: [
                'Nombre completo',
                'RFC',
                'Número de trabajador UNAM',
                'Última actualización',
                'Estado',
            ],
            filas: $filas,
            anchosColumnas: [
                1 => 42, // Nombre completo
                2 => 20, // RFC
                3 => 28, // Número de trabajador UNAM
                4 => 22, // Última actualización
                5 => 18, // Estado
            ],
            nombreHoja: 'Profesores',
            columnasCentradas: [1, 2, 3, 4],
            columnaEstado: 4,
        );
    }

    /**
     * @param  array{nombre: string, numero_trabajador: string, rfc: string}  $busqueda
     * @param  array<int, array{id: int, numeroTrabajador: string, nombre: string}>|null  $resultados
     */
    private function pantalla(array $busqueda, ?array $resultados = null): Response
    {
        return Inertia::render('Admin/Buscar', [
            'busqueda' => $busqueda,
            'resultados' => $resultados,
            'profesores' => $this->obtenerProfesores(),
        ]);
    }

    /**
     * @param  array{nombre: string, numero_trabajador: string, rfc: string}  $busqueda
     */
    private function validar(array $busqueda): void
    {
        if ($busqueda['nombre'] === '' && $busqueda['numero_trabajador'] === '' && $busqueda['rfc'] === '') {
            throw ValidationException::withMessages([
                'busqueda' => 'Ingresa al menos uno de los datos para consultar.',
            ]);
        }

        $errores = [];

        if (mb_strlen($busqueda['nombre']) > 100) {
            $errores['nombre'] = 'El nombre no puede tener más de 100 caracteres.';
        }

        if (mb_strlen($busqueda['numero_trabajador']) > 10) {
            $errores['numero_trabajador'] = 'El número de trabajador no puede tener más de 10 caracteres.';
        }

        if (mb_strlen($busqueda['rfc']) > 13) {
            $errores['rfc'] = 'El RFC no puede tener más de 13 caracteres.';
        }

        if ($errores !== []) {
            throw ValidationException::withMessages($errores);
        }
    }

    /**
     * Si se llenan varios campos, el profesor debe coincidir con todos.
     *
     * @param  array{nombre: string, numero_trabajador: string, rfc: string}  $busqueda
     * @return Collection<int, PersonaContacto>
     */
    private function buscar(array $busqueda, int $idUsuarioActual)
    {
        $consulta = PersonaContacto::titular()
            ->where(function (Builder $q) use ($idUsuarioActual) {
                $q->whereHas('usuario.rol', fn (Builder $rol) => $rol->where('rol_nombre_rol', Rol::PROFESOR))
                    ->orWhere('peco_id_usuario', $idUsuarioActual);
            })
            ->orderBy('peco_apellido_paterno')
            ->orderBy('peco_nombre')
            ->limit(self::MAXIMO_RESULTADOS);

        if ($busqueda['numero_trabajador'] !== '') {
            $consulta->where('peco_numero_trabajador', $busqueda['numero_trabajador']);
        }

        if ($busqueda['nombre'] !== '') {
            $texto = mb_strtolower((string) preg_replace('/\s+/', ' ', $busqueda['nombre']));
            $texto = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $texto);

            $consulta->whereRaw(
                "LOWER(peco_nombre || ' ' || peco_apellido_paterno || ' ' || COALESCE(peco_apellido_materno, '')) LIKE ? ESCAPE '!'",
                ['%'.$texto.'%'],
            );
        }

        if ($busqueda['rfc'] !== '') {
            $consulta->whereIn('peco_numero_trabajador', $this->numerosPorRfc($busqueda['rfc']));
        }

        return $consulta->get();
    }

    /**
     * Lista de profesores con RFC y estado de actualización (regla de 6 meses).
     *
     * @return list<array{
     *     id: int,
     *     nombre: string,
     *     rfc: string,
     *     numeroTrabajador: string,
     *     ultimaActualizacion: string,
     *     actualizado: bool
     * }>
     */
    private function obtenerProfesores(string $filtroEstado = 'todos'): array
    {
        $fechaLimite = now()->subMonths(ProfesorController::MESES_PARA_ACTUALIZAR);

        $consulta = PersonaContacto::titular()
            ->whereHas('usuario.rol', fn (Builder $rol) => $rol->where('rol_nombre_rol', Rol::PROFESOR))
            ->orderBy('peco_apellido_paterno')
            ->orderBy('peco_nombre');

        if ($filtroEstado === 'actualizados') {
            $consulta->whereNotNull('peco_fecha_ultima_actualizacion')
                ->where('peco_fecha_ultima_actualizacion', '>=', $fechaLimite);
        } elseif ($filtroEstado === 'pendientes') {
            $consulta->where(function (Builder $q) use ($fechaLimite) {
                $q->whereNull('peco_fecha_ultima_actualizacion')
                    ->orWhere('peco_fecha_ultima_actualizacion', '<', $fechaLimite);
            });
        }

        $personas = $consulta->get();
        $rfcs = $this->rfcsPorNumerosTrabajador(
            $personas->pluck('peco_numero_trabajador')->all(),
        );

        return array_values($personas->map(function (PersonaContacto $persona) use ($fechaLimite, $rfcs): array {
            $ultima = $persona->peco_fecha_ultima_actualizacion;
            $actualizado = $ultima !== null && $ultima->gte($fechaLimite);
            $numero = trim((string) $persona->peco_numero_trabajador);

            return [
                'id' => (int) $persona->peco_id_usuario,
                'nombre' => trim("{$persona->peco_nombre} {$persona->peco_apellido_paterno} {$persona->peco_apellido_materno}"),
                'rfc' => $rfcs[$numero] ?? '—',
                'numeroTrabajador' => $numero,
                'ultimaActualizacion' => $ultima?->format('d/m/Y') ?? 'Sin actualizar',
                'actualizado' => $actualizado,
            ];
        })->all());
    }

    /**
     * Consulta un mapa [numero_trabajador => RFC] en bd_fca.
     * Si bd_fca no está disponible, devuelve arreglo vacío para no bloquear la vista.
     *
     * @param  array<int, mixed>  $numeros
     * @return array<string, string>
     */
    private function rfcsPorNumerosTrabajador(array $numeros): array
    {
        $limpios = array_values(array_unique(array_filter(
            array_map(fn ($numero): string => trim((string) $numero), $numeros),
            fn (string $numero): bool => $numero !== '',
        )));

        if ($limpios === []) {
            return [];
        }

        try {
            $mapa = [];

            foreach (array_chunk($limpios, 500) as $bloque) {
                $marcadores = implode(', ', array_fill(0, count($bloque), '?'));

                $filas = DB::connection('pgsql_fca')
                    ->table('persona as pe')
                    ->join('profesor as pr', 'pr.prof_id_persona', '=', 'pe.pers_id_persona')
                    ->whereRaw("TRIM(CAST(pr.prof_num_unam AS TEXT)) IN ({$marcadores})", $bloque)
                    ->select(['pr.prof_num_unam', 'pe.pers_rfc'])
                    ->get();

                foreach ($filas as $fila) {
                    $numero = trim((string) $fila->prof_num_unam);
                    $rfc = mb_strtoupper(trim((string) $fila->pers_rfc));

                    if ($numero !== '' && $rfc !== '') {
                        $mapa[$numero] = $rfc;
                    }
                }
            }

            return $mapa;
        } catch (Throwable $e) {
            report($e);

            return [];
        }
    }

    /**
     * sacpa no guarda el RFC: se consulta en bd_fca para obtener el número de trabajador.
     *
     * @return array<int, string>
     */
    private function numerosPorRfc(string $rfc): array
    {
        try {
            return DB::connection('pgsql_fca')
                ->table('persona as pe')
                ->join('profesor as pr', 'pr.prof_id_persona', '=', 'pe.pers_id_persona')
                ->whereRaw('UPPER(TRIM(pe.pers_rfc)) = ?', [$rfc])
                ->pluck('pr.prof_num_unam')
                ->map(fn ($numero) => trim((string) $numero))
                ->all();
        } catch (Throwable $e) {
            report($e);

            throw ValidationException::withMessages([
                'rfc' => 'No fue posible consultar el RFC en este momento. Intenta con el nombre o el número de trabajador.',
            ]);
        }
    }
}
