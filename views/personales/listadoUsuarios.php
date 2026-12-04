<?php
session_start();

if (!isset($_SESSION["usuarioId"]) || ($_SESSION["usuarioPerfil"] ?? null) != 1){
    http_response_code(403);
    exit("Acceso denegado.");
}

include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/controller/usuarioController.php");


// $perfilid = $_SESSION["usuarioPerfil"];
// $usuarioId = $_SESSION["usuarioId"];
// //$tipoSesion = 2;
//if($perfilid==4){$tipoSesion=1;}

$UsuarioController = new usuarioController();
$resultado = $UsuarioController->consultarTodosUsuarios();

?>
<link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">
<section class="container-fluid">
    <br>
    <div class="card">
        <h4 class="card-header">
            <div class="row">
                <div class="col-sm-6" >
                    <div class="card-header">Listado de Usuarios</div>
                </div>
                <div class="col-sm-6 text-right" >
                    <a href="#" class="btn btn-primary"
                        onclick="CargarPagina('main','views/personales/personalesMod.php')">
                        <i class="fa fa-plus"></i>&nbsp;Agregar
                    </a>
                </div>
            </div>
        </h4>
        <div class="card-body">
            <div class="row mb-3 justify-content-end">
                <div class="col-auto">
                    <label for="filtroUsuario" class="mb-1">No. Empleado</label>
                    <div style="width: 280px;">
                        <select id="filtroUsuario" class="form-control select2" style="width: 100%;">
                            <option value="">Todos los empleados</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="dtListadoUsuarios" class="table table-striped table-bordered small">
                    <thead>
                    <tr>
                        <th>No. Empleado</th>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if($resultado->num_rows >0) {
                        while ($row = $resultado->fetch_assoc()) {
                            ?>
                            <tr>
                                <td><?php echo $row["usuario"]; ?></td>
                                <td><?php echo $row["nombreCompleto"]; ?></td>
                                <td>
                                    <div class="btn-group-vertical">
                                        <button type="button" class="btn btn-outline-success"
                                                onclick="visualizarUsuario('<?php echo base64_encode($row["usuarioid"]); ?>')">
                                            <i class="fa fa-user-edit"></i>&nbsp;Modificar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    else{
                        ?>
                        <tr>
                            <td colspan="3" style="text-align: center"><h1>No Existen Usuarios Para Mostrar</h1></td>
                        </tr>
                        <?php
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
        // 1. Oculta el buscador "Buscar:" de DataTables sin usar <style>
        $('#dtListadoUsuarios').on('init.dt', function () {
            $('#dtListadoUsuarios_filter').hide();
        });

        // 2. Inicializa la tabla
        gridTabla('dtListadoUsuarios', 0);

        // 3. Llena el select automáticamente con la columna 0 (No. Empleado)
        var tabla = $('#dtListadoUsuarios').DataTable();
        var selectUsuario = $('#filtroUsuario');

        tabla.column(0).data().unique().sort().each(function (valor) {
            if (valor) {
                selectUsuario.append('<option value="' + valor + '">' + valor + '</option>');
            }
        });

        // 4. Activa Select2
        selectUsuario.select2({
            placeholder: "Seleccione un No. Empleado",
            allowClear: true,
            width: '100%'
        });

        // 5. Filtra la columna 0 (No. Empleado) al elegir una opción
        selectUsuario.on('change', function () {
            var val = $.fn.dataTable.util.escapeRegex($(this).val());
            tabla.column(0)
                 .search(val ? '^' + val + '$' : '', true, false)
                 .draw();
        });
    });

    function visualizarUsuario(info) {
        CargarPagina('main', 'views/personales/personalesMod.php?usuario=' + info);
    }
</script>   