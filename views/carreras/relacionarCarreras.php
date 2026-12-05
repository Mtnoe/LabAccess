<?php
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/controller/AdmonController.php");
$AdmonController = new AdmonController();

$carreraId = isset($_GET['carrera']) ? (int)base64_decode($_GET['carrera']) : 0;
$carrera = ($carreraId > 0) ? $AdmonController->obtenerCarreraPorId($carreraId) : null;
$resPlanteles = $AdmonController->obtenerPlanteles();
$plantelesAsignados = ($carreraId > 0) ? $AdmonController->obtenerPlantelesPorCarrera($carreraId) : [];

$estaActiva = $carrera && ((int)($carrera['activo'] ?? 0) === 1);
?>

<section class="container-fluid">
    <br>
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Relacionar Carrera con Planteles</h4>
        </div>

        <form id="formRelacionCarrera">
            <div class="card-body">
                <input type="hidden" name="carreraId" value="<?php echo base64_encode($carreraId); ?>">

                <!-- Información de la carrera seleccionada -->
                <div class="callout callout-info mb-4">
                    <h5 class="mb-1">
                        <?php echo htmlspecialchars($carrera['nombre'] ?? 'Carrera no encontrada', ENT_QUOTES, 'UTF-8'); ?>
                    </h5>
                    <p class="mb-0">
                        <strong>Estatus:</strong>
                        <?php if ($estaActiva): ?>
                            <span class="badge badge-success">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-secondary">Inactivo</span>
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Lista de CheckBox por cada plantel -->
                <div class="form-group">
                    <label class="d-block mb-3">Seleccione los planteles donde se oferta esta carrera:</label>
                    <div class="row">
                        <?php
                        if ($resPlanteles && $resPlanteles->num_rows > 0) {
                            while ($p = $resPlanteles->fetch_assoc()) {
                                $pId = (int)$p['id'];
                                $checked = in_array($pId, $plantelesAsignados) ? 'checked' : '';
                                ?>
                                <div class="col-md-4 mb-2">
                                    <div class="custom-control custom-checkbox">
                                        <input class="custom-control-input"
                                               type="checkbox"
                                               id="plantel_<?php echo $pId; ?>"
                                               name="planteles[]"
                                               value="<?php echo $pId; ?>"
                                               <?php echo $checked; ?>>
                                        <label for="plantel_<?php echo $pId; ?>" class="custom-control-label">
                                            <?php echo htmlspecialchars($p['Plantel'], ENT_QUOTES, 'UTF-8'); ?>
                                        </label>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="col-12"><p class="text-muted">No hay planteles registrados.</p></div>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i>&nbsp;Guardar Relación
                </button>
                <button type="button" class="btn btn-danger"
                        onclick="CargarPagina('main', 'views/carreras/listadoCarreras.php');">
                    <i class="fa fa-arrow-left"></i>&nbsp;Regresar
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    $(function () {
        $('#formRelacionCarrera').on('submit', function (e) {
            e.preventDefault();

            var datos = $(this).serialize() + '&operacion=guardarRelacionCarreraPlantel';

            $.post("controller/AdmonController.php", datos, function (data) {
                if (data.resultado === 'success') {
                    mostrarMensaje("Carreras", data.resultado, data.mensaje);
                    CargarPagina('main', 'views/carreras/listadoCarreras.php');
                } else {
                    mostrarMensaje("Carreras", "error", data.mensaje || "Error al guardar la relación.");
                }
            }, 'json').fail(function () {
                mostrarMensaje("Carreras", "error", "Error de comunicación con el servidor.");
            });
        });
    });
</script>