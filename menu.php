
<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <div class="profile-sidebar">
        <div class="profile-userpic">
            <img src="img/user.png" class="img-responsive" alt="">
        </div>
        <div class="profile-usertitle">
            <div class="profile-usertitle-name"><?php echo $usuario['nombre'];?></div>
            <div class="profile-usertitle-status"><span class="indicator label-success"></span>Gerente</div>
        </div>
        <div class="clear"></div>
    </div>
    <div class="divider"></div>
    <ul class="nav menu">
    <?php 
    if (isset($_GET['dashboard'])){ ?>
            <li class="active">
                <a href="index.php?dashboard"><em class="fa fa-dashboard">&nbsp;</em>
                    Panel Principal
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?dashboard"><em class="fa fa-dashboard">&nbsp;</em>
                    Panel Principal
                </a>
            </li>
        <?php }
        if (isset($_GET['reservacion'])){ ?>
            <li class="active">
            <a href="index.php?reservacion"><em class="fa fa-calendar">&nbsp;</em>
                    Reservas
                </a>
            </li>
        <?php } else{?>
            <li>
            <a href="index.php?reservacion"><em class="fa fa-calendar">&nbsp;</em>
                    Reservas
                </a>
            </li>
        <?php }
        if (isset($_GET['Administrar Habitaciones'])){ ?>
            <li class="active">
                <a href="index.php?Administrar_Habitaciones"><em class="fa fa-bed">&nbsp;</em>
                    Administrar Habitaciones
                </a>
            </li>
        <?php } else{?>
            <li>
            <a href="index.php?Administrar_Habitaciones"><em class="fa fa-bed">&nbsp;</em>
                    Administrar Habitaciones
                </a>
            </li>
        <?php }
        if (isset($_GET['quejas'])){ ?>
            <li class="active">
                <a href="index.php?quejas"><em class="fa fa-comments">&nbsp;</em>
                    Quejas
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?quejas"><em class="fa fa-comments">&nbsp;</em>
                    Quejas
                </a>
            </li>
        <?php }
        if (isset($_GET['acerca_de'])){ ?>
            <li class="active">
                <a href="index.php?acerca_de"><em class="fa fa-users">&nbsp;</em>
                    Acerca de
                </a>
            </li>
        <?php } else{?>
            <li>
                <a href="index.php?acerca_de"><em class="fa fa-users">&nbsp;</em>
                    Acerca de
                </a>
            </li>
        <?php }
        ?>
        
    </ul>
</div>