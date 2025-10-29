<?php
// ¡NO DEJAR NINGÚN ESPACIO EN BLANCO ANTES DE ESTE PHP!
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='d'){
    header("location: ../login.php");
    exit();
}
require_once("../connection.php");
$useremail = $_SESSION["user"];
$userrow = $database->query("select * from doctor where docemail='$useremail'");
$userfetch = $userrow->fetch_assoc();
$userid = $userfetch["docid"];

// Construir consulta según filtros GET
// Lógica igual que en patient.php: solo pacientes del doctor, con filtro de búsqueda
$sqlmain = "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.docid=$userid";
if(isset($_GET['search12']) && $_GET['search12']!=""){
    $keyword = $database->real_escape_string($_GET['search12']);
    $sqlmain = "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.docid=$userid and (patient.pemail='$keyword' or patient.pname='$keyword' or patient.pname like '$keyword%' or patient.pname like '%$keyword' or patient.pname like '%$keyword%')";
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=mis_pacientes_report_'.date('Ymd_His').'.csv');
$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Nombre','CI','Teléfono','Correo','Fecha de nacimiento','Dirección']);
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
