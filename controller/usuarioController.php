<?php

include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/config/ConfigBD.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/conexion.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/usuario.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/DatosUsuario.php");
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/model/perfil.php");
require_once $_SERVER['DOCUMENT_ROOT'] . "/labAccessError/resources/PHPMailer-master/class.phpmailer.php";
require_once $_SERVER['DOCUMENT_ROOT'] . "/labAccessError/resources/PHPMailer-master/class.smtp.php";

class usuarioController{

    public $objUsuario;
    public $objDatosUsuario;

    function insertarUsuario()
{
    try {

        // Verificar que los datos hayan sido enviados
        $campos = [
            "txtUsuario",
            "txtContrasena",
            "txtConfirmaContrasena",
            "txtNombre",
            "txtPrimerApellido",
            "txtSegundoApellido",
            "txtEmail",
            "cbCarrera"
        ];

        foreach ($campos as $campo) {
            if (!isset($_POST[$campo])) {
                throw new Exception("Falta el campo: " . $campo);
            }
        }

        // Obtener los datos del formulario
        $usuario = trim($_POST["txtUsuario"]);
        $contrasena = $_POST["txtContrasena"];
        $confirmarContrasena = $_POST["txtConfirmaContrasena"];

        $nombre = trim($_POST["txtNombre"]);
        $primerApellido = trim($_POST["txtPrimerApellido"]);
        $segundoApellido = trim($_POST["txtSegundoApellido"]);

        $correo = trim($_POST["txtEmail"]);
        $carrera = $_POST["cbCarrera"];

        // Validar campos vacíos
        if (
            $usuario === "" ||
            $contrasena === "" ||
            $nombre === "" ||
            $primerApellido === "" ||
            $correo === "" ||
            $carrera === ""
        ) {
            throw new Exception("Todos los campos obligatorios deben llenarse.");
        }

        // Validar contraseñas
        if ($contrasena !== $confirmarContrasena) {
            throw new Exception("Las contraseñas no coinciden.");
        }

        // Validar correo
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo electrónico no es válido.");
        }

        // Validar carrera
        if (!filter_var($carrera, FILTER_VALIDATE_INT)) {
            throw new Exception("La carrera seleccionada no es válida.");
        }

        // Crear usuario
        $modelUsuario = new usuario();

        $modelUsuario->usuario = $usuario;
        $modelUsuario->contrasena = $contrasena;
        $modelUsuario->idperfil = 3;

        $idUsuario = $modelUsuario->InsertarUsuario();

        // Verificar inserción
        if (!$idUsuario || $idUsuario <= 0) {
            throw new Exception("No fue posible crear el usuario.");
        }

        // Insertar datos personales
        $modelDatosUsuario = new DatosUsuario();

        $modelDatosUsuario->usuarioid = $idUsuario;
        $modelDatosUsuario->nombre = $nombre;
        $modelDatosUsuario->primerapellido = $primerApellido;
        $modelDatosUsuario->segundoapellido = $segundoApellido;
        $modelDatosUsuario->plantelid = 2;
        $modelDatosUsuario->carreraid = $carrera;
        $modelDatosUsuario->correopersonal = $correo;

        $idDatosUsuario = $modelDatosUsuario->InsertarDatosUsuario();

        if (!$idDatosUsuario || $idDatosUsuario <= 0) {
            throw new Exception("El usuario fue creado, pero no se pudieron insertar sus datos personales.");
        }

        // Respuesta exitosa
        $obJson = [
            "resultado" => "success",
            "mensaje" => "Operación realizada correctamente."
        ];

    } catch (Throwable $e) {

        // Guardar el error real en el log
        error_log("Error insertarUsuario: " . $e->getMessage());

        // Respuesta al usuario
        $obJson = [
            "resultado" => "error",
            "mensaje" => $e->getMessage()
        ];
    }

    // Enviar respuesta JSON
    header("Content-Type: application/json; charset=utf-8");

