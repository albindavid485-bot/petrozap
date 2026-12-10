<?php include("top.php");?>

<?php 
include("../shares/db/mydatabase.inc"); 
?>

<html>
	<head>
<style>
    body{
        background-color:#20a39e;
		height: auto;
    }
* {
  box-sizing: border-box;
}

/* Add padding to containers */
.container1 {
  padding: 16px;
  background-color: #7ecfc5;
    width:800px;
	border-radius: 15px;
	height: 1050px;
}
	
/* Full-width input fields */
input[type=text], input[type=password], input[type=email], input[type=date] ,input[type=number],input[type=file],select{
  width: 700px;
  padding: 5px;
	height: 40px;
 margin : 5px 25px;
  display: inline-block;
  border: none;
	
	border-radius: 15px;
  background: #f1f1f1;
}
	

input[type=text]:focus, input[type=password]:focus {
  background-color: #ddd;
  outline: none;
}

/* Overwrite default styles of hr */
hr {
  border: 1px solid #f1f1f1;
  margin-bottom: 25px;
}

/* Set a style for the submit button */
.registerbtn {
  background-color: #04AA6D;
  color: white;
  padding: 16px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
  opacity: 0.9;
}

.registerbtn:hover {
  opacity: 1;
}

/* Add a blue text color to links */
a {
  color: dodgerblue;
}
    p{
        color: black;
		margin: 5px 22px;
		font-weight: bold;
    }
/* Set a grey background color and center the text of the "sign in" section */
.signin {
  background-color: #f1f1f1;
  text-align: center;
}
	 .err {
            color: red;
            font-size: 14px;
        }
</style>
		 <script>
        function validatePhoneNumber(input) {
            const value = input.value.trim();
            const errorElement = document.getElementById('err_contact');

            input.value = value.replace(/\D/g, '');

            if (input.value.length > 10) {
                input.value = input.value.slice(0, 10);
            }

            if (input.value.length !== 10) {
                errorElement.innerText = "Phone number must be exactly 10 digits";
            } else {
                errorElement.innerText = "";
            }
        }

        function validatePassword(input) {
            const password = input.value;
            const errElement = document.getElementById('err_pwd');

            if (password.length < 8) {
                errElement.innerText = "Password must be at least 8 characters.";
                return;
            }

            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasDigit = /\d/.test(password);
            const hasSpecial = /[\W_]/.test(password);

            if ((hasUpper + hasLower + hasDigit + hasSpecial) < 3) {
                errElement.innerText = "Password must contain 3 of: uppercase, lowercase, number, special char.";
                return;
            }

            errElement.innerText = "";
        }

        function confirmPasswordMatch() {
            const pwd = document.getElementById("std_password").value;
            const cpwd = document.getElementById("std_cpassword").value;
            const errElement = document.getElementById('err_cpwd');

            if (pwd !== cpwd) {
                errElement.innerText = "Passwords do not match.";
            } else {
                errElement.innerText = "";
            }
        }

        function validateEmail(input) {
            const email = input.value.trim();
            const errElement = document.getElementById("err_email");
            const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!pattern.test(email)) {
                errElement.innerText = "Enter a valid email address.";
            } else if (!email.endsWith(".com")) {
                errElement.innerText = "Email must end with '.com'";
            } else {
                errElement.innerText = "";
            }
        }
        var verifyText = function(e, err) {
            document.getElementById(err).innerHTML = "";
            var code;
            if (!e)
                var e = window.event;
            if (e.keyCode)
                code = e.keyCode;
            else if (e.which)
                code = e.which;
            var character = String.fromCharCode(code);
            var AllowRegex = /^[\ba-zA-Z\s-]$/;
            if (AllowRegex.test(character))
                return true;
            //alert("Only Text Values");
            document.getElementById(err).innerHTML = "Only Text Values";
            return false;
        };

function validatePincode(input) {
    const value = input.value.trim().replace(/\D/g, '');
    input.value = value.slice(0, 6);
    const err = document.getElementById("err_pincode");

    if (value.length !== 6) {
        err.innerText = "Pincode must be exactly 6 digits.";
    } else {
        err.innerText = "";
    }
}
        function validateForm() {
            const fields = ['err_contact', 'err_pwd', 'err_cpwd', 'err_email','err_name', 'err_pincode'];
            for (let i = 0; i < fields.length; i++) {
                if (document.getElementById(fields[i]).innerText !== '') {
                    alert("Please fix the errors before submitting.");
                    return false;
                }
            }
            return true;
        }
    </script>
