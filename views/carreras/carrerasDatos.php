<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/controller/AdmonController.php");
$AdmonController = new AdmonController();

$carreraId = 0;
$nombreVal = '';
$lcarreraVal = '';
$activoVal = '';

if (isset($_GET['carrera']) && $_GET['carrera'] !== '') {
    $carreraId = (int)base64_decode($_GET['carrera']);
    if ($carreraId > 0) {
        $carrera = $AdmonController->obtenerCarreraPorId($carreraId);
        if ($carrera) {
            $nombreVal = $carrera['nombre'] ?? '';
            $lcarreraVal = $carrera['lcarrera'] ?? '';
            $activoVal = (string)($carrera['activo'] ?? '1');
        }
    }
}
?>

<section class="container-fluid">
    <br>
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><?php echo ($carreraId > 0) ? 'Modificar Carrera' : 'Agregar Carrera'; ?></h4>
        </div>

        <form id="formCarrera" role="form">
            <div class="card-body">
                <input type="hidden" id="carreraId" name="carreraId" value="<?php echo base64_encode($carreraId); ?>">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="txtNombre">Nombre de la Carrera</label>
                            <input type="text" class="form-control" id="txtNombre" name="txtNombre"
                                   maxlength="150"
                                   value="<?php echo htmlspecialchars($nombreVal, ENT_QUOTES, 'UTF-8'); ?>"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="txtLcarrera">Clave / Letra</label>
                            <input type="text"
                                class="form-control"
                                id="txtLcarrera"
                                name="txtLcarrera"
                                maxlength="2"
                                pattern="[A-Za-z]{1,2}"
                                title="Solo se permiten hasta 2 letras"
                                value="<?php echo htmlspecialchars($lcarreraVal, ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="cbActivo">Estatus</label>
                            <select class="form-control" id="cbActivo" name="cbActivo" required>
                                <option value="">Seleccione un estatus</option>
                                <option value="1" <?php echo ($activoVal === '1') ? 'selected' : ''; ?>>Activo</option>
                                <option value="0" <?php echo ($activoVal === '0') ? 'selected' : ''; ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i>&nbsp;Guardar Cambios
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
        $('#formCarrera').on('submit', function (e) {
            e.preventDefault();

            var nombre = $.trim($('#txtNombre').val());
            var lcarrera = $.trim($('#txtLcarrera').val());
            var activo = $('#cbActivo').val();

            if (nombre === '' || lcarrera === '' || activo === '') {
                mostrarMensaje("Carreras", "error", "Todos los campos deben estar llenos para modificar el registro.");
                return;
            }
            var operacion = <?php echo ($carreraId > 0) ? "'modificarCarrera'" : "'insertarCarrera'"; ?>;
            var datos = $(this).serialize() + '&operacion=' + operacion;

            $.post("controller/AdmonController.php", datos, function (data) {
                if (data.resultado === 'success') {
                    mostrarMensaje("Carreras", data.resultado, data.mensaje);
                    CargarPagina('main', 'views/carreras/listadoCarreras.php');
                } else {
                    mostrarMensaje("Carreras", "error", data.mensaje || "Error al actualizar.");
                }
            }, 'json').fail(function () {
                mostrarMensaje("Carreras", "error", "Error de comunicación con el servidor.");
            });
        });
    });
    $('#txtLcarrera').on('input', function () {
    // Elimina todo lo que no sea letra (A-Z), pasa a mayúsculas y limita a 2 caracteres
    this.value = this.value.replace(/[^a-zA-Z]/g, '').toUpperCase().slice(0, 2);
});
</script>