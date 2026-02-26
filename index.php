<?php
include_once("header.php");
include_once("include/config.php");
?>
<div class="container" style="margin-top:50px">
    <div class="row">
        <div class="notification is-danger" id="error-msg" style="display:none;"></div>

        <br>

        <div class="notification is-success" id="success-msg" style="display:none;"></div>

        </div>
        <br>
        <br>
        <a id="add-car-btn" class="button is-primary" href="addCar.php" style="float:right">
            <span class="icon"><i class="fas fa-plus"></i></span>
            <span>Añadir Coche</span>
        </a>

        <div class="widget widget-table action-table">

            <div class="widget-header"><i class="icon-th-list"></i>
                <h3>Tabla Coches</h3>

            </div>
            <!-- /widget-header -->
            <div class="widget-content">
                <table class="table is-striped is-bordered is-fullwidth">
                    <thead>
                    <tr>
                        <th> Marca</th>
                        <th> Modelo</th>
                        <th> Año</th>
                        <th> Color</th>
                        <th> VIN</th>
                        <th class="td-actions"></th>
                    </tr>
                    </thead>
                    <tbody id="target-content">
                    </tbody>
                </table>

            </div>

            <div id="append-pagination">
            </div>

            <!-- /widget-content -->
        </div>
    </div>
</div>

<!-- Button to trigger modal -->
<?php include_once("footer.php"); ?>