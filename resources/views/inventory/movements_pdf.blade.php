<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos de Inventario</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #0d6efd; padding-bottom: 8px; }
        .header h2 { margin: 0; font-size: 16px; color: #0d6efd; }
        .header p { margin: 3px 0 0; font-size: 10px; color: #555; }
        .filters { background: #f8f9fa; padding: 6px 10px; border-radius: 4px; margin-bottom: 10px; font-size: 9.5px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0d6efd; color: #fff; text-align: left; padding: 6px; font-size: 9px; text-transform: uppercase; }
        td { border-bottom: 1px solid #ddd; padding: 5px 6px; vertical-align: top; }
        tr:nth-child(even) td { background: #fafafa; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .muted { color: #666; font-size: 8.5px; }
        .badge { padding: 2px 6px; border-radius: 8px; font-size: 8px; font-weight: bold; }
        .entrada { background: #d1e7dd; color: #0f5132; }
        .salida { background: #f8d7da; color: #842029; }
        .traspaso { background: #cfe2ff; color: #084298; }
        .devolucion { background: #cff4fc; color: #055160; }
        .ajuste { background: #fff3cd; color: #664d03; }
        .footer { margin-top: 10px; text-align: right; font-size: 9px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REPORTE DE MOVIMIENTOS DE INVENTARIO (KÁRDEX)</h2>
        <p>Generado el {{ now()->format('d/m/Y h:i A') }}</p>
    </div>

    <div class="filters">
        <strong>Sucursal:</strong> {{ $branchName }} &nbsp;|&nbsp;
        <strong>Periodo:</strong>
        @if($fechaInicio || $fechaFin)
            {{ $fechaInicio ? \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') : 'Inicio' }}
            al
            {{ $fechaFin ? \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') : 'Actual' }}
        @else
            Todo el historial
        @endif
        @if($search)
            &nbsp;|&nbsp; <strong>Búsqueda:</strong> "{{ $search }}"
        @endif
        &nbsp;|&nbsp; <strong>Total de movimientos:</strong> {{ $movements->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 11%;">Fecha / Hora</th>
                <th style="width: 24%;">Producto / Sucursal</th>
                <th style="width: 10%;" class="text-center">Tipo</th>
                <th style="width: 7%;" class="text-center">Cant.</th>
                <th style="width: 7%;" class="text-center">Ant.</th>
                <th style="width: 7%;" class="text-center">Nuevo</th>
                <th style="width: 14%;">Responsable</th>
                <th style="width: 20%;">Referencia / Motivo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $m)
                @php
                    $tipo = strtoupper($m->type);
                    $cls = match($tipo) {
                        'ENTRADA'    => 'entrada',
                        'SALIDA'     => 'salida',
                        'TRASPASO'   => 'traspaso',
                        'DEVOLUCION' => 'devolucion',
                        default      => 'ajuste',
                    };
                @endphp
                <tr>
                    <td>
                        <div class="fw-bold">{{ $m->created_at?->format('d/m/Y') }}</div>
                        <div class="muted">{{ $m->created_at?->format('h:i A') }}</div>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $m->product?->name ?? 'Producto eliminado' }}</div>
                        <div class="muted">
                            {{ $m->branch?->name ?? 'MATRIZ' }}
                            @if($m->destinationBranch)
                                &rarr; {{ $m->destinationBranch->name }}
                            @endif
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $cls }}">{{ $tipo }}</span>
                    </td>
                    <td class="text-center fw-bold">{{ $m->quantity }}</td>
                    <td class="text-center">{{ $m->previous_stock }}</td>
                    <td class="text-center fw-bold">{{ $m->new_stock }}</td>
                    <td>{{ $m->user?->name ?? $m->user?->username ?? 'Sistema' }}</td>
                    <td>
                        @if($m->reference)
                            <div class="fw-bold">{{ $m->reference }}</div>
                        @endif
                        <div class="muted">{{ $m->notes }}</div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px;">No hay movimientos registrados con los filtros seleccionados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total de registros listados: <strong>{{ $movements->count() }}</strong>
    </div>
</body>
</html>