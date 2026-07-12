<?php include("functions.php"); 
$user_type = "admin";?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Clan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/ico" href="assets/images/whatsapp.png" />
</head>

<body>

<div class="container">

    <!-- =================LOGIN IZQUIERDA ================= -->
    <div class="left-panel">
        <div id="loginBox">

            <img src="assets/images/whatsapp.png" class="logo">
            
            <h2>Es genial volver a verte.</h2>

            <?php echo display_error(); ?>
           
            <form action="login.php" method="POST">

                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="username" placeholder="Ingrese su usuario" required>
                </div>

                <div class="input-group">
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="Ingrese su contraseña" required>
                </div></div>

                <div class="input-group">
                <button type="submit" class="btn" name="login_btn">
                    Iniciar sesión
                </button></div>

            </form>
        </div>

        <!-- REGISTRO -->

        <div id="signupBox" class="hidden">

            <img src="assets/images/whatsapp.png" class="logo">
            <?php echo display_error(); ?>
            <h2>Crear una cuenta</h2>

            <form action="index.php" method="POST">

                <div class="form-group">
                    <label>Usuario</label>
                    <input type="text" name="username" placeholder="Ingrese un usuario" value="<?php echo $username; ?>" required>
                </div>

                <div class="form-group">
                    <label>Correo</label>
                    <input type="email" name="email" placeholder="Ingrese su correo" value="<?php echo $email; ?>" required>
                </div>

                <div class="form-group">
                    <label>Imagen perfil</label>
                    <select name="pic" id="pic" class="form-control-select" style="width:300px;  height: 40px;">
                    <option value="-1.jpg">Seleccione una imagen</option>
                    <option value="-1.jpg">imagen1</option>
                    <option value="1.jpg">imagen2</option>
                    <option value="2.png">imagen3</option>
			        </select>
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password_1" placeholder="Ingrese una contraseña" required>
                </div>

                <div class="form-group">
                    <label>Confirmar contraseña</label>
                    <input type="password" name="password_2" placeholder="Repita la contraseña" required>
                </div>

                <button type="submit" name="register_btn" class="btn">
                    Registrarse
                </button>

            </form>

        </div>

    </div>

    <!-- ================= DERECHA ================= -->

    <div class="right-panel">

        <!-- PANEL QR -->

        <div id="qrBox">

            <h2>Iniciar sesión con Código QR</h2>

            <img src="assets/images/whatsapp.jpg" class="qr">

            <p class="description">
                Inicia Sesión Escaneando este código QR desde en tu teléfono.
            </p>

            <a href="#" class="switch-link" onclick="showSignup(); return false;">
                ¿No tienes una cuenta? Crear cuenta
            </a>

        </div>

        <!-- PANEL BIENVENIDA -->

        <div id="welcomeBox" class="hidden">

            <h2>¡Bienvenido!</h2>

            <p class="description">

                Ya tienes una cuenta.

                <br><br>

                Inicia sesión para comenzar a chatear.

            </p>

            <button class="secondary-btn" onclick="showLogin()">

                Iniciar sesión

            </button>

        </div>

    </div>

</div>

<script>

function showSignup(){

    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("signupBox").classList.remove("hidden");
    document.getElementById("qrBox").classList.add("hidden");
    document.getElementById("welcomeBox").classList.remove("hidden");

}

function showLogin(){

    document.getElementById("signupBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
    document.getElementById("welcomeBox").classList.add("hidden");
    document.getElementById("qrBox").classList.remove("hidden");

}

</script>

</body>

</html>