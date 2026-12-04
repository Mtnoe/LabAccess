<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/controller/GeneralController.php");
$generalController = new GeneralController();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Docentes</title>
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
</head>
<body style="background-color: #002b49; min-height: 100vh;" class="d-flex align-items-center justify-content-center">

<div class="card" style="width: 100%; max-width: 600px;">
    <div class="card-header text-center">
        <h4 class="mb-0">Registro de Docentes</h4>
    </div>
    <form id="formRegistroDocente">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="txtUsuario">No. Empleado (4 dígitos)</label>
                    <input type="text" class="form-control" id="txtUsuario" name="txtUsuario" maxlength="4" pattern="\d{4}" required>
                </div>
                <div class="col-md-6 form-group">
                    <label for="txtEmail">Correo Electrónico</label>
                    <input type="email" class="form-control" id="txtEmail" name="txtEmail" maxlength="100" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="txtContrasena">Contraseña</label>
                    <input type="password" class="form-control" id="txtContrasena" name="txtContrasena" maxlength="100" required>
                </div>
                <div class="col-md-6 form-group">
                    <label for="txtConfirmaContrasena">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="txtConfirmaContrasena" name="txtConfirmaContrasena" maxlength="100" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="txtNombre">Nombre</label>
                    <input type="text" class="form-control" id="txtNombre" name="txtNombre" maxlength="150" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="txtPrimerApellido">Primer Apellido</label>
                    <input type="text" class="form-control" id="txtPrimerApellido" name="txtPrimerApellido" maxlength="70" required>
                </div>
                <div class="col-md-4 form-group">
                    <label for="txtSegundoApellido">Segundo Apellido</label>
                    <input type="text" class="form-control" id="txtSegundoApellido" name="txtSegundoApellido" maxlength="70" required>
                </div>
            </div>

            <div class="form-group">
                <label for="cbCarrera">Carrera de Adscripción</label>
                <select class="form-control" id="cbCarrera" name="cbCarrera" required>
                    <option value="">Seleccione una carrera</option>
                    <!-- Carga aquí las opciones de carreras igual que en personalesMod.php -->
                    <?php
                        echo $generalController->obtenerCarreras()    
                    ?>

                </select>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="login.php" class="btn btn-secondary">Regresar al Login</a>
            <button type="submit" class="btn btn-primary" id="btnRegistrar">Registrarme</button>
        </div>
    </form>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script>
$('#txtUsuario').on('input', function () {
    this.value = this.value.replace(/\D/g, '').slice(0, 4);
});

$('#formRegistroDocente').on('submit', function (e) {
    e.preventDefault();

    if ($('#txtContrasena').val() !== $('#txtConfirmaContrasena').val()) {
        alert('Las contraseñas no coinciden.');
        return;
    }

    var datos = $(this).serialize() + '&operacion=registrarDocente';
    $('#btnRegistrar').prop('disabled', true).text('Registrando...');

    $.post('controller/usuarioController.php', datos, function (data) {
        alert(data.mensaje);
        if (data.resultado === 'success') {
            window.location.href = 'login.php';
        } else {
            $('#btnRegistrar').prop('disabled', false).text('Registrarme');
        }
    }, 'json').fail(function () {
        alert('Error al procesar la solicitud.');
        $('#btnRegistrar').prop('disabled', false).text('Registrarme');
    });
});
</script>
</body>
</html>