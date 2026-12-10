<?php
include("top.php");
include("../shares/db/mydatabase.inc");

?>
<html>
    <head>
 
    <style>
        body{
                
                  background-image: url(../common/img/fuel1.jpg);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
             }
        .staffcontainer{
            border:none;
            border-radius: 5%;
            width:600px;
            height:auto;
            background-image: url(../common/img/forms2.jpg);
            box-shadow: 0px 5px 10px;
            }
        .center-button{
            text-align: center;
            
        }
        .btn{
     padding: 10px 20px;
    margin: 0 5px ; /* space between buttons */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    background-color: #4277c7;
        }
        h1{
            color:white;
          }
        input[type=text],input[type=number],input[type=email],input[type=date],input[type=password]{
            width:450px;
            height:45px;
            background-color:white;
            border:2%;
            margin:5px;
            border-radius: 20px;
        }

        textarea{
            
         width:450px;
            height:50px;
            background-color: white;
            border:none;
            margin: 5px;
            border-radius:20px;
            
        }
        
        input[type=submit]{
            background-color:#4277c7;
            color:white;
            height: 30px;
            width:100px;
            border-radius:5px;
            
        }
        input[type=reset]{
             background-color: #4277c7;
            border-radius:5px;
             height: 30px;
            width:100px;
            color: white;
        }
        input[type=submit]:hover{
            background-color:darkslateblue;
        }
        input[type=reset]:hover{
            background-color:darkslateblue;
            
        }

        
        
</style>    
    <br>    
     <title> STAFF SIGN-UP </title>
    </head>

<body>
 <center>
      <div class="staffcontainer">
    <h1>STAFF SIGN-UP </h1>
    <br>
    <form action="" method="post" enctype="multipart/form-data">
        
    <table style="position:relative;height:450px;width:10px;">
        <tr>
    
        <td>
            <input type="text" name="staff_name" placeholder="name" required>
            </td> 
        </tr>
        <tr>
            <td>
            <input type="date" name="staff_dob" placeholder="date of birth" required>
            </td>
        </tr>
        <tr>
           
            <td style="color:white">
                <input type="radio" name="staff_gender" value="female">FEMALE
                <input type="radio" name="staff_gender" value="male">MALE
                <input type="radio" name="staff_gender" value="other">OTHER
             </td>
        </tr>
        
         <tr>
          
        <td>
            <textarea name="staff_address" placeholder="address"></textarea>
            </td>
        </tr>
        
         <tr>
        
             <td>
            <input type="text" name="staff_place" placeholder="enter your place" required>
            </td> 
        </tr>
        <tr>
        
             <td>
            <input type="text" name="staff_dist" placeholder="enter your district" required>
            </td> 
        </tr>
         <tr>

             <td>
            <input type="number" name="staff_pin" placeholder="enter your pincode" maxlength="6"required>
            </td> 
        </tr>
        
        
        <tr>
       
            <td>
             <input type="email" name="staff_email" placeholder="enter your email id" required>
            </td>
        </tr>
        <tr>
        
        <td>
            <input type="number" name="staff_contact_number" maxlength="10" placeholder="enter your contact number" required>
        </td>
        </tr>
<tr>

    <td>
<input type="number" name="staff_aadhar_no" maxlength="12" placeholder="aadhar no"required>
    </td>
</tr>

       
        <tr>
            
            <td style="color:white">
              <input type="radio" name="staff_qu1" value="SSLC">SSLC
                  <input type="radio" name="staff_qu1" value="PLUSTWO">PLUSTWO
                  <input type="radio" name="staff_qu1" value="UG">UG
                  <input type="radio" name="staff_qu1" value="PG">PG
            </td>
        
        </tr>
          <tr>
       
        <td>
            <input type="file" name="file" required>
            </td> 
        </tr>
        <tr>
            
            <td>
            <input type="password" name="staff_password" placeholder=" enter password min 8 character" min="8"required>
            </td>
        </tr>
        <tr>
            
            <td>
            <input type="password" name="staff_confirm_password" placeholder="confirm password" min="8" required>
            </td>
        </tr>
        
        <tr>
        <td colspan="2" class="center-button">
            <input type="submit" value="SIGN-UP" class="btn">
            <input type="reset" value="CANCEL" class="btn">
            </td>
        </tr>
        </table>
    </form>
     </div>
    </center>          
    </body>
</html>
<?php
     $fldr = "../uploads";
$allowedExts = array("jpg", "gif", "jpeg","mp4","png");
$extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
$f=$_FILES["file"]["name"]; // to get name of uploaded file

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

if(isset($_POST["staff_name"]))
{
    $name=$_POST["staff_name"];
    $dob=$_POST["staff_dob"];
    $gender=$_POST["staff_gender"];
    $address=$_POST["staff_address"];
      $place=$_POST["staff_place"];
      $district=$_POST["staff_dist"];
      $pincode=$_POST["staff_pin"];
    $email=$_POST["staff_email"];
    $contact_number=$_POST["staff_contact_number"];
    $aadhar=$_POST["staff_aadhar_no"];
    $qualification=$_POST["staff_qu1"];
    $password=$_POST["staff_password"];
    $confirmpassword=$_POST["staff_confirm_password"];
    if($password==$confirmpassword)
    {
    $sql="insert into delivery_boy(name,photo,dob,gender,address,place,district,pincode,email,ph_no,aaddhar_no,qualification,availability) values('$name','$fname','$dob','$gender','$address','$place','$district','$pincode','$email','$contact_number','$aadhar','$qualification','$available')";
    setDatas($sql);
        $sql="insert into login(user_name,password,user_type,status)values('$email','$password','delivery_boy','1')";
        setDatas($sql);
        
    msgbox("Registered");
    }
else{
msgbox("incorrect password");
}   
}
}
}
}



?>

