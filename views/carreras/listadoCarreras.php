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
        gridTabla('dtListadoCarreras', 0);
    });

    function modificarCarrera(info) {
        CargarPagina('main', 'views/carreras/carrerasDatos.php?carrera=' + info);
    }

    function relacionarCarrera(info) {
        CargarPagina('main', 'views/carreras/relacionarCarrera.php?carrera=' + info);
    }
</script>