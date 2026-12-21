
<?php
session_start();
include("../shares/db/mydatabase.inc");
include("top.php");
?><html>
	<head>
<style>
    body{
        background-color:#20a39e;
		height: 1050px;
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
	height: auto;
}
	
/* Full-width input fields */
input[type=text], input[type=password], input[type=email], input[type=date] ,input[type=number],input[type=file],select{
  width:500px;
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
  width:500px;
  opacity: 0.9;
  margin-left:20px;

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
    <br>
    <br>
    
    <div class="container1" style="position:relative;width:600px;left:550px;top:10px">
           <H1 style="position:relative;width:600px;left:180px;top:-10px">LOGIN</H1>
				<form action="" method="post">
					<div class="">
						<p>USER NAME </p>
<input type="email" name="username" id="email" oninput="validateEmail()" >
        <br><span class="error" id="error_email"></span>
					</div>
					<div class="">
						<p>PASSWORD</p>
						 <input type="password" name="password" id="password" oninput="validatePassword()">
        <br><span class="error" id="error_password"></span>
					</div>
					
					<div class="">
						<input type="submit" class="registerbtn" value="SIGN IN">

					</div>
				</form>
			</div>

	

<?php
		if(isset($_POST['username']))
		{
		   $a=$_POST['username'];
		   $b=$_POST['password'];
		   
		   $sql="select type,status from tbl_login where username='$a' and password='$b'";
		   $tbl=getDatas($sql);
		   $msg=mysql_error();
		   if($tbl<0)
		   {
			   $msg="inavlid login";
			   echo "<font color='white'>".$msg."</font>";	
		   }
		   if($msg=="")
		   {
			   if(count($tbl)>0)
			   {
				   if($tbl[0][0]==user)
				   {
                   $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   
				   }
				   
				  else if($tbl[0][0]==fuelstation)
				   {
					   if($tbl[0][1]==1)
				   {
				   $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   }
			   else
			   {
				   $msg="Sorry!!! You are not eligible for login!!";
				   echo"<script>alert('Sorry!!! You are not eligible for login!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				   }
				   
                  
				   else{
					 $_SESSION['userid']=$a;
				  nextPage( '../'.$tbl[0][0].'/index.php');
			   }
			   
			   }
			   else{
				   
				   $msg="invalid";
				   echo"<script>alert('Invalid login !!!');</script>";
				echo "<script> parent.location.href='../common/login.php'; </script>";
			   }
				
		   
		}
		}
		
		?>



