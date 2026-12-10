<?php
include("top.php");
include("../shares/db/mydatabase.inc");
?>
<html>
 <head>
     <br><br><br>
  <title>REGISTRATION</title>   
     
     
      <style>
          body{
              background-image: url(../templates/img/slider001.png);
              background-size: cover;
          }
        .regcontainer{
            
            
            position: relative;
            border:10px black;
            border-radius:5%;
            height:auto;
            width:600px;
            background-color:white;
            box-shadow:0px 10px 10px #525861;
            
        }
        
        input[type=text],input[type=number],input[type=email],input[type=password],input[type=date]{
            background-color: aliceblue;
            border:none;
            border-radius:8px;
            height:40px;
            width:300px;
        }
          .select{
              background-color: aliceblue;
            border:none;
            border-radius:8px;
            height:40px;
            width:300px;
           
          }
          input[type=submit]{
              height: 28px;
              width: 80px;
          background-color: #3ec6f7;
              color: white;
              font-size:20px;
              border-radius: 5px;
              margin-left: auto;
              
              
            }
          input[type=submit]:hover{
              background-color: white;
                color:#3ec6f7;
          
          }
          
          
          input[type=reset]{
              height: 28px;
              width: 80px;
              background-color: red;
              color: white;
              font-size:20px;
               border-radius: 5px;
          }
            input[type=reset]:hover{
              background-color: white;
                color:red;
          
          }
          
          td{
               padding:10px;
          }
          
          
          
          
          
        </style>
    <script>
    function showError(id, message) {
        document.getElementById("error_" + id).innerText = message;
    }

    function validateName() {
        let name = document.getElementById("name").value.trim();
        if (!/^[A-Za-z ]+$/.test(name)) {
            showError("name", "Enter a valid name.Text only");
            return false;
        }
        showError("name", "");
        return true;
    }

    function validatePhone() {
        let phone = document.getElementById("phone").value.trim();
        if (!/^[0-9]{10}$/.test(phone)) {
            showError("phone", "Enter 10-digit phone");
            return false;
        }
        showError("phone", "");
        return true;
    }

    
function validateEmail() {
    let email = document.getElementById("email").value.trim();
    
    // Regex: standard email ending with .com
    let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (!pattern.test(email)) {
        showError("email", "Enter a valid email address");
        return false;
    }

    if (!email.endsWith(".com")) {
        showError("email", "Email must end with '.com'");
        return false;
    }

    showError("email", "");
    return true;
}
    function validatePassword() {
        let pass = document.getElementById("password").value;
        if (pass.length < 6) {
            showError("password", "At least 6 characters");
            return false;
        }
        showError("password", "");
        return true;
    }

   function validatePincode() {
    let pincode = document.getElementById("pincode").value.trim();

    // Check if it's exactly 6 digits
    if (!/^\d{6}$/.test(pincode)) {
        showError("pincode", "Pincode must contain exactly 6 digits");
        return false;
    }

    // Clear the error message if valid
    showError("pincode", "");
    return true;
}
    // Add similar functions for other fields...

    function validateForm() {
        return validateName() && validatePhone() && validateEmail() && validatePassword(); // etc...
    }
</script>
     <script>
function validateDOB() {
    let dobInput = document.getElementById("dob").value;
    if (!dobInput) {
        showError("dob", "DOB is required");
        return false;
    }

    let dob = new Date(dobInput);
    let today = new Date();

    // Calculate 18 years ago
    let ageLimit = new Date();
    ageLimit.setFullYear(today.getFullYear() - 18);

    if (dob > ageLimit) {
        showError("dob", "Must be greater than 18 years old");
        return false;
    }   

    showError("dob", "");
    return true;
}
</script>


 </head>
