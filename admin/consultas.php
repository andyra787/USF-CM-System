<?php
session_start();
if(!isset($_SESSION["user"]) || ($_SESSION["usertype"]!='a' && $_SESSION["usertype"]!='d')){
    header("location: ../login.php");
    exit();
}
include("../connection.php");
// Exportar CSV antes de cualquier HTML
if(isset($_GET['export']) && $_GET['export']=='csv'){
    $where = [];
    if(isset($_GET['buscar']) && $_GET['buscar']!=''){
        $b = $database->real_escape_string($_GET['buscar']);
        $where[] = "(p.pname LIKE '%$b%' OR p.pnic LIKE '%$b%')";
    }
    if(isset($_GET['paciente_id']) && $_GET['paciente_id']!=''){
        $pid = intval($_GET['paciente_id']);
        $where[] = "c.paciente_id = $pid";
    }
    if(isset($_GET['medico_id']) && $_GET['medico_id']!=''){
        $mid = intval($_GET['medico_id']);
        $where[] = "c.medico_id = $mid";
    }
    if(isset($_GET['fecha']) && $_GET['fecha']!=''){
        $f = $database->real_escape_string($_GET['fecha']);
        $where[] = "a.appodate = '$f'";
    }
    $sql = "SELECT c.*, p.pname as paciente, d.docname as medico, a.appodate as turno_fecha FROM consulta c ";
    $sql .= " LEFT JOIN patient p ON c.paciente_id = p.pid ";
    $sql .= " LEFT JOIN doctor d ON c.medico_id = d.docid ";
    $sql .= " LEFT JOIN appointment a ON c.turno_id = a.appoid ";
    if(count($where)>0){
        $sql .= " WHERE ".implode(' AND ', $where);
    }
    $sql .= " ORDER BY c.created_at DESC";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=consultas_report_'.date('Ymd_His').'.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Paciente','Médico','Turno','Síntomas','Diagnóstico','Tratamiento','Observaciones']);
    $rescsv = $database->query($sql);
    if($rescsv){
        while($r = $rescsv->fetch_assoc()){
            fputcsv($out, [
                $r['paciente'],
                $r['medico'],
                $r['turno_fecha'],
                $r['sintomas'],
                $r['diagnostico'],
                $r['tratamiento'],
                $r['observaciones']
            ]);
        }
    }
    fclose($out);
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="icon" type="image/x-icon" href="../faviconn.ico">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Consultas</title>
</head>
<body>
    <div class="container">
        <div class="menu">
            <table class="menu-container" border="0">
                <tr>
                    <td style="padding:10px" colspan="2">
                        <table border="0" class="profile-container">
                            <tr>
                                <td width="30%" style="padding-left:20px" >
                                    <img src="../img/user.png" alt="" width="100%" style="border-radius:50%">
                                </td>
                                <td style="padding:0px;margin:0px;">
                                    <p class="profile-title">Administrador</p>
                                    <p class="profile-subtitle">admin@gmail.com</p>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <a href="../logout.php" ><input type="button" value="Cerrar sesión" class="logout-btn btn-primary-soft btn"></a>
                                </td>
                            </tr>
                    </table>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-dashbord" >
                        <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Panel</p></a></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-doctor ">
                        <a href="doctors.php" class="non-style-link-menu "><div><p class="menu-text">Doctores</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-schedule">
                        <a href="schedule.php" class="non-style-link-menu"><div><p class="menu-text">Agenda</p></div></a>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-appoinment">
                        <a href="appointment.php" class="non-style-link-menu"><div><p class="menu-text">Turnos</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-patient">
                        <a href="patient.php" class="non-style-link-menu"><div><p class="menu-text">Pacientes</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-specialty">
                        <a href="specialties.php" class="non-style-link-menu"><div><p class="menu-text">Especialidades</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-consultas menu-active menu-icon-consultas-active">
                        <a href="consultas.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Consultas</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-home">
                        <a href="salas.php" class="non-style-link-menu"><div><p class="menu-text">Salas</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-specialty">
                        <a href="activity_log.php" class="non-style-link-menu"><div><p class="menu-text">Registro de Actividades</p></a></div>
                    </td>
                    </tr>
            </table>
        </div>
        <div class="dash-body">
            <h2 class="heading-main12" style="margin-left: 45px;">Consultas</h2>
            <form action="consultas.php" method="get" style="display:flex;align-items:center;justify-content:space-between;padding:10px 40px;" id="formConsultasAdmin">
                <div style="display: flex; gap: 10px; width: 100%; align-items: center;">
                    <input type="text" name="buscar" class="input-text header-searchbar" placeholder="Buscar por síntoma, diagnóstico, tratamiento..." value="<?php echo isset($_GET['buscar'])?htmlspecialchars($_GET['buscar']):''; ?>" style="flex:2;">
                    <select name="paciente_id" class="input-text" style="flex:1; min-width:120px;">
                        <option value="">Paciente</option>
                        <?php $pacientes = $database->query("SELECT pid, pname FROM patient ORDER BY pname ASC");
                        while($p = $pacientes->fetch_assoc()){
                            $sel = (isset($_GET['paciente_id']) && $_GET['paciente_id']==$p['pid'])?'selected':'';
                            echo '<option value="'.$p['pid'].'" '.$sel.'>'.$p['pname'].'</option>';
                        } ?>
                    </select>
                    <select name="medico_id" class="input-text" style="flex:1; min-width:120px;">
                        <option value="">Médico</option>
                        <?php $doctores = $database->query("SELECT docid, docname FROM doctor ORDER BY docname ASC");
                        while($d = $doctores->fetch_assoc()){
                            $sel = (isset($_GET['medico_id']) && $_GET['medico_id']==$d['docid'])?'selected':'';
                            echo '<option value="'.$d['docid'].'" '.$sel.'>'.$d['docname'].'</option>';
                        } ?>
                    </select>
                    <input type="date" name="fecha" class="input-text" value="<?php echo isset($_GET['fecha'])?$_GET['fecha']:''; ?>" style="flex:1; min-width:120px;">
                    <input type="submit" value="Filtrar" class="login-btn btn-primary-soft btn" style="flex:1; min-width:100px;">
                    <a href="#" id="exportCsvBtn" class="non-style-link"><button type="button" class="login-btn btn-primary-soft btn" style="flex:1; min-width:150px;">Exportar CSV</button></a>
                    <a href="consultas.php?action=add" class="non-style-link"><button type="button" class="login-btn btn-primary btn" id="btnAgregarConsulta" style="flex:1; min-width:150px;">Agregar consulta</button></a>
                </div>
            </form>
            <script>
            (function(){
                var btn = document.getElementById('exportCsvBtn');
                var form = document.getElementById('formConsultasAdmin');
                if(btn && form){
                    btn.addEventListener('click', function(e){
                        e.preventDefault();
                        var params = new URLSearchParams(new FormData(form));
                        for (const [key, value] of params.entries()) {
                            if (!value) params.delete(key);
                        }
                        params.set('export','csv');
                        var url = (form.getAttribute('action')||'') + '?' + params.toString();
                        window.location.href = url;
                    });
                }
            })();
            </script>
            <center>
            <div class="abc scroll">
                <table width="98%" class="sub-table scrolldown" style="border-spacing:0;">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Turno</th>
                            <th>Síntomas</th>
                            <th>Diagnóstico</th>
                            <th>Tratamiento</th>
                            <th>Observaciones</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Filtros y búsqueda
                        $where = [];
                        if(isset($_GET['buscar']) && $_GET['buscar']!=''){
                            $b = $database->real_escape_string($_GET['buscar']);
                            $where[] = "(p.pname LIKE '%$b%' OR p.pnic LIKE '%$b%')";
                        }
                        if(isset($_GET['paciente_id']) && $_GET['paciente_id']!=''){
                            $pid = intval($_GET['paciente_id']);
                            $where[] = "c.paciente_id = $pid";
                        }
                        if(isset($_GET['medico_id']) && $_GET['medico_id']!=''){
                            $mid = intval($_GET['medico_id']);
                            $where[] = "c.medico_id = $mid";
                        }
                        if(isset($_GET['fecha']) && $_GET['fecha']!=''){
                            $f = $database->real_escape_string($_GET['fecha']);
                            $where[] = "a.appodate = '$f'";
                        }
                        $sql = "SELECT c.*, p.pname as paciente, d.docname as medico, a.appodate as turno_fecha FROM consulta c 
                                LEFT JOIN patient p ON c.paciente_id = p.pid 
                                LEFT JOIN doctor d ON c.medico_id = d.docid 
                                LEFT JOIN appointment a ON c.turno_id = a.appoid ";
                        if(count($where)>0){
                            $sql .= " WHERE ".implode(' AND ', $where);
                        }
                        $sql .= " ORDER BY c.created_at DESC";
                        $result = $database->query($sql);
                        if($result->num_rows==0){
                            echo '<tr><td colspan="10"><center>No hay consultas registradas.</center></td></tr>';
                        } else {
                            while($row = $result->fetch_assoc()){
                                echo '<tr>';
                                echo '<td>'.$row['paciente'].'</td>';
                                echo '<td>'.$row['medico'].'</td>';
                                echo '<td>'.$row['turno_fecha'].'</td>';
                                echo '<td>'.$row['sintomas'].'</td>';
                                echo '<td>'.$row['diagnostico'].'</td>';
                                echo '<td>'.$row['tratamiento'].'</td>';
                                echo '<td>'.$row['observaciones'].'</td>';
                                echo '<td>';
                                echo '<a href="consultas.php?action=edit&id='.$row['id'].'" class="non-style-link"><button class="btn-primary-soft btn button-icon btn-edit">Editar</button></a> ';
                                echo '<a href="consultas.php?action=delete&id='.$row['id'].'" class="non-style-link" onclick="return confirm(\'¿Seguro que deseas eliminar esta consulta?\');"><button class="btn-primary-soft btn button-icon btn-delete">Eliminar</button></a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            </center>
        </div>
    </div>
    <?php
    // Modal para agregar/editar consulta
    if(isset($_GET['action']) && ($_GET['action']=='add' || $_GET['action']=='edit')){
        $edit = ($_GET['action']=='edit');
        $consulta = [
            'id' => '', 'paciente_id' => '', 'medico_id' => '', 'turno_id' => '',
            'sintomas' => '', 'diagnostico' => '', 'tratamiento' => '', 'observaciones' => ''
        ];
        if($edit && isset($_GET['id'])){
            $id = intval($_GET['id']);
            $res = $database->query("SELECT * FROM consulta WHERE id=$id LIMIT 1");
            if($res && $res->num_rows>0) $consulta = $res->fetch_assoc();
        }
        // Obtener pacientes, doctores y turnos
        $pacientes = $database->query("SELECT pid, pname FROM patient ORDER BY pname ASC");
        $doctores = $database->query("SELECT docid, docname FROM doctor ORDER BY docname ASC");
        $turnos = $database->query("SELECT a.appoid, a.appodate, s.tipo as sala_tipo, s.numero as sala_numero FROM appointment a LEFT JOIN sala s ON a.sala_id = s.id ORDER BY a.appodate DESC");
    echo '<div id="popup1" class="overlay">
    <div class="popup popup-scrollable" style="margin-top: 0px; max-height:100vh; overflow-y:auto;">
        <center>
        <a class="close" href="consultas.php">&times;</a>
        <div class="content"></div>
        <form action="consultas.php" method="post" class="add-new-form">
        <input type="hidden" name="consulta_id" value="'.($edit?$consulta['id']:'').'">
        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
        <tr><td colspan="2"><p style="font-size: 25px;font-weight: 500; margin-top: 25px;">'.($edit?'Editar':'Agregar').' consulta</p><br></td></tr>
        <tr><td class="label-td" colspan="2"><label>Paciente:</label></td></tr>
        <tr><td class="label-td" colspan="2"><select name="paciente_id" class="input-text" required>';
        while($p = $pacientes->fetch_assoc()){
            $sel = ($consulta['paciente_id']==$p['pid'])?'selected':'';
            echo '<option value="'.$p['pid'].'" '.$sel.'>'.$p['pname'].'</option>';
        }
        echo '</select></td></tr>
        <tr><td class="label-td" colspan="2"><label>Médico:</label></td></tr>
        <tr><td class="label-td" colspan="2"><select name="medico_id" class="input-text" required>';
        while($d = $doctores->fetch_assoc()){
            $sel = ($consulta['medico_id']==$d['docid'])?'selected':'';
            echo '<option value="'.$d['docid'].'" '.$sel.'>'.$d['docname'].'</option>';
        }
        echo '</select></td></tr>
        <tr><td class="label-td" colspan="2"><label>Turno:</label></td></tr>
        <tr><td class="label-td" colspan="2"><select name="turno_id" class="input-text" required id="selectTurno">';
        while($t = $turnos->fetch_assoc()){
            $sel = ($consulta['turno_id']==$t['appoid'])?'selected':'';
            $salaTxt = $t['sala_tipo'] ? ($t['sala_tipo'].' #'.$t['sala_numero']) : 'Sin sala';
            echo '<option value="'.$t['appoid'].'" data-sala="'.$salaTxt.'" '.$sel.'>'.$t['appodate'].' - '.$salaTxt.'</option>';
        }
        echo '</select></td></tr>
        <tr><td class="label-td" colspan="2"><label>Sala asignada:</label></td></tr>
        <tr><td class="label-td" colspan="2"><input type="text" id="salaAsignada" class="input-text" value="" readonly></td></tr>
    <tr><td class="label-td" colspan="2"><label>Síntomas:</label></td></tr>
    <tr><td class="label-td" colspan="2"><textarea name="sintomas" class="input-text" required>'.htmlspecialchars($consulta['sintomas']).'</textarea></td></tr>
    <tr><td class="label-td" colspan="2"><label>Diagnóstico:</label></td></tr>
    <tr><td class="label-td" colspan="2"><textarea name="diagnostico" class="input-text" required>'.htmlspecialchars($consulta['diagnostico']).'</textarea></td></tr>
    <tr><td class="label-td" colspan="2"><label>Tratamiento:</label></td></tr>
    <tr><td class="label-td" colspan="2"><textarea name="tratamiento" class="input-text" required>'.htmlspecialchars($consulta['tratamiento']).'</textarea></td></tr>
    <tr><td class="label-td" colspan="2"><label>Observaciones:</label></td></tr>
    <tr><td class="label-td" colspan="2"><textarea name="observaciones" class="input-text">'.htmlspecialchars($consulta['observaciones']).'</textarea></td></tr>
        <tr><td colspan="2" style="background:#fff;z-index:2;padding-bottom:10px;">
        <input type="reset" value="Limpiar" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <input type="submit" name="guardar_consulta" value="Guardar" class="login-btn btn-primary btn">
        </td></tr>
    </table></form></center><br><br></div></div>';
        
    }

    // Lógica PHP para guardar/editar consulta
    if(isset($_POST['guardar_consulta'])){
        $id = isset($_POST['consulta_id']) ? intval($_POST['consulta_id']) : 0;
        $paciente_id = intval($_POST['paciente_id']);
        $medico_id = intval($_POST['medico_id']);
        $turno_id = intval($_POST['turno_id']);
        $sintomas = $database->real_escape_string($_POST['sintomas']);
        $diagnostico = $database->real_escape_string($_POST['diagnostico']);
        $tratamiento = $database->real_escape_string($_POST['tratamiento']);
        $observaciones = $database->real_escape_string($_POST['observaciones']);
        // Validar que no exista otra consulta para el mismo turno
        $whereTurno = $id > 0 ? "turno_id = $turno_id AND id != $id" : "turno_id = $turno_id";
        $existe = $database->query("SELECT id FROM consulta WHERE $whereTurno LIMIT 1");
        if($existe && $existe->num_rows > 0){
            echo '<script>alert("Ya existe una consulta para este turno. Solo se permite una por turno.");</script>';
        }else{
            if($id>0){
                $sql = "UPDATE consulta SET paciente_id=$paciente_id, medico_id=$medico_id, turno_id=$turno_id, sintomas='$sintomas', diagnostico='$diagnostico', tratamiento='$tratamiento', observaciones='$observaciones' WHERE id=$id";
            }else{
                $sql = "INSERT INTO consulta (paciente_id, medico_id, turno_id, sintomas, diagnostico, tratamiento, observaciones) VALUES ($paciente_id, $medico_id, $turno_id, '$sintomas', '$diagnostico', '$tratamiento', '$observaciones')";
            }
            if($database->query($sql)){
                echo '<script>window.location.href="consultas.php";</script>';
            }else{
                echo '<script>alert("Error al guardar la consulta.");</script>';
            }
        }
    }
    // Lógica para eliminar consulta
    if(isset($_GET['action']) && $_GET['action']=='delete' && isset($_GET['id'])){
        $id = intval($_GET['id']);
        $sql = "DELETE FROM consulta WHERE id=$id";
        if($database->query($sql)){
            echo '<script>window.location.href="consultas.php";</script>';
        }else{
            echo '<script>alert("Error al eliminar la consulta.");</script>';
        }
    }
    ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var selectTurno = document.getElementById("selectTurno");
    var salaAsignada = document.getElementById("salaAsignada");
    if(selectTurno && salaAsignada) {
        function actualizarSala() {
            var opt = selectTurno.options[selectTurno.selectedIndex];
            salaAsignada.value = opt ? (opt.getAttribute("data-sala") || "") : "";
        }
        selectTurno.addEventListener("change", actualizarSala);
        actualizarSala();
    }
});
</script>
</body>
</html>
