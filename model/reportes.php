<?php
class reportes{

    private $conexion;
    function __construct()
    {
        $this->conexion = new conexion();
    }
// hacia falta hacer las consultas para los reportes, se agregaron las funciones consultarUsoLabPerCarrera y consultarUsoLabPerLaboratorio
    function consultarUsoLabPerCarrera($periodoId){
        try{
            $this->conexion->query = "
                SELECT c.nombre, COUNT(*) as usoLab, SUM(horasalida - horaingreso) as usoHoras, SUM(cantalumnos) as usoAlumnos
                FROM ".$this->conexion->nombreBD.".bitacoralab b
                JOIN ".$this->conexion->nombreBD.".carreras c ON b.idcarrera = c.id
                WHERE b.idperiodo = $periodoId
                GROUP BY c.id, c.nombre";
            return $this->conexion->consultarDatos();
        }
        catch (Exception $x)
        {
            throw $x;
        }
    }

function consultarUsoLabPerLaboratorio($periodoId){
        try{
            $periodoId = (int)$periodoId;
            $this->conexion->query = "
                SELECT 
                    a.id AS id,
                    a.nombre AS laboratorio,
                    c.nombre AS carrera,
                    COUNT(*) AS totalPracticas,
                    COALESCE(SUM(b.horasalida - b.horaingreso), 0) AS tiempo,
                    COALESCE(SUM(b.cantalumnos), 0) AS cantAlumnos
                FROM ".$this->conexion->nombreBD.".bitacoralab b
                INNER JOIN ".$this->conexion->nombreBD.".aulas a ON b.idaula = a.id
                INNER JOIN ".$this->conexion->nombreBD.".carreras c ON b.idcarrera = c.id
                WHERE b.idperiodo = {$periodoId}
                GROUP BY a.id, a.nombre, c.id, c.nombre
                ORDER BY a.id ASC, c.nombre ASC";
            return $this->conexion->consultarDatos();
        }
        catch (Exception $x)
        {
            throw $x;
        }
    }
}