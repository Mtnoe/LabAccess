<?php

include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/config/ConfigBD.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/conexion.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/periodos.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/materias.php");

class AdmonController{

    public $objPeriodo;
    public $objMateria;
    function insertarPeriodo(){
        try {
            $model = new periodos();
            $model->nombre = $_POST["cbPeriodo"];
            $model->anio = $_POST["cbAnio"];
            $id = $model->InsertarPeriodo();
            if ($id > 0):
                $obJson['resultado'] = "success";
                $obJson['mensaje'] = "Operaci&oacute;n realizada.";
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Error al generar el periodo";
            endif;
            print json_encode($obJson);
        }
        catch  (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud";
            print json_encode($obJson);
        }
    }

    function insertarMateria(){
        try {
            $model = new materias();
            $model->clave = $_POST["txtClaveMat"];
            $model->nombre = $_POST["txtNombreMat"];
            $model->idcarrera = $_POST["cbCarrera"];
            $model->activo = $_POST["cbActivo"];
            $id = $model->InsertarMateria();
            if ($id > 0):
                $obJson['resultado'] = "success";
                $obJson['mensaje'] = "Operaci&oacute;n realizada.";
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Error al generar la materia";
            endif;
            print json_encode($obJson);
        }
        catch  (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud";
            print json_encode($obJson);
        }
    }

function modificarPeriodo(){
    try {
        $model = new periodos();
        $model->nombre = $_POST["cbPeriodo"];
        $model->anio = (int)$_POST["cbAnio"];
        $model->id = (int)base64_decode($_POST["periodoId"]);
        $model->activo = (int)$_POST["cbActivo"];

        // Si se intenta dejar el periodo como CERRADO (0), verificar que exista otro ACTIVO (1)
        if ($model->activo === 0 && $model->id > 0) {
            $otrosAbiertos = $model->contarOtrosPeriodosAbiertos($model->id);
            if ($otrosAbiertos === 0) {
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Debe existir siempre un periodo abierto. No puedes cerrar este periodo si no hay otro periodo abierto.";
                print json_encode($obJson);
                return;
            }
        }

        $id = $model->ModificarPeriodos();
        if ($id > 0):
            $obJson['resultado'] = "success";
            $obJson['mensaje'] = "Operaci&oacute;n realizada.";
        else:
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al modificar el periodo";
        endif;
        print json_encode($obJson);
    }
    catch (Exception $e){
        $obJson['resultado'] = "error";
        $obJson['mensaje'] = "Error al procesar la solicitud";
        print json_encode($obJson);
    }
}

    function modificarMateria(){
        try {
            $model = new materias();
            $model->clave = $_POST["txtClaveMat"];
            $model->nombre = $_POST["txtNombreMat"];
            $model->idcarrera = $_POST["cbCarrera"];
            $model->activo = $_POST["cbActivo"];
            $model->id = base64_decode($_POST["materiaId"]);
            $id = $model->ModificarMateria();
            if ($id > 0):
                $obJson['resultado'] = "success";
                $obJson['mensaje'] = "Operaci&oacute;n realizada.";
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Error al generar la materia";
            endif;
            print json_encode($obJson);
        }
        catch  (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud";
            print json_encode($obJson);
        }
    }
    public function obtenerPeriodos(){
        try{
            $objPeriodos = new periodos();
            $data = $objPeriodos->consultarPeriodos();
            return $data;
        }
        catch (Exception $e){
            echo $e->getMessage();
        }
    }

    public function obtenerMaterias(){
        try{
            $obj = new materias();
            $data = $obj->consultarMaterias();
            return $data;
        }
        catch (Exception $e){
            echo $e->getMessage();
        }
    }

    public function obtenerPeriodoById($idPeriodo){
        try{
            $this->objPeriodo = new periodos();
            $this->objPeriodo->consultarPeriodoById($idPeriodo);
        }
        catch (Exception $e){
            echo $e->getMessage();
        }
    }

    public function obtenerMateriaById($idMateria){
        try{
            $this->objMateria = new materias();
            $this->objMateria->consultarMateriaById($idMateria);
        }
        catch (Exception $e){
            echo $e->getMessage();
        }
    }
    // funcion de obtener carreras
    function obtenerCarreras() {
    try {
        $conexion = new conexion();
        // Ajusta "carrera" si en tu BD la tabla se llama "carreras"
        $sql = "SELECT id, nombre, activo 
                FROM " . $conexion->nombreBD . ".carreras 
                ORDER BY nombre ASC";
        $conexion->query = $sql;
        return $conexion->consultarDatos();
    } catch (Exception $e) {
        return null;
    }
}
function obtenerCarreraPorId($id) {
        try {
            $conexion = new conexion();
            $id = (int)$id;
            $conexion->query = "SELECT id, nombre, lcarrera, activo 
                                FROM " . $conexion->nombreBD . ".carreras 
                                WHERE id = $id LIMIT 1";
            $res = $conexion->consultarDatos();
            if ($res && $res->num_rows > 0) {
                return $res->fetch_assoc();
            }
            return null;
        } catch (Exception $e) {
            return null;
        }
    }