    echo json_encode($obJson, JSON_UNESCAPED_UNICODE);
}
    // function insertarUsuario(){
    //     try {
    //         if($_POST["txtContrasena"]==$_POST["txtConfirmaContrasena"]) {
    //             $modelUsuario = new usuario();
    //             $modelUsuario->usuario = $_POST["txtUsuario"];
    //             $modelUsuario->contrasena = $_POST["txtContrasena"];
    //             $modelUsuario->idperfil = 3;
    //             $idUsuario = $modelUsuario->InsertarUsuario();
    //             if ($idUsuario > 0):
    //                 $modelDatosUsuario = new DatosUsuario();
    //                 $modelDatosUsuario->usuarioid = $idUsuario;
    //                 $modelDatosUsuario->nombre = $_POST["txtNombre"];
    //                 $modelDatosUsuario->primerapellido = $_POST["txtPrimerApellido"];
    //                 $modelDatosUsuario->segundoapellido = $_POST["txtSegundoApellido"];
    //                 $modelDatosUsuario->plantelid = 2;
    //                 $modelDatosUsuario->carreraid = $_POST["cbCarrera"];
    //                 $modelDatosUsuario->correopersonal = $_POST["txtEmail"];
    //                 $idDatosUsuario = $modelDatosUsuario->InsertarDatosUsuario();
    //                 if($idDatosUsuario>0):
    //                     $obJson['resultado'] = "success";
    //                     $obJson['mensaje'] = "Operaci&oacute;n realizada.";
    //                 else:
    //                     $obJson['resultado'] = "error";
    //                     $obJson['mensaje'] = "Usuario generado  sin datos personales.";
    //                 endif;
    //             else:
    //                 $obJson['resultado'] = "error";
    //                 $obJson['mensaje'] = "Error al generar el usuario";
    //             endif;
    //         }else{
    //             $obJson['resultado'] = "error";
    //             $obJson['mensaje'] = "Contrase&ntilde;as diferentes, favor de escribir la misma en el espacio correspondiente";
    //         }
    //         print json_encode($obJson);
    //     }
    //     catch  (Exception $e){
    //         $obJson['resultado'] = "error";
    //         $obJson['mensaje'] = "Error al procesar la solicitud";
    //         print json_encode($obJson);
    //     }
    // }

    function modificarUsuario(){
        try {
            $modelUsuario = new usuario();
            $modelUsuario->contrasena = $_POST["txtContrasena"];
            $modelUsuario->id = base64_decode($_POST["usuarioId"]);
            $resultado1 = $modelUsuario->ModificarUsuario();

            $modelDatos = new DatosUsuario();
            $modelDatos->usuarioid = $modelUsuario->id;
            $modelDatos->nombre = $_POST["txtNombre"];
            $modelDatos->primerapellido = $_POST["txtPrimerApellido"];
            $modelDatos->segundoapellido = $_POST["txtSegundoApellido"];
            $modelDatos->carreraid = $_POST["cbCarrera"];
            $modelDatos->correopersonal = $_POST["txtEmail"];

            $resultado2 = $modelDatos->ModificarDatosUsuario();
            if ($resultado1 > 0 || $resultado2 > 0):
                $obJson['resultado'] = "success";
                $obJson['mensaje'] = "Operaci&oacute;n realizada.";
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "No se realizaron modificaciones";
            endif;
            print json_encode($obJson);
        }
        catch  (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud";
            print json_encode($obJson);
        }
    }

    function modificarEstatusUsuario(){
        try {
            $modelUsuario = new usuario();
            $modelUsuario->id = base64_decode($_POST["usuarioId"]);
            $modelUsuario->activo = $_POST["estado"];
            $resultado = $modelUsuario->ModificarEstatusUsuario();
            if ($resultado > 0):
                if($modelUsuario->activo==0):
                    $obJson['resultado'] = "success";
                    $obJson['mensaje'] = "Usuario Deshabilitado.";
                else:
                    $obJson['resultado'] = "success";
                    $obJson['mensaje'] = "Usuario Habilitado.";
                    endif;
            else:
                $obJson['resultado'] = "error";
                $obJson['mensaje'] = "Error al modificar al usuario";
            endif;
            print json_encode($obJson);
        }
        catch  (Exception $e){
            $obJson['resultado'] = "error";
            $obJson['mensaje'] = "Error al procesar la solicitud";
            print json_encode($obJson);
        }
    }
    
    function consultarDatosUsuario($usuarioId){
        try {
            $this->objUsuario = new usuario();
            $this->objUsuario->consultarUsuarioById($usuarioId);

            $this->objDatosUsuario = new DatosUsuario();
            $this->objDatosUsuario->consultarDatosPersonalesByIdUsuario($usuarioId);
        } catch (Exception $e) {

        }
    }

