<?php
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/config/ConfigBD.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/conexion.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/bitacoraLab.php");
// se cambiaron el nombre de las carpetas

class RegistroLabController
{
    function registrarUsoLaboratorio()
    {
        try {
            $claveDocente = trim($_POST["txtUsuario"] ?? '');

            // 1. Validar que no venga vacía
            if ($claveDocente === '') {
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Debe ingresar una clave docente.";
                print json_encode($obJson);
                return;
            }

            // 2. Verificar si la clave docente existe en la tabla usuarios
            $conexion = new conexion();
            $claveEscapada = addslashes($claveDocente);
            $conexion->query = "SELECT id FROM " . $conexion->nombreBD . ".usuarios WHERE usuario = '$claveEscapada' LIMIT 1";
            $resDocente = $conexion->consultarDatos();

            if (!$resDocente || $resDocente->num_rows === 0) {
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "La clave docente ingresada no existe. No se puede guardar el registro.";
                print json_encode($obJson);
                return;
            }

            // 3. Si existe, se guarda el registro normalmente
            $model = new bitacoraLab();
            $model->profesor = $claveDocente;
            $model->horaingreso = $_POST["cbHoraEntrada"];
            $model->horasalida = $_POST["cbHoraSalida"];
            $model->idcarrera = $_POST["cbCarrera"];
            $model->idmateria = $_POST["cbMateria"];
            $model->idaula = $_POST["cbLaboratorio"];
            $model->cantalumnos = $_POST["txtCantAlumnos"];
            $model->nombrepractica = $_POST["txtPractica"];

            $id = $model->InsertarRegistroLaboratorio();
            if ($id > 0):
                $obJson['resultado'] = "success";
                $obJson['mensaje'] = "Operaci&oacute;n realizada.";
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Error al generar el registro. Pongase en contacto con el administrador del Sistema.";
            endif;

            print json_encode($obJson);
        }
        catch (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud. Pongase en contacto con el administrador del Sistema.";
            print json_encode($obJson);
        }
    }
}

if(isset($_POST["operacion"])) {
    switch ($_POST["operacion"]) {
        case "registrarUsoLaboratorio":
            $Controller = new RegistroLabController();
            $Controller->registrarUsoLaboratorio();
            break;
    }
}