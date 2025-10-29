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
    <title>Registro de Actividades</title>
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
                    <td class="menu-btn menu-icon-home">
                        <a href="salas.php" class="non-style-link-menu"><div><p class="menu-text">Salas</p></a></div>
                    </td>
                </tr>
                <tr class="menu-row">
                    <td class="menu-btn menu-icon-specialty menu-active menu-icon-specialty-active">
                        <a href="activity_log.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Registro de Actividades</p></a></div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="dash-body">
            <h2 class="heading-main12" style="margin-left: 45px;">Registro de Actividades</h2>
            
            <!-- Filtros -->
            <form action="activity_log.php" method="get" style="display:flex;align-items:center;justify-content:space-between;padding:10px 40px;">
                <div style="display: flex; gap: 10px; width: 100%; align-items: center;">
                    <select name="usertype" class="input-text" style="flex:1;">
                        <option value="">Todos los tipos</option>
                        <option value="a" <?php echo isset($_GET['usertype']) && $_GET['usertype']=='a' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="d" <?php echo isset($_GET['usertype']) && $_GET['usertype']=='d' ? 'selected' : ''; ?>>Doctor</option>
                        <option value="r" <?php echo isset($_GET['usertype']) && $_GET['usertype']=='r' ? 'selected' : ''; ?>>Recepcionista</option>
                        <option value="p" <?php echo isset($_GET['usertype']) && $_GET['usertype']=='p' ? 'selected' : ''; ?>>Paciente</option>
                    </select>
                    <input type="text" name="buscar" class="input-text" placeholder="Buscar por email, acción o detalles..." value="<?php echo isset($_GET['buscar'])?htmlspecialchars($_GET['buscar']):''; ?>" style="flex:2;">
                    <input type="date" name="fecha" class="input-text" value="<?php echo isset($_GET['fecha'])?htmlspecialchars($_GET['fecha']):''; ?>" style="flex:1;">
                    <input type="submit" value="Filtrar" class="login-btn btn-primary-soft btn" style="flex:1; min-width:100px;">
                </div>
            </form>

            <center>
            <div class="abc scroll">
                <table width="95%" class="sub-table scrolldown" style="border-spacing:0;">
                    <thead>
                        <tr>
                            <th style="text-align:center;">Fecha/Hora</th>
                            <th style="text-align:center;">Usuario</th>
                            <th style="text-align:center;">Tipo</th>
                            <th style="text-align:center;">Acción</th>
                            <th style="text-align:center;">Detalles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = [];
                        
                        if(isset($_GET['usertype']) && $_GET['usertype']!=''){
                            $ut = $database->real_escape_string($_GET['usertype']);
                            $where[] = "usertype = '$ut'";
                        }
                        
                        if(isset($_GET['buscar']) && $_GET['buscar']!=''){
                            $b = $database->real_escape_string($_GET['buscar']);
                            $where[] = "(email LIKE '%$b%' OR action LIKE '%$b%' OR details LIKE '%$b%')";
                        }
                        
                        if(isset($_GET['fecha']) && $_GET['fecha']!=''){
                            $f = $database->real_escape_string($_GET['fecha']);
                            $where[] = "DATE(created_at) = '$f'";
                        }
                        
                        $sql = "SELECT * FROM activity_log";
                        if(count($where)>0){
                            $sql .= " WHERE ".implode(' AND ', $where);
                        }
                        $sql .= " ORDER BY created_at DESC LIMIT 100";
                        
                        $result = $database->query($sql);
                        
                        if($result && $result->num_rows==0){
                            echo '<tr><td colspan="5"><center>No hay actividades registradas.</center></td></tr>';
                        } else if($result) {
                            while($row = $result->fetch_assoc()){
                                $tipo_usuario = '';
                                switch($row['usertype']){
                                    case 'a': $tipo_usuario = 'Administrador'; break;
                                    case 'd': $tipo_usuario = 'Doctor'; break;
                                    case 'r': $tipo_usuario = 'Recepcionista'; break;
                                    case 'p': $tipo_usuario = 'Paciente'; break;
                                    default: $tipo_usuario = 'Desconocido';
                                }
                                
                                echo '<tr>';
                                echo '<td style="text-align:center;">'.date('d/m/Y H:i:s', strtotime($row['created_at'])).'</td>';
                                echo '<td style="text-align:center;">'.htmlspecialchars($row['email']).'</td>';
                                echo '<td style="text-align:center;">'.$tipo_usuario.'</td>';
                                echo '<td style="text-align:center;">'.htmlspecialchars($row['action']).'</td>';
                                echo '<td style="text-align:center;">'.htmlspecialchars($row['details']).'</td>';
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
</body>
</html>