function consultarTodosUsuarios(){
        try {
            $objDatosUsuario = new DatosUsuario();
            return $objDatosUsuario->consultarUsuarios();
        } catch (Exception $e) {
            return null;
        }
    }

    function registrarDocente() {
        header("Content-Type: application/json; charset=utf-8");
        try {
            $usuario = trim($_POST["txtUsuario"] ?? '');
            $contrasena = $_POST["txtContrasena"] ?? '';
            $correo = trim($_POST["txtEmail"] ?? '');

            if ($usuario === '' || $contrasena === '' || $correo === '') {
                echo json_encode(['resultado' => 'error', 'mensaje' => 'Todos los campos obligatorios deben llenarse.']);
                return;
            }

            // 1. Insertar usuario forzando el rol de DOCENTE
            $modelUsuario = new usuario();
            $modelUsuario->usuario = $usuario;
            $modelUsuario->contrasena = $contrasena;
            $modelUsuario->idperfil = 3;

            $usuarioId = $modelUsuario->InsertarUsuario();

            if (!$usuarioId || $usuarioId <= 0) {
                echo json_encode(['resultado' => 'error', 'mensaje' => 'No se pudo registrar el usuario (puede que ya exista).']);
                return;
            }

            // 2. Insertar datos personales
            $modelDatos = new DatosUsuario();
            $modelDatos->usuarioid = $usuarioId;
            $modelDatos->nombre = trim($_POST["txtNombre"] ?? '');
            $modelDatos->primerapellido = trim($_POST["txtPrimerApellido"] ?? '');
            $modelDatos->segundoapellido = trim($_POST["txtSegundoApellido"] ?? '');
            $modelDatos->carreraid = (int)($_POST["cbCarrera"] ?? 0);
            $modelDatos->correopersonal = $correo;
            $modelDatos->plantelid = 2;

            $modelDatos->InsertarDatosUsuario();

            // 3. Enviar correo con Usuario y Contraseña
            $enviado = $this->enviarCorreoCredenciales($correo, $modelDatos->nombre, $usuario, $contrasena);

            if ($enviado) {
                echo json_encode([
                    'resultado' => 'success',
                    'mensaje' => 'Registro exitoso. Se enviaron tu usuario y contraseña a ' . $correo
                ]);
            } else {
                echo json_encode([
                    'resultado' => 'success',
                    'mensaje' => 'Registro exitoso, pero no se pudo enviar el correo. Verifica la configuración SMTP.'
                ]);
            }
        } catch (Exception $e) {
            echo json_encode(['resultado' => 'error', 'mensaje' => 'Error al registrar: ' . $e->getMessage()]);
        }
    }

    function enviarCorreoCredenciales($correoDestino, $nombre, $usuario, $contrasena) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'noemartinezjr2424@gmail.com';
            $mail->Password   = 'ezqmdfvmvdoozjlh'; // Sin espacios
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            $mail->setFrom('noemartinezjr2424@gmail.com', 'Sistema de Laboratorios ITESI');
            $mail->addAddress($correoDestino, $nombre);

            $mail->isHTML(true);
            $mail->Subject = 'Datos de acceso - Sistema de Laboratorios';
            $mail->Body    = "
                <h3>Bienvenido(a), " . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . "</h3>
                <p>Tu cuenta de <strong>Docente</strong> ha sido registrada correctamente.</p>
                <p><strong>Usuario:</strong> " . htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') . "<br>
                <strong>Contraseña:</strong> " . htmlspecialchars($contrasena, ENT_QUOTES, 'UTF-8') . "</p>
            ";

            $mail->send();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

} // <-- Aquí es donde se cierra la clase usuarioController

if (isset($_POST["operacion"])) {
    $obj = new usuarioController();
    switch ($_POST["operacion"]) {
        case "registrarUsuario":
            $obj->insertarUsuario();
            break;
        case "modificarUsuario":
            $obj->modificarUsuario();
            break;
        case "cerrarUsuario":
            $obj->modificarEstatusUsuario();
            break;
        case "registrarDocente":
            $obj->registrarDocente();
            break;
    }
}
?>

