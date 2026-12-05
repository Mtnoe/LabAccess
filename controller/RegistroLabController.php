<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/config/ConfigBD.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/model/conexion.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/labAccessError/model/bitacoraLab.php");

class RegistroLabController
{
    function registrarUsoLaboratorio()
    {
        header("Content-Type: application/json; charset=utf-8");

        try {
            // Se toma directamente de la sesión para que nadie pueda alterarla desde el formulario
            $claveDocente = trim($_SESSION["Usuario"] ?? '');

            if ($claveDocente === '') {
                $obJson['resultado'] = "error";
                $obJson['usuarioValido'] = false;
                $obJson['mensaje'] = "No hay un usuario logueado o la clave docente está vacía. No se puede guardar.";
                echo json_encode($obJson);
                return;
            }

            // Verifica que el usuario exista en la BD
            // NOTA: Si en tu phpMyAdmin la tabla se llama "usuarios" (en plural), cambia ".usuario" por ".usuarios"
            $conexion = new conexion();
            $claveEscapada = addslashes($claveDocente);
            $conexion->query = "SELECT id FROM " . $conexion->nombreBD . ".usuarios WHERE usuario = '$claveEscapada' LIMIT 1";              $resDocente = $conexion->consultarDatos();

            if (!$resDocente || $resDocente->num_rows === 0) {
                $obJson['resultado'] = "error";
                $obJson['usuarioValido'] = false;
                $obJson['mensaje'] = "La clave docente no existe en el sistema. No se puede guardar el registro.";
                echo json_encode($obJson);
                return;
            }

            $model = new bitacoraLab();
            $model->profesor = $claveDocente;
            $model->horaingreso = $_POST["cbHoraEntrada"] ?? '';
            $model->horasalida = $_POST["cbHoraSalida"] ?? '';
            $model->idcarrera = $_POST["cbCarrera"] ?? '';
            $model->idmateria = $_POST["cbMateria"] ?? '';
            $model->idaula = $_POST["cbLaboratorio"] ?? '';
            $model->cantalumnos = $_POST["txtCantAlumnos"] ?? '';
            $model->nombrepractica = $_POST["txtPractica"] ?? '';

            $id = $model->InsertarRegistroLaboratorio();

            if ($id > 0) {
                $obJson['resultado'] = "success";
                $obJson['usuarioValido'] = true;
                $obJson['mensaje'] = "Operación realizada.";
            } else {
                $obJson['resultado'] = "error";
                $obJson['usuarioValido'] = true;
                $obJson['mensaje'] = "Error al generar el registro. Póngase en contacto con el administrador del Sistema.";
            }

            echo json_encode($obJson);
        } catch (Exception $e) {
            $obJson['resultado'] = "error";
            $obJson['usuarioValido'] = true;
            $obJson['mensaje'] = "Error SQL: " . $e->getMessage();
            echo json_encode($obJson);
        }
    }
}

if (isset($_POST["operacion"])) {
    switch ($_POST["operacion"]) {
        case "registrarUsoLaboratorio":
            $Controller = new RegistroLabController();
            $Controller->registrarUsoLaboratorio();
            break;
    }
}
?>