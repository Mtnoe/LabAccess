<?php
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/config/ConfigBD.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/conexion.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/aulas.php");

$aula = new aulas();
$plantelId = isset($_GET['plantel']) ? (int)$_GET['plantel'] : 0;

// Consulta los laboratorios por plantel
$resultado = $aula->consultarLaboratoriosByPlantel($plantelId);

// Planteles para el filtro
$conexionPorPlanteles = new conexion();
$conexionPorPlanteles->query = "SELECT id, Plantel FROM " . $conexionPorPlanteles->nombreBD . ".plantel ORDER BY Plantel ASC";
$resPlanteles = $conexionPorPlanteles->consultarDatos();
?>

<link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h4 class="mb-0">Laboratorios</h4>
            </div>
            <div class="col-md-6 text-right">
                <label for="cbPlantel" class="mr-2 mb-0">Plantel:</label>
                <div class="d-inline-block text-left" style="width: 260px;">
                    <select name="cbPlantel" id="cbPlantel" class="form-control select2" style="width: 100%;"
                            onchange="filtrarPorPlantel(this.value)">
                        <option value="0" <?php echo ($plantelId === 0) ? 'selected' : ''; ?>>Todos los planteles</option>
                        <?php
                        if ($resPlanteles && $resPlanteles->num_rows > 0) {
                            while ($p = $resPlanteles->fetch_assoc()) {
                                $sel = ((int)$p['id'] === $plantelId) ? 'selected' : '';
                                echo '<option value="' . (int)$p['id'] . '" ' . $sel . '>' . htmlspecialchars($p['Plantel'], ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3 justify-content-end">
            <div class="col-auto">
                <label for="filtroLaboratorio" class="mb-1">Laboratorio</label>
                <div style="width: 280px;">
                    <select id="filtroLaboratorio" class="form-control select2" style="width: 100%;">
                        <option value="">Todos los laboratorios</option>
                    </select>
                </div>
            </div>
        </div>
        <table id="dtlistaLabs" class="table table-bordered table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>Nombre del Laboratorio</th>
                    <th>Nombre del Edificio</th>
                    <th>Activo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($resultado && $resultado->num_rows > 0) {
                    while ($row = $resultado->fetch_assoc()) {
                        $estaActivo = ((int)($row["activo"] ?? 0) === 1);
                        $nombreLab = $row["nombre"] ?? '';
                        $nombreEdif = !empty($row["edificionombre"])
                            ? $row["edificionombre"]
                            : ("Edificio #" . ($row["edificioid"] ?? ''));
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($nombreLab, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($nombreEdif, ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php if ($estaActivo): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactivo</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="plugins/datatables/jquery.dataTables.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<script>
    $(function () {
        // 1. Oculta el buscador "Buscar:" de DataTables sin usar <style>
        $('#dtlistaLabs').on('init.dt', function () {
            $('#dtlistaLabs_filter').hide();
        });

        // 2. Inicializa la tabla
        gridTabla('dtlistaLabs', 0);

        // 3. Activa Select2 en Plantel
        $('#cbPlantel').select2({
            placeholder: "Todos los planteles",
            width: '100%'
        });

        // 4. Llena el selector con los laboratorios del plantel actual (columna 0)
        var tabla = $('#dtlistaLabs').DataTable();
        var selectLab = $('#filtroLaboratorio');

        tabla.column(0).data().unique().sort().each(function (valor) {
            if (valor) {
                selectLab.append('<option value="' + valor + '">' + valor + '</option>');
            }
        });

        // 5. Activa Select2 en el filtro de Laboratorio
        selectLab.select2({
            placeholder: "Seleccione un laboratorio",
            allowClear: true,
            width: '100%'
        });

        // 6. Filtra la columna 0 (Nombre del Laboratorio) al elegir una opción
        selectLab.on('change', function () {
            var val = $.fn.dataTable.util.escapeRegex($(this).val());
            tabla.column(0)
                 .search(val ? '^' + val + '$' : '', true, false)
                 .draw();
        });
    });

    function filtrarPorPlantel(plantelId) {
        CargarPagina('main', 'views/aulas/aulaLabs.php?plantel=' + encodeURIComponent(plantelId));
    }
</script>