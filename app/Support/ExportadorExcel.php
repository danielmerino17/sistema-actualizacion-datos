<?php

namespace App\Support;

use App\Models\PersonaContacto;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Genera los archivos .xlsx que descarga el administrador
 * (ej. DatosPersonales_Torres.xlsx, DatosEmergencia_Torres.xlsx y reportes generales).
 *
 * Seguridad: todos los textos se escriben como TEXTO, nunca como fórmula.
 * OpenSpout convierte en fórmula cualquier texto que empiece con "=", y
 * los datos los escriben los profesores (ej. "=HYPERLINK(...)" en un nombre).
 */
class ExportadorExcel
{
    /**
     * @param  string  $prefijo  'DatosPersonales' o 'DatosEmergencia'
     * @param  list<string>  $columnas  títulos de la tabla
     * @param  iterable<array<int, string|int|null>>  $filas  una fila por registro, en el orden de las columnas
     */
    public function descargar(string $prefijo, string $titulo, PersonaContacto $profesor, array $columnas, iterable $filas): BinaryFileResponse
    {
        $ruta = tempnam(sys_get_temp_dir(), 'sacpa_');
        $negrita = (new Style)->setFontBold();

        $writer = new Writer;
        $writer->openToFile($ruta);

        $writer->addRow($this->fila([$titulo], $negrita));
        $writer->addRow($this->fila([
            'Profesor:',
            trim("{$profesor->peco_nombre} {$profesor->peco_apellido_paterno} {$profesor->peco_apellido_materno}"),
        ]));
        $writer->addRow($this->fila(['Número de trabajador:', $profesor->peco_numero_trabajador]));
        $writer->addRow($this->fila(['Fecha de descarga:', now()->format('d/m/Y H:i')]));
        $writer->addRow($this->fila([]));
        $writer->addRow($this->fila($columnas, $negrita));

        foreach ($filas as $fila) {
            $writer->addRow($this->fila($fila));
        }

        $writer->close();

        // "Peña Nieto" → DatosPersonales_PenaNieto.xlsx
        $apellido = preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($profesor->peco_apellido_paterno)) ?: 'Profesor';
        $nombre = "{$prefijo}_{$apellido}.xlsx";

        return response()
            ->download($ruta, $nombre, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend();
    }

