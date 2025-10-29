<?php
session_start();
if(!isset($_SESSION["user"]) || $_SESSION["usertype"]!='r'){
    header("location: ../login.php");
    exit();
}else{
    $useremail=$_SESSION["user"];
}
 require_once("../connection.php");
 $userrow = $database->query("select * from recepcionista where remail='$useremail'");
       $userfetch=$userrow->fetch_assoc();
       $userid= $userfetch["rid"];
       $username=$userfetch["rname"];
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
                                    <p class="profile-title"><?php echo substr($username,0,13)  ?>..</p>
                                    <p class="profile-subtitle"><?php echo substr($useremail,0,22)  ?></p>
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
                    <td class="menu-btn menu-icon-home menu-active menu-icon-home-active">
                        <a href="salas.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Salas</p></a></div>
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
                    <!-- Se elimina el botón de agregar sala para recepcionista -->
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
                                echo '<span style="color: #888;">Solo vista</span></td>';
                                echo '</tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            </center>
            <?php
            // Se elimina la lógica de agregar, editar y eliminar salas para recepcionista
            ?>
        </div>
    </div>
</body>
</html>