</head>
<body>

	<!-- //short-->

		<div id="err" style="color: #ccc;height: 20px"></div>
			<div class="container1" style="position:relative;width:800px;left:450px;top:50px">
              <H1 style="position:relative;width:600px;left:180px;top:-10px">FUEL STATION REGISTRATION</H1>
                <BR>
                    <BR>
		<div class="left">
    <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm();">
				<div class="form-group">
					<label for="firstname" class="control-label">FUEL STATION NAME:</label>
					<input type="text" name="companyname" required=""  onkeypress="return verifyText(event,'err_name');" >
                        <br><span id="err_name" class="err"></span>
				</div>
                <div class="form-group">
					<label for="house" class="control-label">LICENCE NUMBER:</label>
					<input type="text" class="form-control" name="license" id="firstname" placeholder="Licence Number" data-error="Enter Your License Number" required >
					<div class="help-block with-errors"></div>
				</div>
                <div>
					<label for="district" class="control-label">DISTRICT:</label>
					       <div class="">
						 <select input type="text"  class="box" name="district" required>
                        <option>Trivandrum</option>
                        <option>kollam</option>
                         <option>Pathanamthitta</option>
                         <option>Alappuzha</option>
                         <option>Kottayam</option>
                         <option>Idukki</option>
                         <option>Eranakulam</option>
                         <option>Thrissur</option>
                         <option>Palakkad</option>
                         <option>Malappuram</option>
                        <option>Kozhikode</option>
                         <option>Wayanad</option>
                          <option>Kannur</option>
                         <option>Kazargod</option>
                    </select>
					</div>
				</div>
                <div class="form-group">
					<label for="city" class="control-label">CITY:</label>
					<input type="text" class="form-control" name="city" id="city" oninput="validateName()" required>
        <br><span class="error" id="error_name" ></span>
				</div>
                
                <div class="form-group">
					<label for="pincode" class="control-label">PINCODE:</label>
					<input type="number" class="form-control" name="pincode" id="std_pincode" maxlength="6" oninput="validatePincode(this);" required>
        <div id="err_pincode" class="err"></div>
				</div>
                <div class="form-group">
					<label for="mobile" class="control-label">MOBILE NUMBER:</label>
					<input type="text" class="form-control" name="mobile" id="std_contact" oninput="validatePhoneNumber(this);" required>
                            <div id="err_contact" class="err"></div>
				</div>
                
                
                <div class="form-group">
					<label for="inputEmail" class="control-label">EMAIL:</label>
					<input type="email" class="form-control" name="email"  id="email" oninput="validateEmail(this);" required>
                            <div id="err_email" class="err"></div>
				</div>
                <div class="form-group">
					<label for="location" class="control-label">LOCATION:</label>
					<input type="text" class="form-control" name="location"  placeholder="location"  required>
					<div></div>
				</div>
                 <div class="form-group">
					<label for="file" class="control-label">PHOTO:</label>
					<input type="file" class="form-control" name="file"  data-error="UPLOAD A PHOTO" required >
					<div class="help-block with-errors"></div>
				</div>
                
                
				<div class="form-group">
					<label for="inputPassword" class="control-label">PASSWORD:</label>
					<div class="form-inline row">
						<div class="form-group col-sm-6 agileits-w3layouts">
							<input type="password" data-minlength="6" class="form-control" name="password"  id="std_password" oninput="validatePassword(this);" required>
                            <div id="err_pwd" class="err"></div>
						</div>
						<div class="form-group col-sm-6 w3-agile">
							<input type="password" class="form-control" name="password1" id="std_cpassword" oninput="confirmPasswordMatch();" required>
                            <div id="err_cpwd" class="err"></div>
						</div>
					</div>
				</div>
				
				
				<div class="form-group">
					<button type="submit" class="registerbtn">submit</button>
				</div>
			</form>
		</div>
		<div class="right"></div>
		<div class="clear"></div>
					</BR>
				</BR>
		
						</div>
					
						
	<!-- js -->
	<script src="../Student_reg_temp/web/js/jquery-2.1.4.min.js"></script>
	<!-- //js -->

	<script src="../Student_reg_temp/web/js/bootstrap.min.js"></script>
	<script src="../Student_reg_temp/web/js/validator.min.js"></script>
	<!-- /js files -->
</body>
</html>

<?php

	

$fldr = "../uploads";
	$allowedExts = array("jpg", "gif", "jpeg","mp4");
	$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
	$f=$_FILES["file"]["name"];
	
	//echo "upload/$f";

	
	$size = $_FILES["file"]["size"];
	if($_FILES["file"]["size"] > 5000000)
	{
		die("File Size is ".($size/1000000)."MB, Maximum allowed size is 5MB");
	}
	if ((($_FILES["file"]["type"] == "image/jpg")
	|| ($_FILES["file"]["type"] == "image/jpeg")
	|| ($_FILES["file"]["type"] == "image/gif")
	|| ($_FILES["file"]["type"] == "video/mp4"))
	
	&& ($_FILES["file"]["size"] <= 50000000)
	&& in_array($extension, $allowedExts)){
		if ($_FILES["file"]["error"] > 0)
		{
			echo "Return Code: " .$_FILES["file"]["error"]. "<br />";
		}
		else
		{
		
			move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
			

			$mv_name = $_FILES["file"]["name"];		
			$mv_type = $_FILES["file"]["type"];
				$fname=$fldr."/".$mv_name;
			$mv_size = $_FILES["file"]["size"];
			
if(isset($_POST['companyname']))
{
$b=$_POST['companyname'];
$c=$_POST['license'];
$d=$_POST['district'];
$e=$_POST['city'];
$f=$_POST['pincode'];
$g=$_POST['mobile'];
$h=$_POST['email'];
$i=$_POST['password'];
$j=$_POST['password1'];
$k=$_POST['file'];
$m=$_POST['location'];
$sql="select ifnull(max(station_id),0)+1 from tbl_fuelstation";
$tbl=getDatas($sql);
	$id=$tbl[0][0];
if($i==$j)
{
    $sql="INSERT INTO `tbl_fuelstation`(`station_id`, `name`, `phone`, `email`, `pincode`, `city`, `district`, `licence_no`, `img`, `location`, `availability`,`pay_status`) VALUES ('$id','$b','$g','$h','$f','$e','$d','$c','$fname','$m','yes','unpaid')";
setDatas($sql);
$sql="insert into tbl_login values('$h','$i','fuelstation','0')";
		setDatas($sql);
		//msgbox('Successfully registered');
    nextpage("payment.php?id=".$id);
}
else
{
	msgbox('password mismatch');
}
}
        }
        }
    

?>