<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='a'){
	header("location: ../login.php");
	exit();
}
require_once("../connection.php");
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
	<title>Turnos</title>
	<script>
	// Rellenar y bloquear fecha de turno según horario
	document.addEventListener('DOMContentLoaded', function() {
		var selectHorario = document.querySelector('select[name="scheduleid"]');
		var inputFecha = document.querySelector('input[name="appodate"]');
		if(selectHorario && inputFecha) {
			selectHorario.addEventListener('change', function() {
				var opt = selectHorario.options[selectHorario.selectedIndex];
				if(opt && opt.value) {
					// Extraer la fecha del texto del option
					var texto = opt.text;
					var fecha = texto.split(' ')[0];
					inputFecha.value = fecha;
					inputFecha.readOnly = true;
				} else {
					inputFecha.value = '';
					inputFecha.readOnly = false;
				}
			});
		}
	});
	</script>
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
					<td class="menu-btn menu-icon-dashbord " >
						<a href="index.php" class="non-style-link-menu "><div><p class="menu-text">Panel</p></a></div></a>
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
					<td class="menu-btn menu-icon-appoinment menu-active menu-icon-appoinment-active">
						<a href="appointment.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Turnos</p></a></div>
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
					<td class="menu-btn menu-icon-consultas">
						<a href="consultas.php" class="non-style-link-menu"><div><p class="menu-text">Consultas</p></a></div>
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
			<h2 class="heading-main12" style="margin-left: 45px;">Turnos</h2>
			<form action="appointment.php" method="get" style="display:flex;align-items:center;justify-content:space-between;padding:10px 40px;">
				<div style="display: flex; gap: 10px; width: 100%; align-items: center;">
					<input type="text" name="buscar" class="input-text header-searchbar" placeholder="Buscar por paciente, doctor, sala..." value="<?php echo isset($_GET['buscar'])?htmlspecialchars($_GET['buscar']):''; ?>" style="flex:2;">
					<input type="submit" value="Filtrar" class="login-btn btn-primary-soft btn" style="flex:1; min-width:100px;">
					<a href="appointment.php?action=add" class="non-style-link"><button type="button" class="login-btn btn-primary btn" id="btnAgregarTurno" style="flex:1; min-width:150px;">Nuevo turno</button></a>
				</div>
			</form>
			<center>
			<div class="abc scroll">
				<table width="95%" class="sub-table scrolldown" style="border-spacing:0;">
					<thead>
						<tr>
							<th style="text-align:center;">Paciente</th>
							<th style="text-align:center;">Doctor</th>
							<th style="text-align:center;">Sala</th>
							<th style="text-align:center;">Fecha</th>
							<th style="text-align:center;">Hora</th>
							<th style="text-align:center;">N° Turno</th>
							<th style="text-align:center;">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$where = [];
						if(isset($_GET['buscar']) && $_GET['buscar']!=''){
							$b = $database->real_escape_string($_GET['buscar']);
							$where[] = "(patient.pname LIKE '%$b%' OR doctor.docname LIKE '%$b%' OR sala.tipo LIKE '%$b%' OR sala.numero LIKE '%$b%')";
						}
						$sql = "SELECT appointment.appoid, appointment.apponum, appointment.appodate, appointment.scheduleid, appointment.pid, appointment.sala_id, patient.pname, doctor.docname, sala.tipo AS sala_tipo, sala.numero AS sala_numero, schedule.scheduledate, schedule.scheduletime FROM appointment INNER JOIN patient ON appointment.pid=patient.pid INNER JOIN schedule ON appointment.scheduleid=schedule.scheduleid INNER JOIN doctor ON schedule.docid=doctor.docid LEFT JOIN sala ON appointment.sala_id=sala.id";
						if(count($where)>0){
							$sql .= " WHERE ".implode(' AND ', $where);
						}
						$sql .= " ORDER BY appointment.appodate DESC";
						$result = $database->query($sql);
						if($result && $result->num_rows==0){
							echo '<tr><td colspan="7"><center>No hay turnos registrados.</center></td></tr>';
						} else if($result) {
							while($row = $result->fetch_assoc()){
								echo '<tr>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['pname']).'</td>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['docname']).'</td>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['sala_tipo']).' #'.htmlspecialchars($row['sala_numero']).'</td>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['scheduledate']).'</td>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['scheduletime']).'</td>';
								echo '<td style="text-align:center;">'.htmlspecialchars($row['apponum']).'</td>';
								echo '<td style="text-align:center;">';
								echo '<a href="appointment.php?action=edit&id='.$row['appoid'].'" class="non-style-link"><button class="btn-primary-soft btn button-icon btn-edit">Editar</button></a> ';
								echo '<a href="appointment.php?action=delete&id='.$row['appoid'].'" class="non-style-link" onclick="return confirm(\'¿Seguro que deseas eliminar este turno?\');"><button class="btn-primary-soft btn button-icon btn-delete">Eliminar</button></a>';
								echo '</td>';
								echo '</tr>';
							}
						}
						?>
					</tbody>
				</table>
			</div>
			</center>
			<?php
			// Modal para agregar turno
			if(isset($_GET['action']) && $_GET['action']=='add'){
				$pacientes = $database->query("SELECT pid, pname FROM patient ORDER BY pname ASC");
				$doctores = $database->query("SELECT docid, docname FROM doctor ORDER BY docname ASC");
				$salas = $database->query("SELECT id, tipo, numero FROM sala ORDER BY tipo, numero ASC");
				$horarios = $database->query("SELECT scheduleid, scheduledate, scheduletime FROM schedule ORDER BY scheduledate DESC");
				echo '<div id="popup1" class="overlay">
				<div class="popup popup-scrollable" style="margin-top: 0px; max-height:100vh; overflow-y:auto;">
					<center>
					<a class="close" href="appointment.php">&times;</a>
					<div class="content"></div>
					<form action="appointment.php" method="post" class="add-new-form">
					<input type="hidden" name="appoid" value="">
					<table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
					<tr><td colspan="2"><p style="font-size: 25px;font-weight: 500; margin-top: 25px;">Nuevo turno</p><br></td></tr>
					<tr><td class="label-td" colspan="2"><label>Paciente:</label></td></tr>
					<tr><td class="label-td" colspan="2"><select name="pid" class="box" required>';
					echo '<option value="" disabled selected hidden>Selecciona paciente</option>';
					while($p = $pacientes->fetch_assoc()){
						echo '<option value="'.$p['pid'].'">'.$p['pname'].'</option>';
					}
					echo '</select></td></tr>
					<tr><td class="label-td" colspan="2"><label>Doctor:</label></td></tr>
					<tr><td class="label-td" colspan="2"><select name="docid" class="box" required>';
					echo '<option value="" disabled selected hidden>Selecciona doctor</option>';
					while($d = $doctores->fetch_assoc()){
						echo '<option value="'.$d['docid'].'">'.$d['docname'].'</option>';
					}
					echo '</select></td></tr>
					<tr><td class="label-td" colspan="2"><label>Sala:</label></td></tr>
					<tr><td class="label-td" colspan="2"><select name="sala_id" class="box">';
					echo '<option value="" selected hidden>Sin sala</option>';
					while($s = $salas->fetch_assoc()){
						echo '<option value="'.$s['id'].'">'.$s['tipo'].' #'.$s['numero'].'</option>';
					}
					echo '</select></td></tr>
					<tr><td class="label-td" colspan="2"><label>Horario:</label></td></tr>
					<tr><td class="label-td" colspan="2"><select name="scheduleid" class="box" required>';
					echo '<option value="" disabled selected hidden>Selecciona horario</option>';
					while($h = $horarios->fetch_assoc()){
						echo '<option value="'.$h['scheduleid'].'">'.$h['scheduledate'].' '.$h['scheduletime'].'</option>';
					}
					echo '</select></td></tr>
					<tr><td class="label-td" colspan="2"><label>Número de turno:</label></td></tr>
					<tr><td class="label-td" colspan="2"><input type="number" name="apponum" class="input-text" min="1" required></td></tr>
					<tr><td class="label-td" colspan="2"><label>Fecha de turno:</label></td></tr>
					<tr><td class="label-td" colspan="2"><input type="date" name="appodate" class="input-text" required></td></tr>
					<tr><td colspan="2" style="background:#fff;z-index:2;padding-bottom:10px;">
					<input type="reset" value="Limpiar" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					<input type="submit" name="guardar_turno" value="Guardar" class="login-btn btn-primary btn">
					</td></tr>
					</table></form></center><br><br></div></div>';
			}
			// Modal para editar turno
			if(isset($_GET['action']) && $_GET['action']=='edit' && isset($_GET['id'])){
				$id = intval($_GET['id']);
				$turno = $database->query("SELECT * FROM appointment WHERE appoid=$id LIMIT 1");
				$datos = $turno && $turno->num_rows>0 ? $turno->fetch_assoc() : null;
				if($datos){
					$pacientes = $database->query("SELECT pid, pname FROM patient ORDER BY pname ASC");
					$doctores = $database->query("SELECT docid, docname FROM doctor ORDER BY docname ASC");
					$salas = $database->query("SELECT id, tipo, numero FROM sala ORDER BY tipo, numero ASC");
					$horarios = $database->query("SELECT scheduleid, scheduledate, scheduletime FROM schedule ORDER BY scheduledate DESC");
					echo '<div id="popup1" class="overlay">
					<div class="popup popup-scrollable" style="margin-top: 0px; max-height:100vh; overflow-y:auto;">
						<center>
						<a class="close" href="appointment.php">&times;</a>
						<div class="content"></div>
						<form action="appointment.php" method="post" class="add-new-form">
						<input type="hidden" name="appoid" value="'.$datos['appoid'].'">
						<input type="hidden" name="editar_turno" value="1">
						<table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
						<tr><td colspan="2"><p style="font-size: 25px;font-weight: 500; margin-top: 25px;">Editar turno</p><br></td></tr>
						<tr><td class="label-td" colspan="2"><label>Paciente:</label></td></tr>
						<tr><td class="label-td" colspan="2"><select name="pid" class="box" required>';
						echo '<option value="" disabled hidden>Selecciona paciente</option>';
						while($p = $pacientes->fetch_assoc()){
							$sel = ($datos['pid']==$p['pid'])?'selected':'';
							echo '<option value="'.$p['pid'].'" '.$sel.'>'.$p['pname'].'</option>';
						}
						echo '</select></td></tr>
						<tr><td class="label-td" colspan="2"><label>Doctor:</label></td></tr>
						<tr><td class="label-td" colspan="2"><select name="docid" class="box" required>';
						echo '<option value="" disabled hidden>Selecciona doctor</option>';
						while($d = $doctores->fetch_assoc()){
							$sel = ($datos['scheduleid']==$d['docid'])?'selected':'';
							echo '<option value="'.$d['docid'].'" '.$sel.'>'.$d['docname'].'</option>';
						}
						echo '</select></td></tr>
						<tr><td class="label-td" colspan="2"><label>Sala:</label></td></tr>
						<tr><td class="label-td" colspan="2"><select name="sala_id" class="box">';
						echo '<option value="" hidden>Sin sala</option>';
						while($s = $salas->fetch_assoc()){
							$sel = ($datos['sala_id']==$s['id'])?'selected':'';
							echo '<option value="'.$s['id'].'" '.$sel.'>'.$s['tipo'].' #'.$s['numero'].'</option>';
						}
						echo '</select></td></tr>
						<tr><td class="label-td" colspan="2"><label>Horario:</label></td></tr>
						<tr><td class="label-td" colspan="2"><select name="scheduleid" class="box" required>';
						echo '<option value="" disabled hidden>Selecciona horario</option>';
						while($h = $horarios->fetch_assoc()){
							$sel = ($datos['scheduleid']==$h['scheduleid'])?'selected':'';
							echo '<option value="'.$h['scheduleid'].'" '.$sel.'>'.$h['scheduledate'].' '.$h['scheduletime'].'</option>';
						}
						echo '</select></td></tr>
						<tr><td class="label-td" colspan="2"><label>Número de turno:</label></td></tr>
						<tr><td class="label-td" colspan="2"><input type="number" name="apponum" class="input-text" min="1" required value="'.htmlspecialchars($datos['apponum']).'"></td></tr>
						<tr><td class="label-td" colspan="2"><label>Fecha de turno:</label></td></tr>
						<tr><td class="label-td" colspan="2"><input type="date" name="appodate" class="input-text" required value="'.htmlspecialchars($datos['appodate']).'"></td></tr>
						<tr><td colspan="2" style="background:#fff;z-index:2;padding-bottom:10px;">
						<input type="reset" value="Limpiar" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<input type="submit" name="guardar_edicion" value="Guardar cambios" class="login-btn btn-primary btn">
						</td></tr>
						</table></form></center><br><br></div></div>';
				}
			}
			// Lógica para guardar turno
			if(isset($_POST['guardar_turno'])){
				$pid = intval($_POST['pid']);
				$scheduleid = intval($_POST['scheduleid']);
				$sala_id = isset($_POST['sala_id']) && $_POST['sala_id']!='' ? intval($_POST['sala_id']) : 'NULL';
				$apponum = intval($_POST['apponum']);
				$appodate = $database->real_escape_string($_POST['appodate']);
				$docid = intval($_POST['docid']);
				// Validar que no exista el mismo número de turno para ese horario
				$sql_check = "SELECT appoid FROM appointment WHERE scheduleid=$scheduleid AND apponum=$apponum";
				$res_check = $database->query($sql_check);
				if($res_check && $res_check->num_rows > 0){
					echo '<script>alert("Ya existe un turno con ese número para el horario seleccionado. Elige otro número.");</script>';
				}else{
					$sql = "INSERT INTO appointment (pid, scheduleid, sala_id, apponum, appodate) VALUES ($pid, $scheduleid, $sala_id, $apponum, '$appodate')";
					if($database->query($sql)){
						// Registrar en el log
						log_activity($database, $_SESSION["user"], 'a', 'crear turno', 'Turno creado para paciente ID: '.$pid.', horario ID: '.$scheduleid);
						echo '<script>window.location.href="appointment.php";</script>';
					}else{
						echo '<script>alert("Error al guardar el turno.");</script>';
					}
				}
			}
			// Lógica para editar turno
			if(isset($_POST['guardar_edicion']) && isset($_POST['appoid']) && isset($_POST['editar_turno'])){
				$id = intval($_POST['appoid']);
				$pid = intval($_POST['pid']);
				$scheduleid = intval($_POST['scheduleid']);
				$sala_id = isset($_POST['sala_id']) && $_POST['sala_id']!='' ? intval($_POST['sala_id']) : 'NULL';
				$apponum = intval($_POST['apponum']);
				$appodate = $database->real_escape_string($_POST['appodate']);
				// Validar duplicado (excluyendo el propio turno)
				$sql_check = "SELECT appoid FROM appointment WHERE scheduleid=$scheduleid AND apponum=$apponum AND appoid<>$id";
				$res_check = $database->query($sql_check);
				if($res_check && $res_check->num_rows > 0){
					echo '<script>alert("Ya existe un turno con ese número para el horario seleccionado. Elige otro número.");</script>';
				}else{
					$sql = "UPDATE appointment SET pid=$pid, scheduleid=$scheduleid, sala_id=$sala_id, apponum=$apponum, appodate='$appodate' WHERE appoid=$id";
					if($database->query($sql)){
						// Registrar en el log
						log_activity($database, $_SESSION["user"], 'a', 'editar turno', 'Turno editado ID: '.$id);
						echo '<script>window.location.href="appointment.php";</script>';
					}else{
						echo '<script>alert("Error al guardar los cambios.");</script>';
					}
				}
			}
			// Lógica para eliminar turno
			if(isset($_GET['action']) && $_GET['action']=='delete' && isset($_GET['id'])){
				$id = intval($_GET['id']);
				$sql = "DELETE FROM appointment WHERE appoid=$id";
				if($database->query($sql)){
					// Registrar en el log
					log_activity($database, $_SESSION["user"], 'a', 'eliminar turno', 'Turno eliminado ID: '.$id);
					echo '<script>window.location.href="appointment.php";</script>';
				}else{
					echo '<script>alert("Error al eliminar el turno.");</script>';
				}
			}
			?>
		</div>
	</div>
</body>
</html>