<body>
    <center>
        <div class="regcontainer">
            <br>
            
   <h1>DOCTOR REGISTRATION</h1>
 <br>
    <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
    
       <table style="position:relative;height:0px;width:200px;font-size:20px;">
        
        
    <tr>
     <td>
         <label>NAME:</label>
    </td>  
    <td>
        <input type="text" name="name" id="name" oninput="validateName()" required>
        <br><span class="error" id="error_name"></span>
     </td>   
    </tr>
        <tr>
            <td>
            <label>DOB:</label>
            </td>
            <td>
            <input type="date" name="dob" id="dob" onblur="validateDOB()">
        <br><span class="error" id="error_dob"></span>
             </td>
        </tr>
        <tr>
                <td>
                    <label>GENDER:</label>
                </td>
                <td>
                <input type="radio" name="gender" value="female">FEMALE
                <input type="radio" name="gender" value="male">MALE
                </td>
        </tr>
        <tr>
            <tr>
            <td>
            <label>SPECIALIZATION:</label>
            </td>
            <td> <select name="specialization" class="select">
                <option value="" disabled>--Choose--</option>
    <?php
                $sql="select * from tbl_specialization";
                $tbl=getDatas($sql);
                foreach($tbl as $row){
                
                ?>
                <option value="<?php echo $row[1];?>"><?php echo $row[1];?></option>
                <?php
                }
                ?>
  </select>
             </td>
        </tr>
           
           <tr>
                      <td>
                    <label>QALIFICATION</label>
                    </td>
                    <td> 
                    <textarea name="quali"></textarea>
                    </td>
        </tr>
                  <tr>
                      <td>
                    <label>ADDRESS</label>
                    </td>
                    <td> 
                    <textarea name="address"></textarea>
                    </td>
        </tr>
            <tr>
            <tr>
            <td>
            <label>DISTRICT:</label>
            </td>
            <td> <select name="district" class="select" >
    <option value="Ernakulam">Ernakulam</option>
    <option value="Alappuzha">Alappuzha</option>
    <option value="Kottayam">Kottayam</option>
    <option value="Thiruvananthapuram">Thiruvananthapuram</option>
    <option value="Kollam">Kollam</option>
    <option value="Pathanamthitta">Pathanamthitta</option>
    <option value="Idukki">Idukki</option>
    <option value="Thrissur">Thrissur</option>
    <option value="Palakkad">Palakkad</option>
    <option value="Malappuram">Malappuram</option>
    <option value="Kozhikode">Kozhikode</option>
    <option value="Wayanad">Wayanad</option>
    <option value="Kannur">Kannur</option>
    <option value="Kasaragod">Kasaragod</option>
  
  </select>
             </td>
        </tr>
        <tr>
            <td>
                <label>PHONE NO:</label>
            </td>
            <td>
 <input type="text" name="phone" id="phone" oninput="validatePhone()" maxlength="10" required>
        <br><span class="error" id="error_phone"></span>            </td>
        </tr>
        
           <tr>
            <td>
                <label>PINCODE :</label>
            </td>
            <td>
 <input type="text" id="pincode" oninput="validatePincode()" maxlength="6">
<span class="error" id="error_pincode"></span>        </tr>
        
           
        <tr>
            <td>
                <label>EMAIL:</label>
            </td>
            <td>
           <input type="email" name="email" id="email" oninput="validateEmail()" >
        <br><span class="error" id="error_email"></span>
            </td>
        </tr>
        <tr>
            <td>
                <label>PASSWORD:</label>
            </td>
            <td>
               <input type="password" name="password" id="password" oninput="validatePassword()">
        <br><span class="error" id="error_password"></span>
            </td>
        </tr>

         <tr>
        <td>
        <label>Upload_Photo:</label>
        </td>
        <td>
           
  <input type="file" name="file" required>
  
        </td>
                </tr>
    
        
    </table>
           
            <div >    <input type="submit" value="sign up" onsubmit="handleSubmit(event)">  <input type="reset" value="cancel">  </div>
           
    </form>
        </div>
    </center>
</body>
</html>

 <script>
     
    function limitDigits(element){
        const maxDigits=10;
        if (element.value.length>maxDigits){
            element.value=element.value.slice(0,maxDigits);
            
        }
    }
     
    </script>
 <?php
$fldr = "../uploads";
	$allowedExts = array("jpg", "gif", "jpeg","mp4");
	$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
	$f=$_FILES["file"]["name"];
	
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
		if (file_exists("$fldr/" .$_FILES["file"]["name"]))
		{
			echo $_FILES["file"]["name"] . " already exists. ";
		}
		else
		{
			move_uploaded_file($_FILES["file"]["tmp_name"],"$fldr/" . $_FILES["file"]["name"]);
			

			$mv_name = $_FILES["file"]["name"];		
			$mv_type = $_FILES["file"]["type"];
				$fname=$fldr."/".$mv_name;
			$mv_size = $_FILES["file"]["size"];
            
             $a=$_POST['name'];
$b=$_POST["dob"];
    $c=$_POST["gender"];
    $d=$_POST["specialization"];
    $e=$_POST["address"];
    $dis=$_POST["district"];
    $g=$_POST["phone"];
    $q=$_POST["quali"];
  
    $i=$_POST["email"];
    $image=$_POST["file"];
    $pass=$_POST["password"];
    
            $sql="select ifnull(max(doc_id),0)+1 from tbl_doc";
            $tbl=getDatas($sql);
       
$sql="insert into tbl_doc values('$tbl[0][0]','$a','$b','$c','$d','$q','$e','$dis','$g','$i','$fname')";
        setDatas($sql);
   $sql="INSERT INTO `tbl_login`(`username`, `password`, `user_type`, `status`) VALUES('$i','$pass','doctor','0')";
    setDatas($sql);
            
            
            msgbox('successfully uploaded');
            nextpage("view_doctor.php");
        }
        }
    }
?>
            
            
