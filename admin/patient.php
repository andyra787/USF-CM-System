<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
        
    <title>Pacientes</title>
    <?php
    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
        }

    }else{
        header("location: ../login.php");
    }
    
    

    //import database
    require_once("../connection.php");

    
    ?>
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
                    <td class="menu-btn menu-icon-patient  menu-active menu-icon-patient-active">
                        <a href="patient.php" class="non-style-link-menu  non-style-link-menu-active"><div><p class="menu-text">Pacientes</p></a></div>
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
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; ">
                <tr >
                    <td width="13%">

                    <a href="patient.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Volver</font></button></a>
                        
                    </td>
                    <td>
                        
                        <form action="" method="get" class="header-search" id="formPacientesAdmin">
                            <input type="search" name="search" class="input-text header-searchbar" placeholder="Buscar nombre o correo de paciente" list="patient" value="<?php echo isset($_GET['search'])?htmlspecialchars($_GET['search']):''; ?>">&nbsp;&nbsp;
                            <?php
                                echo '<datalist id="patient">';
                                $list11 = $database->query("select pname,pemail from patient;");
                                for ($y=0;$y<$list11->num_rows;$y++){
                                    $row00=$list11->fetch_assoc();
                                    $d=$row00["pname"];
                                    $c=$row00["pemail"];
                                    echo "<option value='$d'><br/>";
                                    echo "<option value='$c'><br/>";
                                }
                                echo ' </datalist>';
                            ?>
                            <input type="Submit" value="Buscar" class="login-btn btn-primary btn" style="padding-left: 25px;padding-right: 25px;padding-top: 10px;padding-bottom: 10px;">
                            <a href="#" id="exportCsvBtn" class="non-style-link"><button type="button" class="login-btn btn-primary-soft btn" style="margin-left:10px;padding-left: 15px;padding-right: 15px;">Exportar CSV</button></a>
                        </form>
                        <script>
                        (function(){
                            var btn = document.getElementById('exportCsvBtn');
                            var form = document.getElementById('formPacientesAdmin');
                            if(btn && form){
                                btn.addEventListener('click', function(e){
                                    e.preventDefault();
                                    var params = new URLSearchParams(new FormData(form));
                                    for (const [key, value] of params.entries()) {
                                        if (!value) params.delete(key);
                                    }
                                    var url = 'exportar_pacientes.php?' + params.toString();
                                    window.location.href = url;
                                });
                            }
                        })();
                        </script>
                        
                    </td>
                    <td width="15%">
                        <p style="font-size: 14px;color: rgb(119, 119, 119);padding: 0;margin: 0;text-align: right;">
                            Fecha de hoy
                        </p>
                        <p class="heading-sub12" style="padding: 0;margin: 0;">
                            <?php 
                        date_default_timezone_set('Asia/Kolkata');

                        $date = date('Y-m-d');
                        echo $date;
                        ?>
                        </p>
                    </td>
                    <td width="10%">
                        <button  class="btn-label"  style="display: flex;justify-content: center;align-items: center;"><img src="../img/calendar.svg" width="100%"></button>
                    </td>


                </tr>
               
                
                <tr>
                    <td colspan="2" style="padding-top:10px;">
                        <p class="heading-main12" style="margin-left: 45px;font-size:18px;color:rgb(49, 49, 49)">Todos los pacientes (<?php echo $list11->num_rows; ?>)</p>
                    </td>
                    <td colspan="2" style="text-align:right;padding-top:10px;padding-right:40px;">
                        <a href="?action=add" class="non-style-link"><button class="login-btn btn-primary btn">Agregar paciente</button></a>
                    </td>
                </tr>
                <?php
                    $sqlmain = "select * from patient order by pid desc";
                    if(isset($_GET['search']) && $_GET['search']!=""){
                        $keyword = $database->real_escape_string($_GET['search']);
                        $sqlmain = "select * from patient where pemail='$keyword' or pname='$keyword' or pname like '$keyword%' or pname like '%$keyword' or pname like '%$keyword%' order by pid desc";
                    }
                ?>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="93%" class="sub-table scrolldown"  style="border-spacing:0;">
                        <thead>
                        <tr>
                               
                                <th class="table-headin">
                                    Nombre
                                </th>
                                <th class="table-headin">
                                    CI
                                </th>
                                <th class="table-headin">
                                    Teléfono
                                </th>
                                <th class="table-headin">
                                    Correo electrónico
                                </th>
                                <th class="table-headin">
                                    Fecha de nacimiento
                                </th>
                                <th class="table-headin">
                                    
                                    Eventos
                                    </th>
                                </tr>
                        </thead>
                        <tbody>
                        
                            <?php

                                
                                $result= $database->query($sqlmain);
                                if($result->num_rows==0){
                                    echo '<tr><td colspan="7">'
                                        .'<br><br><br><br>'
                                        .'<center>'
                                        .'<p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Sin registros de pacientes.</p>'
                                        .'<a class="non-style-link" href="patient.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostrar todos los pacientes &nbsp;</button></a>'
                                        .'</center>'
                                        .'<br><br><br><br>'
                                        .'</td></tr>';
                                } else {
                                    for ($x=0; $x<$result->num_rows; $x++){
                                        $row=$result->fetch_assoc();
                                        $pid=$row["pid"];
                                        $name=$row["pname"];
                                        $email=$row["pemail"];
                                        $nic=$row["pnic"];
                                        $dob=$row["pdob"];
                                        $tel=$row["ptel"];
                                        echo '<tr>';
                                        echo '<td>'.htmlspecialchars($name).'</td>';
                                        echo '<td>'.htmlspecialchars($nic).'</td>';
                                        echo '<td>'.htmlspecialchars($tel).'</td>';
                                        echo '<td>'.htmlspecialchars($email).'</td>';
                                        echo '<td>'.htmlspecialchars($dob).'</td>';
                                        echo '<td style="text-align:center;">';
                                        echo '<a href="?action=view&id='.$pid.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Ver</font></button></a>';
                                        echo '&nbsp;';
                                        echo '<a href="?action=edit&id='.$pid.'" class="non-style-link"><button  class="btn-primary btn button-icon btn-edit"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;background-color:#2ecc71;"><font class="tn-in-text">Editar</font></button></a>';
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                }
                            ?>
                            </tbody>
                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>
    <?php 
    if(isset($_GET["action"]) && $_GET["action"]=="add"){
        // Formulario para agregar paciente
        echo '
        <style>
        .popup-scrollable {
            max-height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        </style>
        <div id="popup1" class="overlay">
            <div class="popup popup-scrollable" style="margin-top: 0px;">
                <center>
                    <a class="close" href="patient.php">&times;</a>
                    <div class="content"></div>
                    <div style="display: flex;justify-content: center;">
                        <form action="patient.php" method="post" class="add-new-form">
                            <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                                <tr>
                                    <td colspan="2"><p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500; margin-top: 25px;">Agregar nuevo paciente</p><br></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="name" class="form-label">Nombre:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="pname" class="input-text" placeholder="Nombre completo" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pemail" class="form-label">Correo electrónico:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="email" name="pemail" class="input-text" placeholder="Correo electrónico" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pnic" class="form-label">CI:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="pnic" class="input-text" placeholder="CI" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="ptel" class="form-label">Teléfono:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="ptel" class="input-text" placeholder="Teléfono" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="paddress" class="form-label">Dirección:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="paddress" class="input-text" placeholder="Dirección" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pdob" class="form-label">Fecha de nacimiento:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="date" name="pdob" class="input-text" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="position:sticky;bottom:0;background:#fff;z-index:2;padding-bottom:10px;">
                                        <input type="reset" value="Limpiar" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="submit" name="add_patient" value="Agregar" class="login-btn btn-primary btn">
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </center>
                <br><br>
            </div>
        </div>';
    } elseif(isset($_POST["add_patient"])) {
        // Procesar alta de paciente
        $pname = $_POST["pname"];
        $pemail = $_POST["pemail"];
        $pnic = $_POST["pnic"];
        $ptel = $_POST["ptel"];
        $paddress = $_POST["paddress"];
        $pdob = $_POST["pdob"];
        // Contraseña temporal (puede cambiarse luego)
        $password = 'temporal123';
        $hashed_password = md5($password);
        $stmt = $database->prepare("INSERT INTO patient (pemail, pname, pnic, ptel, paddress, pdob, ppassword) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $pemail, $pname, $pnic, $ptel, $paddress, $pdob, $hashed_password);
        $stmt->execute();
        // Registrar en el log
        log_activity($database, $_SESSION["user"], 'a', 'crear paciente', 'Paciente creado: '.$pname.' ('.$pemail.')');
        echo '<script>window.location.href="patient.php";</script>';
        exit();

    } elseif(isset($_GET["action"]) && $_GET["action"]=="edit" && isset($_GET["id"])) {
        $id=$_GET["id"];
        $sqlmain= "select * from patient where pid='$id'";
        $result= $database->query($sqlmain);
        $row=$result->fetch_assoc();
        $name=$row["pname"];
        $email=$row["pemail"];
        $nic=$row["pnic"];
        $dob=$row["pdob"];
        $tele=$row["ptel"];
        $address=$row["paddress"];
        echo '
        <style>
        .popup-scrollable {
            max-height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        </style>
        <div id="popup1" class="overlay">
            <div class="popup popup-scrollable" style="margin-top: 0px;">
                <center>
                    <a class="close" href="patient.php">&times;</a>
                    <div class="content"></div>
                    <div style="display: flex;justify-content: center;">
                        <form action="patient.php" method="post" class="add-new-form">
                            <input type="hidden" name="edit_id" value="'.$id.'">
                            <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                                <tr>
                                    <td colspan="2"><p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500; margin-top: 25px;">Editar paciente</p><br></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="name" class="form-label">Nombre:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="pname" class="input-text" value="'.$name.'" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pemail" class="form-label">Correo electrónico:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="email" name="pemail" class="input-text" value="'.$email.'" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pnic" class="form-label">CI:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="pnic" class="input-text" value="'.$nic.'" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="ptel" class="form-label">Teléfono:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="ptel" class="input-text" value="'.$tele.'" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="paddress" class="form-label">Dirección:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="text" name="paddress" class="input-text" value="'.$address.'" required></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><label for="pdob" class="form-label">Fecha de nacimiento:</label></td>
                                </tr>
                                <tr>
                                    <td class="label-td" colspan="2"><input type="date" name="pdob" class="input-text" value="'.$dob.'" required></td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="position:sticky;bottom:0;background:#fff;z-index:2;padding-bottom:10px;">
                                        <input type="reset" value="Restablecer" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <input type="submit" name="edit_patient" value="Guardar cambios" class="login-btn btn-primary btn">
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </center>
                <br><br>
            </div>
        </div>';
    } elseif(isset($_POST["edit_patient"])) {
        $id = $_POST["edit_id"];
        $pname = $_POST["pname"];
        $pemail = $_POST["pemail"];
        $pnic = $_POST["pnic"];
        $ptel = $_POST["ptel"];
        $paddress = $_POST["paddress"];
        $pdob = $_POST["pdob"];
        $stmt = $database->prepare("UPDATE patient SET pname=?, pemail=?, pnic=?, ptel=?, paddress=?, pdob=? WHERE pid=?");
        $stmt->bind_param("ssssssi", $pname, $pemail, $pnic, $ptel, $paddress, $pdob, $id);
        $stmt->execute();
        // Registrar en el log
        log_activity($database, $_SESSION["user"], 'a', 'editar paciente', 'Paciente editado ID: '.$id.' - '.$pname);
        echo '<script>window.location.href="patient.php";</script>';
        exit();
    } else if(isset($_GET["id"])) {
        $id=$_GET["id"];
        $sqlmain= "select * from patient where pid='$id'";
        $result= $database->query($sqlmain);
        $row=$result->fetch_assoc();
        $name=$row["pname"];
        $email=$row["pemail"];
        $nic=$row["pnic"];
        $dob=$row["pdob"];
        $tele=$row["ptel"];
        $address=$row["paddress"];
        echo '
        <div id="popup1" class="overlay">
                <div class="popup" style="margin-top: 0px;">
                <center>
                    <a class="close" href="patient.php">&times;</a>
                    <div class="content"></div>
                    <div style="display: flex;justify-content: center;">
                    <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        <tr>
                            <td><p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Detalles del paciente</p><br><br></td>
                        </tr>
                        <tr><td class="label-td" colspan="2"><label for="name" class="form-label">ID Paciente: </label></td></tr>
                        <tr><td class="label-td" colspan="2">P-'.$id.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="name" class="form-label">Nombre: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$name.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="Email" class="form-label">Email: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$email.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="nic" class="form-label">CI: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$nic.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="Tele" class="form-label">Teléfono: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$tele.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="spec" class="form-label">Dirección: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$address.'<br><br></td></tr>
                        <tr><td class="label-td" colspan="2"><label for="name" class="form-label">Fecha de nacimiento: </label></td></tr>
                        <tr><td class="label-td" colspan="2">'.$dob.'<br><br></td></tr>
                        <tr><td colspan="2"><a href="patient.php"><input type="button" value="OK" class="login-btn btn-primary-soft btn" ></a></td></tr>
                    </table>
                    </div>
                </center>
                <br><br>
        </div>
        </div>';
    }

?>
</div>

</body>
</html>