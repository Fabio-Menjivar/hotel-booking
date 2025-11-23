<html>
<head>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css"/>
</head>
<body>

<div class="container">
    <div class="card card-container">
        <img id="profile-img" class="profile-img-card" src="img/htl.png"/>
        
        <br>
        <div class="result">
            <?php
            if (isset($_GET['vacio'])){
                echo '<div class="alert alert-danger">Ingrese nombre de usuario o contraseña</div>';
            } elseif (isset($_GET['errorInicio'])){
                echo '<div class="alert alert-danger">El nombre de usuario o la contraseña no coinciden</div>';
            } ?>
        </div>
        <form class="form-signin" data-toggle="validator" action="ajax.php" method="post">
            <div class="row">
                <div class="form-group col-lg-12">
                    <label>Nombre de usuario o correo</label>
                    <input type="text" name="email" class="form-control" placeholder="" required
                           data-error="Ingrese nombre de usuario o correo">
                    <div class="help-block with-errors"></div>
                </div>
                <div class="form-group col-lg-12">
                    <label>Contraseña</label>
                    <input type="password" name="contrasena" class="form-control" placeholder="" required
                           data-error="Ingrese contraseña">
                    <div class="help-block with-errors"></div>
                </div>
            </div>

            <button class="btn btn-lg btn-success btn-block btn-signin" type="submit" name="login">INICIAR SESIÓN</button>

        </form>
    </div>
</div>

<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/validator.min.js"></script>
</body>
</html>