    function modificarCarrera() {
        header("Content-Type: application/json; charset=utf-8");
        try {
            $id = isset($_POST["carreraId"]) ? (int)base64_decode($_POST["carreraId"]) : 0;
            $nombre = trim($_POST["txtNombre"] ?? '');
            $lcarrera = trim($_POST["txtLcarrera"] ?? '');
            $activo = $_POST["cbActivo"] ?? '';

            // Validación estricta: todos los datos deben existir
            if ($id <= 0 || $nombre === '' || $lcarrera === '' || ($activo !== '0' && $activo !== '1')) {
                echo json_encode([
                    'resultado' => 'error',
                    'mensaje' => 'Todos los campos son obligatorios para modificar la carrera.'
                ]);
                return;
            }

            $conexion = new conexion();
            $nombreSeguro = addslashes($nombre);
            $lcarreraSeguro = addslashes($lcarrera);
            $activoInt = (int)$activo;

            $conexion->query = "UPDATE " . $conexion->nombreBD . ".carreras 
                                SET nombre = '$nombreSeguro', lcarrera = '$lcarreraSeguro', activo = $activoInt 
                                WHERE id = $id";
            $filas = $conexion->realizarOperacion();

            if ($filas !== false) {
                echo json_encode([
                    'resultado' => 'success',
                    'mensaje' => 'Carrera actualizada correctamente.'
                ]);
            } else {
                echo json_encode([
                    'resultado' => 'error',
                    'mensaje' => 'No se pudo actualizar la carrera.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'resultado' => 'error',
                'mensaje' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ]);
        }
    }

    function obtenerPlanteles() {
        try {
            $conexion = new conexion();
            $conexion->query = "SELECT id, Plantel 
                                FROM " . $conexion->nombreBD . ".plantel 
                                ORDER BY Plantel ASC";
            return $conexion->consultarDatos();
        } catch (Exception $e) {
            return null;
        }
    }

    function obtenerPlantelesPorCarrera($carreraId) {
        $asignados = [];
        try {
            $conexion = new conexion();
            $carreraId = (int)$carreraId;
            $conexion->query = "SELECT idplantel 
                                FROM " . $conexion->nombreBD . ".plantelcarrera 
                                WHERE idcarrera = $carreraId";
            $res = $conexion->consultarDatos();
            if ($res && $res->num_rows > 0) {
                while ($row = $res->fetch_assoc()) {
                    $asignados[] = (int)$row['idplantel'];
                }
            }
        } catch (Exception $e) {
            return [];
        }
        return $asignados;
    }

    function guardarRelacionCarreraPlantel() {
        header("Content-Type: application/json; charset=utf-8");
        try {
            $carreraId = isset($_POST["carreraId"]) ? (int)base64_decode($_POST["carreraId"]) : 0;
            $planteles = isset($_POST["planteles"]) && is_array($_POST["planteles"]) ? $_POST["planteles"] : [];

            if ($carreraId <= 0) {
                echo json_encode([
                    'resultado' => 'error',
                    'mensaje' => 'Carrera inválida.'
                ]);
                return;
            }

            $conexion = new conexion();

            $conexion->query = "DELETE FROM " . $conexion->nombreBD . ".plantelcarrera 
                                WHERE idcarrera = $carreraId";
            $conexion->realizarOperacion();

            foreach ($planteles as $plantelId) {
                $pId = (int)$plantelId;
                if ($pId > 0) {
                    $conexion->query = "INSERT INTO " . $conexion->nombreBD . ".plantelcarrera (idcarrera, idplantel) 
                                        VALUES ($carreraId, $pId)";
                    $conexion->realizarOperacion();
                }
            }

            echo json_encode([
                'resultado' => 'success',
                'mensaje' => 'Relación de planteles actualizada correctamente.'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'resultado' => 'error',
                'mensaje' => 'Error al guardar la relación: ' . $e->getMessage()
            ]);
        }
    }
function insertarCarrera() {
        header("Content-Type: application/json; charset=utf-8");
        try {
            $nombre = trim($_POST["txtNombre"] ?? '');
            $lcarrera = trim($_POST["txtLcarrera"] ?? '');
            $activo = $_POST["cbActivo"] ?? '';

            if ($nombre === '' || $lcarrera === '' || ($activo !== '0' && $activo !== '1')) {
                echo json_encode([
                    'resultado' => 'error',
                    'mensaje' => 'Todos los campos son obligatorios para agregar la carrera.'
                ]);
                return;
            }

            $conexion = new conexion();
            $nombreSeguro = addslashes($nombre);
            $lcarreraSeguro = addslashes($lcarrera);
            $activoInt = (int)$activo;

            $conexion->query = "INSERT INTO " . $conexion->nombreBD . ".carreras (nombre, lcarrera, activo) 
                                VALUES ('$nombreSeguro', '$lcarreraSeguro', $activoInt)";
            $filas = $conexion->realizarOperacion();

            if ($filas !== false) {
                echo json_encode([
                    'resultado' => 'success',
                    'mensaje' => 'Carrera agregada correctamente.'
                ]);
            } else {
                echo json_encode([
                    'resultado' => 'error',
                    'mensaje' => 'No se pudo agregar la carrera.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'resultado' => 'error',
                'mensaje' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ]);
        }
    }
}

if (isset($_POST["operacion"])) {
    switch ($_POST["operacion"]) {
        case "registrarPeriodo":
            $Controller = new AdmonController();
            if (base64_decode($_POST["periodoId"]) > 0) {
                $Controller->modificarPeriodo();
            } else {
                $Controller->insertarPeriodo();
            }
            break;
        case "registrarMateria":
            $Controller = new AdmonController();
            if (base64_decode($_POST["materiaId"]) > 0) {
                $Controller->modificarMateria();
            } else {
                $Controller->insertarMateria();
            }
            break;
        case "modificarCarrera":
            $Controller = new AdmonController();
            $Controller->modificarCarrera();
            break;
        case "guardarRelacionCarreraPlantel":
            $Controller = new AdmonController();
            $Controller->guardarRelacionCarreraPlantel();
            break;
        case "insertarCarrera":
            $Controller = new AdmonController();
            $Controller->insertarCarrera();
            break;
        case "modificarCarrera":
            $Controller = new AdmonController();
            $Controller->modificarCarrera();
            break;
    }
}
