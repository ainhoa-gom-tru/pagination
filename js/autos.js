$(function()
{
	$('#addCar').click(function(event){
		event.preventDefault();
		$.post('include/process.php?action=addCar',$('#add-car-form').serialize(),function(resp)
		{
			if (resp['status'] == true)
			{
				$("#success-msg").html(resp['msg']);
				$("#success-msg").show();
				setTimeout(function()
				{ 
				location.href = "index.php";
				 },4000);
			}
			else
			{
				var htm = '<button data-dismiss="alert" class="close" type="button">×</button>';
				$.each(resp['msg'],function(index,val){
					htm += val+" <br>";
					});
				$("#error-msg").html(htm);
				$("#error-msg").show();	
				$(this).prop('disabled',false);
			}
		},'json');
	});
	
	
	
	$('#editCar').click(function(event){
		event.preventDefault();
		$.post('include/process.php?action=editCar',$('#edit-car-form').serialize(),function(resp)
		{
			if (resp['status'] == true)
			{
				$("#success-msg").html(resp['msg']);
				$("#success-msg").show();
				setTimeout(function()
				{ 
				location.href = "index.php";
				 },4000);
			}
			else
			{
				var htm = '<button data-dismiss="alert" class="close" type="button">×</button>';
				$.each(resp['msg'],function(index,val){
					htm += val+" <br>";
					});
				$("#error-msg").html(htm);
				$("#error-msg").show();	
				$(this).prop('disabled',false);
			}
		},'json');
	});
	
	
	
	
	
			$.post("pagination.php?page=1", function(data) {
			var htm = "";
			var resp = jQuery.parseJSON(data);
			if(resp['rec'].length>0)
			{
				for(var i = 0 ; i<resp['rec'].length ; i++) {
					var sid =  resp['rec'][i]['id'];
			 htm  +='<tr id="row_num_'+sid+'">';
			 htm  +='<td>'+resp['rec'][i]['marca']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['modelo']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['año']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['color']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['vin']+'</td>';
			 htm += '<td>';
			 htm += '<a class="button is-success is-small" href="editCar.php?id='+sid+'">';
			 htm += '<span class="icon"><i class="fas fa-edit"></i></span></a> ';
			 htm += '<a class="button is-danger is-small" onclick="getCarId('+sid+')" href="javascript:void(0)">';
			 htm += '<span class="icon"><i class="fas fa-trash"></i></span></a>';
			 htm += '</td>';
				}
				
			}
			else
			{
			 htm  +='<td></td>';
			 htm  +='<td colspan="3"> No hay coches todavia</td>';
			 htm  +='<td></td>';
			
			}
			jQuery("#target-content").html(htm);
			jQuery("#append-pagination").html(resp['pagination']);

});

   // jQuery("#pagination li").live('click',function(e){
	   $("#append-pagination").on( "click", ".pagination a", function (e){
    e.preventDefault();
        jQuery("#target-content").html('loading...');
        jQuery("#pagination li").removeClass('active');
        jQuery(this).addClass('active');
       // var pageNum = this.id;
	    var pageNum = $(this).attr("data-page");
		
		$.post("pagination.php?page=" + pageNum, function(data) {
			var htm = "";
			var resp = jQuery.parseJSON(data);
			if(resp['rec'].length>0)
			{
				for(var i = 0 ; i<resp['rec'].length ; i++) {
					var sid =  resp['rec'][i]['id'];
			 htm  +=' <tr id="row_num_'+sid+'">';
			 htm  +='<td>'+resp['rec'][i]['marca']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['modelo']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['año']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['color']+'</td>';
			 htm  +='<td>'+resp['rec'][i]['vin']+'</td>';
			 htm += '<td>';
			 htm += '<a class="button is-success is-small" href="editCar.php?id='+sid+'">';
			 htm += '<span class="icon"><i class="fas fa-edit"></i></span></a> ';
			 htm += '<a class="button is-danger is-small" onclick="getCarId('+sid+')" href="javascript:void(0)">';
			 htm += '<span class="icon"><i class="fas fa-trash"></i></span></a>';
			 htm += '</td>';
				}
				
			}
			else
			{
			 htm  +='<td></td>';
			 htm  +='<td colspan="3"> No record Found</td>';
			 htm  +='<td></td>';
			
			}
			jQuery("#target-content").html(htm);
			jQuery("#append-pagination").html(resp['pagination']);
			
});

       
    });
});


function getCarId(id)
{
	var result = confirm("¿Quieres eliminar este coche?");
	var id = "id="+id;
    if (result) {
		
		$.post('include/process.php?action=deleteCar',id,function(resp)
		{
			if (resp['status'] == true)
			{
				$("#row_num_"+id).html('');
				$("#success-msg").html(resp['msg']);
				$("#success-msg").show();
			}
			else
			{
				$("#error-msg").html(htm);
				$("#error-msg").show();	
			}
		},'json');
    }	
}

