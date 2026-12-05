<?php
include_once($_SERVER['DOCUMENT_ROOT']."/labAccessError/controller/ReporteController.php");

$ReporteController = new ReporteController();
$resultado = $ReporteController->reporteUsoLabPerLaboratorio($_GET["periodo"]);

$totalPracticas = 0;
$totalHoras = 0;
$totalAlumnos = 0;

$granTotalPracticas = 0;
$granTotalHoras = 0;
$granTotalAlumnos = 0;

$control = null;
?>
            <div class="row">
                <div class="col-md-12">
                    <button type="button" id="btnExportar" class=" btn btn-success" onclick="Exportar()">
                        <i class="fa fa-file"></i>&nbsp;Exportar a Excel </button>
                </div>
            </div>
            <div class="table-responsive">
                <table id="dtListadoReporte" class="table table-striped table-bordered small">
                    <thead>
                        <tr>
                            <th colspan="5">Periodo: <?php  echo $_GET["periodonombre"]; ?></th>
                        </tr>
                        <tr>
                            <th>Laboratorio</th>
                            <th>Carrera</th>
                            <th>Pr&aacute;cticas<br>Realizadas</th>
                            <th>Horas Pr&aacute;ctica</th>
                            <th>Estudiantes Atendidos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($resultado && $resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                                // Si cambia de laboratorio (y no es la primera fila), cierra el subtotal del laboratorio anterior
                                if ($control !== null && $row["id"] != $control) {
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td><strong>TOTAL</strong></td>
                                        <td><strong><?php echo $totalPracticas; ?></strong></td>
                                        <td><strong><?php echo $totalHoras; ?></strong></td>
                                        <td><strong><?php echo $totalAlumnos; ?></strong></td>
                                    </tr>
                                    <?php
                                    $totalPracticas = 0;
                                    $totalHoras = 0;
                                    $totalAlumnos = 0;
                                }

                                $control = $row["id"];

                                $practicas = (int)($row["totalPracticas"] ?? 0);
                                $horas     = (int)($row["tiempo"] ?? 0);
                                $alumnos   = (int)($row["cantAlumnos"] ?? 0);

                                $totalPracticas += $practicas;
                                $totalHoras     += $horas;
                                $totalAlumnos   += $alumnos;

                                $granTotalPracticas += $practicas;
                                $granTotalHoras     += $horas;
                                $granTotalAlumnos   += $alumnos;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["laboratorio"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row["carrera"] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo $practicas; ?></td>
                                    <td><?php echo $horas; ?></td>
                                    <td><?php echo $alumnos; ?></td>
                                </tr>
                                <?php
                            }

                            // Imprime el subtotal del último laboratorio
                            ?>
                            <tr>
                                <td></td>
                                <td><strong>TOTAL</strong></td>
                                <td><strong><?php echo $totalPracticas; ?></strong></td>
                                <td><strong><?php echo $totalHoras; ?></strong></td>
                                <td><strong><?php echo $totalAlumnos; ?></strong></td>
                            </tr>
                            <?php
                        } else {
                            ?>
                            <tr>
                                <td colspan="5" style="text-align: center">No existen datos para mostrar</td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td></td>
                                <td><strong>TOTAL:</strong></td>
                                <td><strong><?php echo $granTotalPracticas; ?></strong></td>
                                <td><strong><?php echo $granTotalHoras; ?></strong></td>
                                <td><strong><?php echo $granTotalAlumnos; ?></strong></td>
                            </tr>
                        </tfoot> 
                </table>
            </div>

<script>

    function Exportar(){
        var uri = 'data:application/vnd.ms-excel;base64,'
            , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
            , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
            , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }

        var table = 'dtListadoReporte';
        var name = 'Reporte Por Laboratorio';

        if (!table.nodeType) table = document.getElementById(table)
        var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }
        window.location.href = uri + base64(format(template, ctx))
    }
</script>