<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='a'){
    header("location: ../login.php");
    exit();
}
include("../connection.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <title>Salas</title>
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
                    <td class="menu-btn menu-icon-consultas">
                        <a href="consultas.php" class="non-style-link-menu"><div><p class="menu-text">Consultas</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row" >
                    <td class="menu-btn menu-icon-home menu-active menu-icon-home-active">
                        <a href="salas.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Salas</p></a></div>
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
            <h2 class="heading-main12" style="margin-left: 45px;">Salas</h2>
            <form action="salas.php" method="get" style="display:flex;align-items:center;justify-content:space-between;padding:10px 40px;">
                <div style="display: flex; gap: 10px; width: 100%; align-items: center;">
                    <input type="text" name="buscar" class="input-text header-searchbar" placeholder="Buscar por tipo o número..." value="<?php echo isset($_GET['buscar'])?htmlspecialchars($_GET['buscar']):''; ?>" style="flex:2;">
                    <input type="submit" value="Filtrar" class="login-btn btn-primary-soft btn" style="flex:1; min-width:100px;">
                    <a href="salas.php?action=add" class="non-style-link"><button type="button" class="login-btn btn-primary btn" id="btnAgregarSala" style="flex:1; min-width:150px;">Agregar sala</button></a>
                </div>
            </form>
            <center>
            <div class="abc scroll">
                <table width="95%" class="sub-table scrolldown" style="border-spacing:0;">
                    <thead>
                        <tr>
                                <th style="text-align:center;">Tipo</th>
                                <th style="text-align:center;">Número</th>
                                <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = [];
                        if(isset($_GET['buscar']) && $_GET['buscar']!=''){
                            $b = $database->real_escape_string($_GET['buscar']);
                            $where[] = "(tipo LIKE '%$b%' OR numero LIKE '%$b%')";
                        }
                        $sql = "SELECT * FROM sala";
                        if(count($where)>0){
                            $sql .= " WHERE ".implode(' AND ', $where);
                        }
                        $sql .= " ORDER BY created_at DESC";
                        $result = $database->query($sql);
                        if($result->num_rows==0){
                            echo '<tr><td colspan="5"><center>No hay salas registradas.</center></td></tr>';
                        } else {
                            while($row = $result->fetch_assoc()){
                                echo '<tr>';
                                    echo '<td style="text-align:center;">'.$row['tipo'].'</td>';
                                    echo '<td style="text-align:center;">'.$row['numero'].'</td>';
                                    echo '<td style="text-align:center;">';
                                echo '<a href="salas.php?action=edit&id='.$row['id'].'" class="non-style-link"><button class="btn-primary-soft btn button-icon btn-edit">Editar</button></a> ';
                                echo '<a href="salas.php?action=delete&id='.$row['id'].'" class="non-style-link" onclick="return confirm(\'¿Seguro que deseas eliminar esta sala?\');"><button class="btn-primary-soft btn button-icon btn-delete">Eliminar</button></a>';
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
            // Modal para agregar/editar sala
            if(isset($_GET['action']) && ($_GET['action']=='add' || $_GET['action']=='edit')){
                $edit = ($_GET['action']=='edit');
                $sala = ['id'=>'','tipo'=>'','numero'=>''];
                if($edit && isset($_GET['id'])){
                    $id = intval($_GET['id']);
                    $res = $database->query("SELECT * FROM sala WHERE id=$id LIMIT 1");
                    if($res && $res->num_rows>0) $sala = $res->fetch_assoc();
                }
                echo '<div id="popup1" class="overlay">
                <div class="popup popup-scrollable" style="margin-top: 0px; max-height:80vh; overflow-y:auto;">
                    <center>
                    <a class="close" href="salas.php">&times;</a>
                    <div class="content"></div>
                    <form action="salas.php" method="post" class="add-new-form">
                    <input type="hidden" name="sala_id" value="'.($edit?$sala['id']:'').'">
                    <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                    <tr><td colspan="2"><p style="font-size: 25px;font-weight: 500; margin-top: 25px;">'.($edit?'Editar':'Agregar').' sala</p><br></td></tr>
                    <tr><td class="label-td" colspan="2"><label>Tipo de sala:</label></td></tr>
                    <tr><td class="label-td" colspan="2"><input type="text" name="tipo" class="input-text" required value="'.htmlspecialchars($sala['tipo']).'"></td></tr>
                    <tr><td class="label-td" colspan="2"><label>Número de sala:</label></td></tr>
                    <tr><td class="label-td" colspan="2"><input type="text" name="numero" class="input-text" required value="'.htmlspecialchars($sala['numero']).'"></td></tr>
                    <tr><td colspan="2" style="background:#fff;z-index:2;padding-bottom:10px;">
                    <input type="reset" value="Limpiar" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="submit" name="guardar_sala" value="Guardar" class="login-btn btn-primary btn">
                    </td></tr>
                    </table></form></center><br><br></div></div>';
            }
            // Lógica PHP para guardar/editar sala
            if(isset($_POST['guardar_sala'])){
                $id = isset($_POST['sala_id']) ? intval($_POST['sala_id']) : 0;
                $tipo = $database->real_escape_string($_POST['tipo']);
                $numero = $database->real_escape_string($_POST['numero']);
                if($id>0){
                    $sql = "UPDATE sala SET tipo='$tipo', numero='$numero' WHERE id=$id";
                }else{
                    $sql = "INSERT INTO sala (tipo, numero) VALUES ('$tipo', '$numero')";
                }
                if($database->query($sql)){
                    echo '<script>window.location.href="salas.php";</script>';
                }else{
                    echo '<script>alert("Error al guardar la sala.");</script>';
                }
            }
            // Lógica para eliminar sala
            if(isset($_GET['action']) && $_GET['action']=='delete' && isset($_GET['id'])){
                $id = intval($_GET['id']);
                $sql = "DELETE FROM sala WHERE id=$id";
                if($database->query($sql)){
                    echo '<script>window.location.href="salas.php";</script>';
                }else{
                    echo '<script>alert("Error al eliminar la sala.");</script>';
                }
            }
            ?>
        </div>
    </div>
</body>
</html>
