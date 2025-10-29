<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["usertype"] != 'a') {
    header("location: ../login.php");
    exit();
}
include("../connection.php");
// CRUD actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = trim($_POST['name']);
        if ($name !== '') {
            $stmt = $database->prepare("INSERT INTO specialties (sname) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
        }
    } elseif (isset($_POST['edit'])) {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        if ($name !== '') {
            $stmt = $database->prepare("UPDATE specialties SET sname=? WHERE id=?");
            $stmt->bind_param("si", $name, $id);
            $stmt->execute();
        }
    } elseif (isset($_POST['delete'])) {
        $id = intval($_POST['id']);
        // Borra el registro
        $stmt = $database->prepare("DELETE FROM specialties WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // --- Ajustar AUTO_INCREMENT para que el siguiente id sea MAX(id)+1 (o 1 si quedó vacío) ---
        $res = $database->query("SELECT COALESCE(MAX(id), 0) AS maxid FROM specialties");
        if ($res) {
            $row = $res->fetch_assoc();
            $next = intval($row['maxid']) + 1; // si no hay filas, next = 1
            // Ejecutar ALTER TABLE para fijar el siguiente AUTO_INCREMENT
            $database->query("ALTER TABLE specialties AUTO_INCREMENT = $next");
        }
    }

    header("Location: specialties.php");
    exit();
}


// Fetch all specialties
$specialties = $database->query("SELECT * FROM specialties ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <meta charset="UTF-8">
    <title>Especialidades</title>
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .sub-table input[type="text"] {
            width: 90%;
            padding: 6px;
            border-radius: 4px;
            border: 1px solid #e9ecef;
        }
        .sub-table button {
            margin-right: 5px;
        }
    </style>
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
                    <td class="menu-btn menu-icon-dashbord">
                        <a href="index.php" class="non-style-link-menu"><div><p class="menu-text">Panel</p></a></div>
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
                    <td class="menu-btn menu-icon-specialty menu-active">
                        <a href="specialties.php" class="non-style-link-menu non-style-link-menu-active"><div><p class="menu-text">Especialidades</p></a></div>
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
            <table border="0" width="100%" style=" border-spacing: 0;margin:0;padding:0;margin-top:25px; " >
                <tr>
                    <td width="13%">
                        <a href="index.php" ><button  class="login-btn btn-primary-soft btn btn-icon-back"  style="padding-top:11px;padding-bottom:11px;margin-left:20px;width:125px"><font class="tn-in-text">Volver</font></button></a>
                    </td>
                    <td>
                        <form method="POST" class="header-search" style="margin-bottom:0;">
                            <input type="text" name="name" class="input-text header-searchbar" placeholder="Nueva especialidad" required>
                            <input type="submit" name="add" value="Agregar" class="login-btn btn-primary btn" style="margin-left:10px;">
                        </form>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top:30px;">
                        <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Todas las especialidades (<?php echo $specialties->num_rows; ?>)</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <center>
                        <div class="abc scroll">
                        <table width="93%" class="sub-table scrolldown" border="0">
                            <thead>
                                <tr>
                                    <th class="table-headin">ID</th>
                                    <th class="table-headin">Nombre</th>
                                    <th class="table-headin">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($specialties->num_rows==0): ?>
                                    <tr>
                                        <td colspan="3">
                                            <br><br><br><br>
                                            <center>
                                            <br>
                                            <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">¡No se encontraron especialidades!</p>
                                            </center>
                                            <br><br><br><br>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php while($row = $specialties->fetch_assoc()): ?>
                                    <tr>
                                        <form method="POST" style="display:contents;">
                                            <td><?= $row['id'] ?></td>
                                            <td>
                                                <input type="text" name="name" value="<?= htmlspecialchars($row['sname']) ?>" required>
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            </td>
                                            <td>
                                                <button type="submit" name="edit" class="login-btn btn-primary-soft btn">Editar</button>
                                                <button type="submit" name="delete" class="login-btn btn-primary-soft btn" onclick="return confirm('¿Eliminar especialidad?')">Eliminar</button>
                                            </td>
                                        </form>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        </div>
                        </center>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
