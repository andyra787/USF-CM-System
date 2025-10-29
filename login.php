<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="faviconn.ico">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
        <link rel="stylesheet" href="css/login.css">
        <style>
            html, body {
                height: 100vh;
                margin: 0;
                padding: 0;
                overflow: hidden;
            }
        </style>
        
    <title>Iniciar sesión</title>

    
    
</head>
<body>
    <?php

    //learn from w3schools.com
    //Unset all the server side variables

    session_start();

    $_SESSION["user"]="";
    $_SESSION["usertype"]="";
    
    // Set the new timezone
    date_default_timezone_set('Asia/Kolkata');
    $date = date('Y-m-d');

    $_SESSION["date"]=$date;
    

    //import database
    include("connection.php");

    



    if($_POST){

        $email=$_POST['useremail'];
        $password=$_POST['userpassword'];
        
        $error='<label for="promter" class="form-label"></label>';

        $result= $database->query("select * from webuser where email='$email'");
        if($result->num_rows==1){
            $utype=$result->fetch_assoc()['usertype'];
            if ($utype=='p'){
                //TODO
                $checker = $database->query("select * from patient where pemail='$email' and ppassword='$password'");
                if ($checker->num_rows==1){


                    //   Patient dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='p';
                    
                    header('location: patient/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenciales incorrectas: Email o contraseña inválidos</label>';
                }

            }elseif($utype=='a'){
                //TODO
                $checker = $database->query("select * from admin where aemail='$email' and apassword='$password'");
                if ($checker->num_rows==1){


                    //   Admin dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='a';
                    
                    header('location: admin/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenciales incorrectas: correo electrónico o contraseña no válidos</label>';
                }


            }elseif($utype=='d'){
                //TODO
                $checker = $database->query("select * from doctor where docemail='$email' and docpassword='$password'");
                if ($checker->num_rows==1){


                    //   doctor dashbord
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='d';
                    header('location: doctor/index.php');

                }else{
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenciales incorrectas: correo electrónico o contraseña no válidos</label>';
                }

            }elseif($utype=='r'){
                // Si no está en webuser, buscar en recepcionista
                $checker = $database->query("select * from recepcionista where remail='$email' and rpassword='$password'");
                if ($checker->num_rows==1){
                    $_SESSION['user']=$email;
                    $_SESSION['usertype']='r';
                    header('location: recepcionista/index.php');
                    exit();
                } else {
                    $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">No encontramos ninguna cuenta con este email.</label>';
                }
            }
            
        }else{
            $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">No encontramos ninguna cuenta con este email.</label>';
        }






        
    }else{
        $error='<label for="promter" class="form-label">&nbsp;</label>';
    }

    ?>





    <div style="min-height:100vh;display:flex;justify-content:center;align-items:center;background:#f7f7f7;">
      <div style="background:#fff;padding:32px 28px 24px 28px;border-radius:18px;box-shadow:0 4px 24px rgba(0,0,0,0.10);width:350px;max-width:95vw;display:flex;flex-direction:column;align-items:center;">
        <img src="img/usf-Photoroom.png" alt="Logo USF" style="max-width:120px;">
        <p class="header-text" style="margin-bottom:8px;">¡Bienvenido/a de nuevo!</p>
        <p class="sub-text" style="margin-bottom:18px;">Iniciá sesión con tus datos para continuar</p>
        <form action="" method="POST" style="width:100%;">
          <label for="useremail" class="form-label" style="display:block;margin-bottom:4px;text-align:left;">Correo electrónico:</label>
          <input type="email" name="useremail" class="input-text" placeholder="Correo electrónico" required style="width:100%;margin-bottom:12px;">
          <label for="userpassword" class="form-label" style="display:block;margin-bottom:4px;text-align:left;">Contraseña:</label>
          <input type="Password" name="userpassword" class="input-text" placeholder="Contraseña" required style="width:100%;margin-bottom:12px;">
          <?php echo $error ?>
          <input type="submit" value="Ingresar" class="login-btn btn-primary btn" style="width:100%;margin-top:10px;">
        </form>
        <div style="margin-top:18px;text-align:center;">
          <!-- <label for="" class="sub-text" style="font-weight: 280;">¿No tenés una cuenta? </label>
          <a href="signup.php" class="hover-link1 non-style-link">Registrate</a> -->
        </div>
      </div>
    </div>
</body>
</html>
