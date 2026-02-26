<?php
include_once("header.php");
include_once("include/config.php");
$fetch_student_info = $db_con->prepare("select * from autos where id = :id");
$fetch_student_info->execute(array(':id' => $_GET['id']));
$list = $fetch_student_info->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="container mt-6">
        <div class="box">
                <div id="formcontrols" class="tab-pane active">

                    <div class="alert" id="error-msg">

                    </div>

                    <div class="alert alert-success" id="success-msg">

                    </div>

                    <form id="edit-car-form">
                        <input type="hidden" name="id" value="<?php echo $list[0]['id']; ?>">

                        <div class="field">
                            <label class="label">Modelo</label>
                            <div class="control">
                            <input class="input" type="text" name="modelo" value="<?php echo $list[0]['modelo']; ?>" placeholder="Seat" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Marca</label>
                            <div class="control">
                            <input class="input" type="text" name="marca" value="<?php echo $list[0]['marca']; ?>" placeholder="León" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Año</label>
                            <div class="control">
                            <input class="input" type="number" name="año" value="<?php echo $list[0]['año']; ?>" placeholder="2005" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">Color</label>
                            <div class="control">
                            <input class="input" type="text" name="color" value="<?php echo $list[0]['color']; ?>" placeholder="Granate" required>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label">VIN</label>
                            <div class="control">
                            <input class="input" type="text" name="vin" value="<?php echo $list[0]['vin']; ?>" placeholder="JN1BY1AP3EM572895" required>
                            </div>
                        </div>

                        <div class="field is-grouped">
                            <div class="control">
                            <button class="button is-primary" type="button" id="editCar">Guardar</button>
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