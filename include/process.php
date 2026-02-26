<?php
   include('config.php');
	$error  = array();
	$res    = array();
	$success = "";
	if(isset($_REQUEST['action']) && $_REQUEST['action'] == "addCar")
	{
		if(empty($_POST['marca']))
		{
			$error[] = "El campo de marca es obligatorio";	
		}
		if(empty($_POST['modelo']))
		{
			$error[] = "El campo de modelo es obligatorio";	
		}
		if(empty($_POST['anio']))
		{
			$error[] = "El campo de año es obligatorio";	
		}
		if(empty($_POST['color']))
		{
			$error[] = "El campo de color es obligatorio";	
		}
		if(empty($_POST['vin']))
		{
			$error[] = "El campo de vin es obligatorio";	
		}

		if(count($error)>0)
		{
			$resp['msg']    = $error;
			$resp['status'] = false;	
			echo json_encode($resp);
			exit;
		}

		  $sqlQuery = "INSERT INTO 	autos(marca, modelo, año, color, vin)
		  VALUES(:marca,:modelo,:anio,:color,:vin)";		   
		  $run = $db_con->prepare($sqlQuery);
		  $run->bindParam(':marca', $_POST['marca'], PDO::PARAM_STR);  
		  $run->bindParam(':modelo', $_POST['modelo'], PDO::PARAM_STR); 
		  $run->bindParam(':anio', $_POST['anio'], PDO::PARAM_STR); 
		  $run->bindParam(':color', $_POST['color'], PDO::PARAM_STR); 
		  $run->bindParam(':vin', $_POST['vin'], PDO::PARAM_STR);  
		  $run->execute(); 	
		  
		  $resp['msg']    = "Has añadido el coche con éxito";
		  $resp['status'] = true;	
		   echo json_encode($resp);
			exit;	 
		 
		
	}
	else if(isset($_REQUEST['action']) && $_REQUEST['action'] == "editCar")
	{
		
		if(empty($_POST['marca']))
		{
			$error[] = "El campo de marca es obligatorio";	
		}
		if(empty($_POST['modelo']))
		{
			$error[] = "El campo de modelo es obligatorio";	
		}
		if(empty($_POST['anio']))
		{
			$error[] = "El campo de año es obligatorio";	
		}
		if(empty($_POST['color']))
		{
			$error[] = "El campo de color es obligatorio";	
		}
		if(empty($_POST['vin']))
		{
			$error[] = "El campo de vin es obligatorio";	
		}

		if(count($error)>0)
		{
			$resp['msg']    = $error;
			$resp['status'] = false;	
			echo json_encode($resp);
			exit;
		}
		
		  $sqlQuery = "UPDATE autos SET marca = :marca, 
            modelo  = :modelo, 
            año  = :anio,
			color = :color,  
            vin = :vin
            WHERE id = :id";
		  $run = $db_con->prepare($sqlQuery);
		  $run->bindParam(':marca', $_POST['marca'], PDO::PARAM_STR);  
		  $run->bindParam(':modelo', $_POST['modelo'], PDO::PARAM_STR); 
		  $run->bindParam(':anio', $_POST['anio'], PDO::PARAM_STR); 
		  $run->bindParam(':color', $_POST['color'], PDO::PARAM_STR);
		  $run->bindParam(':vin', $_POST['vin'], PDO::PARAM_STR);
		  $run->bindParam(':id', $_POST['id'], PDO::PARAM_INT);
		  $run->execute(); 
		  $resp['msg']    = "El coche ha sido actualziado correctamente";
		  $resp['status'] = true;	
		  echo json_encode($resp);
		   exit; 	
	}
	else if(isset($_REQUEST['action']) && $_REQUEST['action'] == "deleteCar")
	{
		  $sqlQuery = "DELETE FROM autos WHERE id =  :id";
	      $run = $db_con->prepare($sqlQuery);
	      $run->bindParam(':id', $_POST['id'], PDO::PARAM_INT);   
	      $run->execute();
		  $resp['status'] = true;
		  $resp['msg'] = "El coche ha sido eliminado con éxito";
		  echo json_encode($resp);
                  exit;
		  
	}
	else if(isset($_REQUEST['action']) && $_REQUEST['action'] == "listCar")
	{
	    $statement = $db_con->prepare("select * from autos where id > :id");
        $statement->execute(array(':id' => 0));
		$row = $statement->fetchAll(PDO::FETCH_ASSOC);
		echo "<pre>";
		print_r($row);
		echo "</pre>";
	}

?>
