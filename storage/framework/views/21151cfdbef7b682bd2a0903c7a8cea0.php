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
        <p>Generado el <?php echo e(now()->format('d/m/Y h:i A')); ?></p>
    </div>

    <div class="filters">
        <strong>Sucursal:</strong> <?php echo e($branchName); ?> &nbsp;|&nbsp;
        <strong>Periodo:</strong>
        <?php if($fechaInicio || $fechaFin): ?>
            <?php echo e($fechaInicio ? \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') : 'Inicio'); ?>

            al
            <?php echo e($fechaFin ? \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') : 'Actual'); ?>

        <?php else: ?>
            Todo el historial
        <?php endif; ?>
        <?php if($search): ?>
            &nbsp;|&nbsp; <strong>Búsqueda:</strong> "<?php echo e($search); ?>"
        <?php endif; ?>
        &nbsp;|&nbsp; <strong>Total de movimientos:</strong> <?php echo e($movements->count()); ?>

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
            <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $tipo = strtoupper($m->type);
                    $cls = match($tipo) {
                        'ENTRADA'    => 'entrada',
                        'SALIDA'     => 'salida',
                        'TRASPASO'   => 'traspaso',
                        'DEVOLUCION' => 'devolucion',
                        default      => 'ajuste',
                    };
                ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?php echo e($m->created_at?->format('d/m/Y')); ?></div>
                        <div class="muted"><?php echo e($m->created_at?->format('h:i A')); ?></div>
                    </td>
                    <td>
                        <div class="fw-bold"><?php echo e($m->product?->name ?? 'Producto eliminado'); ?></div>
                        <div class="muted">
                            <?php echo e($m->branch?->name ?? 'MATRIZ'); ?>

                            <?php if($m->destinationBranch): ?>
                                &rarr; <?php echo e($m->destinationBranch->name); ?>

                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge <?php echo e($cls); ?>"><?php echo e($tipo); ?></span>
                    </td>
                    <td class="text-center fw-bold"><?php echo e($m->quantity); ?></td>
                    <td class="text-center"><?php echo e($m->previous_stock); ?></td>
                    <td class="text-center fw-bold"><?php echo e($m->new_stock); ?></td>
                    <td><?php echo e($m->user?->name ?? $m->user?->username ?? 'Sistema'); ?></td>
                    <td>
                        <?php if($m->reference): ?>
                            <div class="fw-bold"><?php echo e($m->reference); ?></div>
                        <?php endif; ?>
                        <div class="muted"><?php echo e($m->notes); ?></div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 15px;">No hay movimientos registrados con los filtros seleccionados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Total de registros listados: <strong><?php echo e($movements->count()); ?></strong>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\PiesFelices\resources\views/inventory/movements_pdf.blade.php ENDPATH**/ ?>