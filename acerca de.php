<?php
?>

<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#">
                    <em class="fa fa-home"></em>
                </a></li>
            <li class="active">Acerca de</li>
        </ol>
    </div>

    <br>

    <div class="row">
        <div class="col-lg-12">
            <div id="success"></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Integrantes del Equipo</div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" cellspacing="0" width="100%" id="integrantes">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>Carnet</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Jesús Enrique Martínez Juárez</td>
                                    <td>27-0637-2025</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Ricardo Fabio Menjívar Chávez</td>
                                    <td>17-0613-2024</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Jeffry Daniel Portillo Márquez</td>
                                    <td>25-0778-2024</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Marvin Daniel Rodríguez Deleon</td>
                                    <td>17-0801-2024</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>Kennya Johana Ruiz Girón</td>
                                    <td>25-1194-2021</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>Abner Esau Vásquez Días</td>
                                    <td>25-3426-2022</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#integrantes').DataTable({
            responsive: true,
            "searching": false,
            "lengthChange": false,
            "info": false,
            "paging": false,
            "ordering": false
        });
    });
</script>