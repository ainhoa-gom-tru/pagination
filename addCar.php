<?php include_once("header.php"); ?>
    <div class="container mt-6">
        <div class="box">
                <div id="formcontrols" class="tab-pane active">

                    <div class="notification is-danger" id="error-msg" style="display:none;"></div>
                    <div class="notification is-success" id="success-msg" style="display:none;"></div>

                    <form id="add-car-form" method="post">
                        <div class="field">
                            <label class="label" for="marca">Marca</label>
                            <div class="control">
                                <input class="input" type="text" name="marca" id="marca" placeholder="Seat" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="modelo">Modelo</label>
                            <div class="control">
                                <input class="input" type="text" name="modelo" id="modelo" placeholder="León" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="anio">Año</label>
                            <div class="control">
                                <input class="input" type="number" name="anio" id="anio" placeholder="2005" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="color">Color</label>
                            <div class="control">
                                <input class="input" type="text" name="color" id="color" placeholder="Azul">
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="vin">VIN</label>
                            <div class="control">
                                <input class="input" type="text" name="vin" id="vin" placeholder="JN1BY1AP3EM572895">
                            </div>
                        </div>

                        <div class="field is-grouped">
                            <div class="control">
                                <button class="button is-primary" type="button" id="addCar">Guardar</button>
                            </div>
                            <div class="control">
                                <a class="button is-light" href="index.php">Cancelar</a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>


<?php include_once("footer.php"); ?>