    /**
     * Genera un reporte general en .xlsx con diseño institucional limpio.
     *
     * @param  list<array{0: string, 1: string|int|null}>  $metadatos
     * @param  list<string>  $columnas
     * @param  iterable<array<int, string|int|null>>  $filas
     * @param  array<int, float|int>  $anchosColumnas  índice 1-based => ancho
     * @param  list<int>  $columnasCentradas  índices 0-based de columnas centradas
     */
    public function descargarReporte(
        string $nombreArchivo,
        string $titulo,
        array $metadatos,
        array $columnas,
        iterable $filas,
        array $anchosColumnas = [],
        string $nombreHoja = 'Reporte',
        array $columnasCentradas = [],
        ?int $columnaEstado = null,
    ): BinaryFileResponse {
        $ruta = tempnam(sys_get_temp_dir(), 'sacpa_');

        $options = new Options;
        foreach ($anchosColumnas as $indice => $ancho) {
            $options->setColumnWidth((float) $ancho, $indice);
        }

        $bordeTabla = new Border(
            new BorderPart(Border::TOP, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, 'CBD5E1', Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $bordeEncabezado = new Border(
            new BorderPart(Border::TOP, '001447', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, '1E3A8A', Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, 'C5911A', Border::WIDTH_MEDIUM, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, '1E3A8A', Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $estiloTitulo = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(14)
            ->setFontColor('001447');

        $estiloMetaEtiqueta = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('1E293B')
            ->setCellAlignment(CellAlignment::LEFT);

        $estiloMetaValor = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontColor('334155')
            ->setCellAlignment(CellAlignment::LEFT);

        $estiloEncabezadoIzq = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(11)
            ->setFontColor('FFFFFF')
            ->setBackgroundColor('001447')
            ->setBorder($bordeEncabezado)
            ->setCellAlignment(CellAlignment::LEFT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloEncabezadoCentro = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(11)
            ->setFontColor('FFFFFF')
            ->setBackgroundColor('001447')
            ->setBorder($bordeEncabezado)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloFilaIzq = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontColor('0F172A')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::LEFT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloFilaCentro = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontColor('0F172A')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloAlternaIzq = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontColor('0F172A')
            ->setBackgroundColor('F8FAFC')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::LEFT)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloAlternaCentro = (new Style)
            ->setFontName('Calibri')
            ->setFontSize(10)
            ->setFontColor('0F172A')
            ->setBackgroundColor('F8FAFC')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloActualizado = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('065F46')
            ->setBackgroundColor('DCFCE7')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $estiloPendiente = (new Style)
            ->setFontName('Calibri')
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor('991B1B')
            ->setBackgroundColor('FEE2E2')
            ->setBorder($bordeTabla)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER);

        $writer = new Writer($options);
        $writer->openToFile($ruta);
        $writer->getCurrentSheet()->setName($nombreHoja);

        $writer->addRow($this->fila([$titulo], $estiloTitulo));

        foreach ($metadatos as $dato) {
            $writer->addRow($this->filaConEstilos(
                [$dato[0], $dato[1]],
                [$estiloMetaEtiqueta, $estiloMetaValor],
            ));
        }

        $writer->addRow($this->filaConEstilos(
            ['Fecha de descarga:', now()->format('d/m/Y H:i')],
            [$estiloMetaEtiqueta, $estiloMetaValor],
        ));
        $writer->addRow($this->fila([]));

        $estilosEncabezado = [];
        foreach (array_keys($columnas) as $indiceColumna) {
            $estilosEncabezado[] = in_array($indiceColumna, $columnasCentradas, true)
                ? $estiloEncabezadoCentro
                : $estiloEncabezadoIzq;
        }
        $writer->addRow($this->filaConEstilos($columnas, $estilosEncabezado));

        $indiceFila = 0;
        foreach ($filas as $fila) {
            $valores = array_values($fila);
            $esAlterna = $indiceFila % 2 === 1;
            $estilosFila = [];

            foreach ($valores as $indiceColumna => $valor) {
                if ($columnaEstado !== null && $indiceColumna === $columnaEstado) {
                    if ($valor === 'Actualizado') {
                        $estilosFila[] = $estiloActualizado;

                        continue;
                    }

                    if ($valor === 'Pendiente') {
                        $estilosFila[] = $estiloPendiente;

                        continue;
                    }
                }

                $centrada = in_array($indiceColumna, $columnasCentradas, true);

                if ($esAlterna) {
                    $estilosFila[] = $centrada ? $estiloAlternaCentro : $estiloAlternaIzq;
                } else {
                    $estilosFila[] = $centrada ? $estiloFilaCentro : $estiloFilaIzq;
                }
            }

            $writer->addRow($this->filaConEstilos($valores, $estilosFila));
            $indiceFila++;
        }

        $writer->close();

        return response()
            ->download($ruta, $nombreArchivo, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend();
    }

    /**
     * Fila donde cada texto es una celda de TEXTO (nunca fórmula).
     *
     * @param  array<int, string|int|null>  $valores
     */
    private function fila(array $valores, ?Style $estilo = null): Row
    {
        $celdas = array_map(
            fn (string|int|null $valor): Cell => is_string($valor)
                ? new StringCell($valor, null)
                : Cell::fromValue($valor),
            array_values($valores),
        );

        return new Row($celdas, $estilo);
    }

    /**
     * Fila con un estilo individual por celda (manteniendo los textos como StringCell).
     *
     * @param  array<int, string|int|null>  $valores
     * @param  array<int, Style|null>  $estilos
     */
    private function filaConEstilos(array $valores, array $estilos): Row
    {
        $valores = array_values($valores);
        $estilos = array_values($estilos);
        $celdas = [];

        foreach ($valores as $indice => $valor) {
            $estilo = $estilos[$indice] ?? null;
            $celdas[] = is_string($valor)
                ? new StringCell($valor, $estilo)
                : Cell::fromValue($valor, $estilo);
        }

        return new Row($celdas);
    }
}
