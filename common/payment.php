<?php
session_start();
$user=$_SESSION['userid'];
include_once("../shares/db/mydatabase.inc");
?>
<?php include("top.php");?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
  font-family: Arial;
  font-size: 17px;
  padding: 8px;
}

* {
  box-sizing: border-box;
}

.row {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  -ms-flex-wrap: wrap; /* IE10 */
  flex-wrap: wrap;
  margin: 0 -16px;
}

.col-25 {
  -ms-flex: 25%; /* IE10 */
  flex: 25%;
}

.col-50 {
  -ms-flex: 50%; /* IE10 */
  flex: 50%;
}

.col-75 {
  -ms-flex: 75%; /* IE10 */
  flex: 75%;
}

.col-25,
.col-50,
.col-75 {
  padding: 0 16px;
}

.container2 {
  background-color: #f2f2f2;
  padding: 5px 20px 15px 20px;
  border: 1px solid lightgrey;
  border-radius: 3px;
}body{
        background-color: beige;
        background-size: cover;
        height: 1200px;
    }
input[type=text] {
  width: 100%;
  margin-bottom: 20px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 3px;
}
 input[type=submit],input[type=reset]{
         background-color:bisque;
         color: green;
         height:50px;
        width: 100%;
         border: none;
         border-radius: 4px;
     }
     input[type=submit]:hover,input[type=reset]:hover{
         background-color: aquamarine;
     }
	.box{
		  width: 100%;
  margin-bottom: 20px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 3px;
	}
label {
  margin-bottom: 10px;
  display: block;
}

.icon-container {
  margin-bottom: 20px;
  padding: 7px 0;
  font-size: 24px;
}

.btn1 {
  background-color: #4CAF50;
  color:black;
  padding: 12px;
  margin: 10px 0;
  border: none;
  width: 100%;
  border-radius: 3px;
  cursor: pointer;
  font-size: 17px;
}

.btn1:hover {
  background-color: #45a049;
	
}

a {
  color: #2196F3;
}

hr {
  border: 1px solid lightgrey;
}

span.price {
  float: right;
  color: grey;
}

/* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other (also change the direction - make the "cart" column go on top) */
@media (max-width: 800px) {
  .row {
    flex-direction: column-reverse;
  }
  .col-25 {
    margin-bottom: 20px;
  }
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
		  function validateCnumber() {
        let phone = document.getElementById("number").value.trim();
        if (!/^[0-9]{16}$/.test(number)) {
            showError("number", "enter valid number");
            return false;
        }
        showError("number", "");
        return true;
    }
		   function validateCvv() {
        let phone = document.getElementById("cvv").value.trim();
        if (!/^[0-9]{4}$/.test(cvv)) {
            showError("cvv", "Enter valid cvv");
            return false;
        }
        showError("cvv", "");
        return true;
    }
		   function validateExp() {
        let phone = document.getElementById("exp").value.trim();
        if (!/^[0-9]{10}$/.test(exp)) {
            showError("exp", "enter valid data");
            return false;
        }
        showError("exp", "");
        return true;
    }
		
	</script>
</head>
<body>
<br><br><br>
<?php
   if(isset($_GET['id'])){
        $fid=$_GET['id'];
     
   ?>
    
<div class="row" style="position:relative;width:600px;left:620px;top:50px;">
  <div class="col-75">
    <div class="container2">
      <form action="" method="post">
      
        <div class="row">
          

          <div class="col-50">
            <h3>Payment for View Profile </h3>
            <label for="fname">Accepted Cards</label>
            <div class="icon-container">
              <i class="fa fa-cc-visa" style="color:navy;"></i>
              <i class="fa fa-cc-amex" style="color:blue;"></i>
              <i class="fa fa-cc-mastercard" style="color:red;"></i>
              <i class="fa fa-cc-discover" style="color:orange;"></i>
            </div>
              <label for="cname">Amount TO Pay</label>
            <input type="text" id="cname" name="amount" value="1000" readonly>
            <input type="text" id="cname" name="fid" hidden value="<?php echo $fid;?>">
            <label for="cname">Name on Card</label>
            <input type="text" id="name" name="cardname"   placeholder="John More Doe" oninput="validateName()" required> 
			    <br><span class="error" id="error_name"></span>
            <label for="ccnum">Credit card number</label>
            <input type="text" id="number" name="cardnumber" placeholder="1111-2222-3333-4444" oninput="validateCnumber()" required maxlength="16">
			   <br><span class="error" id="error_number"></span> 
            <label for="expmonth">Exp Month</label>
			  <div class="">
			  <select input type="text"  id="exp" class="box"  name="expmonth" required>
                        <option>January</option>
                        <option>February</option>
                         <option>March</option>
                         <option>April</option>
                         <option>May</option>
                         <option>June</option>
                         <option>July</option>
                         <option>August</option>
                         <option>september</option>
                         <option>October</option>
                        <option>November</option>
                         <option>December</option>
 
                    </select>
					</div>
          
            <div class="row">
              <div class="col-50">
                <label for="expyear">Exp Year</label>
                <input type="text" id="exp" name="expyear" placeholder="2018"  oninput="validateExp()" maxlength="4" required>
				  <br><span class="error" id="error_exp"></span> 
              </div>
              <div class="col-50">
                <label for="cvv">CVV</label>
                <input type="text" id="cvv" name="cvv" placeholder="352" maxlength="3"  oninput="validateCvv()" required>
                <br><span class="error" id="error_cvv"></span>
              </div>
            </div>
          </div>
          
        </div>
       
        <input type="submit" value="Continue to checkout" >
      </form>
    </div>
  </div>
  
</div>

</body>
</html>
<?php
if(isset($_POST['amount'])){
    $a=$_POST['amount'];
    $pid=$_POST['fid'];
   //echo $pid;
  
    $sql="update tbl_fuelstation set pay_status='PAID' where station_id='$pid'";
		setDatas($sql);
	
    msgbox('Registration Completed');
	nextpage("login.php");
    
}
   }
    
   
