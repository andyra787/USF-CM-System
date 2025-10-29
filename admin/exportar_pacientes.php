<?php
// ¡NO DEJAR NINGÚN ESPACIO EN BLANCO ANTES DE ESTE PHP!
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='a'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");
// Construir consulta según filtros GET
$sqlmain = "select * from patient order by pid desc";
if(isset($_GET['search']) && $_GET['search']!=""){
    $keyword = $database->real_escape_string($_GET['search']);
    $sqlmain = "select * from patient where pemail='$keyword' or pname='$keyword' or pname like '$keyword%' or pname like '%$keyword' or pname like '%$keyword%' order by pid desc";
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=pacientes_report_'.date('Ymd_His').'.csv');
$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Nombre','DNI','Teléfono','Correo','Fecha de nacimiento','Dirección']);
$rescsv = $database->query($sqlmain);
if($rescsv){
    while($r = $rescsv->fetch_assoc()){
        $pid = isset($r['pid']) ? $r['pid'] : '';
        $pname = isset($r['pname']) ? $r['pname'] : '';
        $pnic = isset($r['pnic']) ? $r['pnic'] : '';
        $ptel = isset($r['ptel']) ? $r['ptel'] : '';
        $pemail = isset($r['pemail']) ? $r['pemail'] : '';
        $pdob = isset($r['pdob']) ? $r['pdob'] : '';
        $paddress = isset($r['paddress']) ? $r['paddress'] : '';
        fputcsv($out, [$pid,$pname,$pnic,$ptel,$pemail,$pdob,$paddress]);
    }
}
fclose($out);
exit();
