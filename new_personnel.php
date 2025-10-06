<?php
if(!isset($conn)){
	include 'db_connect.php' ;
}
?>
<div class="col-lg-12">
	<div class="card">
		<div class="card-body">
			<form action="" id="manage_staff">
				<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
				<div class="row">
					<div class="col-md-6 border-right">
						<b class="text-muted">Personal Information</b>
						<div class="form-group">
							<label for="" class="control-label">First Name</label>
							<input type="text" name="firstname" class="form-control form-control-sm" required value="<?php echo isset($firstname) ? $firstname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Middle Name</label>
							<input type="text" name="middlename" class="form-control form-control-sm"  value="<?php echo isset($middlename) ? $middlename : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Last Name</label>
							<input type="text" name="lastname" class="form-control form-control-sm" required value="<?php echo isset($lastname) ? $lastname : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Job Title</label>
							<input type="text" name="jobtitle" class="form-control form-control-sm" required value="<?php echo isset($jobtitle) ? $jobtitle : '' ?>">
						</div>
						<div class="form-group">
							<label class="control-label">Department</label>
							<textarea name="department" id="" cols="30" rows="4" class="form-control" required><?php echo isset($department) ? $department : '' ?></textarea>
						</div>
					</div>
					<div class="col-md-6">
                    <b class="text-muted">Equipment Credentials</b>
                    <div class="form-group">
							<label for="" class="control-label">Equipment</label>
							<input type="text" name="equipment" class="form-control form-control-sm" required value="<?php echo isset($equipment) ? $equipment : '' ?>">
						</div>
                        <div class="form-group">
							<label for="" class="control-label">Equipment Type</label>
							<input type="text" name="equipment_type" class="form-control form-control-sm" required value="<?php echo isset($equipment_type) ? $equipment_type : '' ?>">
						</div>
                        <div class="form-group">
							<label for="" class="control-label">Equipment Make</label>
							<input type="text" name="equipment_make" class="form-control form-control-sm" required value="<?php echo isset($equipment_make) ? $equipment_make : '' ?>">
						</div>
						<b class="text-muted">Authentication Credentials</b>
						<div class="form-group">
							<label class="control-label">Email</label>
							<input type="email" class="form-control form-control-sm" name="email" required value="<?php echo isset($email) ? $email : '' ?>">
							<small id="#msg"></small>
						</div>
						<div class="form-group">
							<label class="control-label">Password</label>
							<input type="password" class="form-control form-control-sm" name="password" <?php echo isset($id) ? "":'required' ?>>
							<small><i><?php echo isset($id) ? "Leave this blank if you dont want to change you password":'' ?></i></small>
						</div>
						<div class="form-group">
							<label class="label control-label">Confirm Password</label>
							<input type="password" class="form-control form-control-sm" name="cpass" <?php echo isset($id) ? 'required' : '' ?>>
							<small id="pass_match" data-status=''></small>
						</div>


						<b class="text-muted">System Credentials</b>
						<div class="form-group">
							<label for="" class="control-label">Operating System</label>
							<input type="text" name="operating_system" class="form-control form-control-sm" required value="<?php echo isset($operating_system) ? $operating_system : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Software</label>
							<input type="text" name="software" class="form-control form-control-sm" required value="<?php echo isset($software) ? $software : '' ?>">
						</div>
						<div class="form-group">
							<label for="" class="control-label">Software Validity License</label>
							<input type="text" name="software_valid_license" class="form-control form-control-sm" required value="<?php echo isset($software_valid_license) ? $software_valid_license : '' ?>">
						</div>

					</div>
				</div>
				<hr>
				<div class="col-lg-12 text-right justify-content-center d-flex">
					<button class="btn btn-primary mr-2">Save</button>
					<button class="btn btn-secondary" type="reset">Clear</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script>
	$('[name="password"],[name="cpass"]').keyup(function(){
		var pass = $('[name="password"]').val()
		var cpass = $('[name="cpass"]').val()
		if(cpass == '' ||pass == ''){
			$('#pass_match').attr('data-status','')
		}else{
			if(cpass == pass){
				$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
			}else{
				$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
			}
		}
	})
	function displayImg(input,_this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        }

	        reader.readAsDataURL(input.files[0]);
	    }
	}
	$('#manage_staff').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		if($('#pass_match').attr('data-status') != 1){
			if($("[name='password']").val() !=''){
				$('[name="password"],[name="cpass"]').addClass("border-danger")
				end_load()
				return false;
			}
		}
		$.ajax({
			url:'ajax.php?action=save_staff',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=staff_list')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
</script>