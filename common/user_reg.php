<?php include_once("../shares/db/mydatabase.inc");
include("top.php");?>
<!-- banner -->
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
.container1{
  padding: 16px;
  background-color: #7ecfc5;
    width:800px;
	border-radius: 15px;
	height: 950px;
}
	
/* Full-width input fields */
input[type=text], input[type=password], input[type=email], input[type=date] ,input[type=number],select{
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

        function validateForm() {
            const fields = ['err_contact', 'err_pwd', 'err_cpwd', 'err_email','err_name'];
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
	<!-- //short-->
	
		<div id="err" style="color: #ccc;height: 20px"></div>
			<div class="container1" style="position:relative;width:800px;left:450px;top:50px">
               <H1 style="position:relative;width:600px;left:180px;top:10px">USER REGISTRATION</H1>
                
				<form action="#" method="post" onsubmit="return validateForm();">
					<div class="">
						<p> NAME </p>
						<input type="text" class="name" name="name" required=""  onkeypress="return verifyText(event,'err_name');" >
                        <br><span id="err_name" class="err"></span></div> 
				
                    <div class="">
						<p>GENDER</p>
                        <DIV style="position:relative;width:600px;left:50px;"><input type="radio" name="gender" value="female">Female
                        <input type="radio" name="gender" value="male">Male</DIV>
					</div>
                    
                    
                    <div class="">
						<p>DOB</p>
						<input type="date" class="name"   name="dob" required=""  id="dob" onblur="validateDOB()">
        <br><span class="error" id="error_dob"></span>
					</div>
					<div class="form-group">
						<p>MOBILE NUMBER:</p>
					<input type="number" class="form-control" name="mobile" id="std_contact" oninput="validatePhoneNumber(this);" required>
                            <div id="err_contact" class="err"></div>
				</div>
					<div class="">
						<p>E-MAIL</p>
						<input type="email" name="email" id="email" oninput="validateEmail(this);" required>
                            <div id="err_email" class="err"></div>
					</div>
                    <div class="">
						<p>STREET</p>
						<input type="text" class="name" name="street" required="" />
					</div>
                    <div class="">
						<p>DISTRICT</p>
						 <select input type="text" class="box" name="district" required>
                        <option>Trivandram</option>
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
                    <div class="">
						<p>CITY</p>
						<input type="text" class="name" name="city" required="" onkeypress="return verifyText(event,'err')"  />
					</div>
					<div class="">
						<p>PASSWORD</p>
						<input type="password" class="password" name="password" id="std_password" oninput="validatePassword(this);" required>
                            <div id="err_pwd" class="err"></div>
					</div>
					<div class="">
						<p>CONFIRM PASSWORD</p>
						<input type="password" class="password" name="cpassword" id="std_cpassword" oninput="confirmPasswordMatch();" required>
                            <div id="err_cpwd" class="err"></div>
					</div>
					
					<input type="submit" value="Register" class="registerbtn">
				</form>
					</BR>
				</BR>
				
						</div>
					
<?php

if(isset($_POST['name'])){
    $name=$_POST['name'];
    $gender=$_POST['gender'];    
    $dob=$_POST['dob'];
    $phn=$_POST['mobile'];
    $email=$_POST['email'];
    $street=$_POST['street'];
    $city=$_POST['city'];
    $district=$_POST['district'];    
 $password=$_POST['password']; 
    $cpassword=$_POST['cpassword'];
    
    $sql="select username from tbl_login where username='$email'";
    $tbl=getDatas($sql);
    $em=$tbl[0][0];
    if($em!=null){
        msgbox("Email Already Exist!!");
    }
    else{
        if($password!=$cpassword){
            
            msgbox("password mismatch!!");
        }
        else{
            $sql="INSERT INTO `tbl_user`(`name`, `gender`, `dob`, `phone`, `email`, `street`, `city`, `district`) VALUES('$name','$gender','$dob','$phn','$email','$street','$city','$district') ";
            setDatas($sql);
            $sql="insert into tbl_login values('$email','$password','user','1')";
            setDatas($sql);
            msgbox("Success ...");
        }
    }
    
}

?>
