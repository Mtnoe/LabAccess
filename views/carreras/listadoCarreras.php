<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/controller/AdmonController.php");

$AdmonController = new AdmonController();
$resultado = $AdmonController->obtenerCarreras();
?>

<link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">

<section class="container-fluid">
    <br>
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h4 class="mb-0">Listado de Carreras</h4>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="#" class="btn btn-primary"
                       onclick="CargarPagina('main', 'views/carreras/carrerasDatos.php'); return false;">
                        <i class="fa fa-plus"></i>&nbsp;Agregar
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-3 justify-content-end">
                <div class="col-auto">
                    <label for="filtroCarrera" class="mb-1">Carrera</label>
                    <div style="width: 280px;">
                        <select id="filtroCarrera" class="form-control select2" style="width: 100%;">
                            <option value="">Todas las carreras</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="dtListadoCarreras" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>Nombre de la Carrera</th>
                            <th>Activo</th>
                            <th>Operaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                                $estaActivo = (
                                    (int)($row["activo"] ?? 0) === 1 ||
                                    strtoupper((string)($row["activo"] ?? '')) === 'ACTIVO' ||
                                    strtoupper((string)($row["activo"] ?? '')) === 'SI'
                                );
                                $idCodificado = base64_encode($row["id"]);
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["nombre"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php if ($estaActivo): ?>
                                            <span class="badge badge-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-success btn-sm mr-1"
                                                onclick="modificarCarrera('<?php echo $idCodificado; ?>')">
                                            <i class="fa fa-edit"></i>&nbsp;Modificar
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                onclick="relacionarCarrera('<?php echo $idCodificado; ?>')">
                                            <i class="fa fa-link"></i>&nbsp;Relacionar Carrera
                                        </button>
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
    </div>
</section>

<script src="plugins/datatables/jquery.dataTables.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<script>
    $(function () {
        // 1. Oculta el buscador "Search:" de DataTables sin usar <style>
        $('#dtListadoCarreras').on('init.dt', function () {
            $('#dtListadoCarreras_filter').hide();
        });

        // 2. Inicializa la tabla
        gridTabla('dtListadoCarreras', 0);

        // 3. Llena el select automáticamente con la columna 0 (Nombre de la Carrera)
        var tabla = $('#dtListadoCarreras').DataTable();
        var selectCarrera = $('#filtroCarrera');

        tabla.column(0).data().unique().sort().each(function (valor) {
            if (valor) {
                selectCarrera.append('<option value="' + valor + '">' + valor + '</option>');
            }
        });

        // 4. Activa Select2 para filtrar mientras escribes
        selectCarrera.select2({
            placeholder: "Seleccione una carrera",
            allowClear: true,
            width: '100%'
        });

        // 5. Filtra la columna 0 (Nombre de la Carrera) al elegir una opción
        selectCarrera.on('change', function () {
            var val = $.fn.dataTable.util.escapeRegex($(this).val());
            tabla.column(0)
                 .search(val ? '^' + val + '$' : '', true, false)
                 .draw();
        });
    });

    function modificarCarrera(info) {
        CargarPagina('main', 'views/carreras/carrerasDatos.php?carrera=' + info);
    }

    function relacionarCarrera(info) {
        CargarPagina('main', 'views/carreras/relacionarCarreras.php?carrera=' + info);
    }
</script>