<?php
$url = 'https://' . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
if (strpos($url,'contact.php') === false) { // set false(!==) if contain
?>
<table style=" background-color: #fff;border: solid 1px #ccc;" width="100%" border="0" cellspacing="5" cellpadding="5">
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td width="10%">&nbsp;</td>
    <td> <!--====================   Captcha Code   ======================-->
<link href="<?php echo SITE_URL; ?>/css/style.css" rel="stylesheet">
<script type='text/javascript'>
function refreshCaptcha(){
	var img = document.images['captchaimg'];
	img.src = img.src.substring(0,img.src.lastIndexOf("?"))+"?rand="+Math.random()*1000;
}
</script>
      <div class="card ">
     
        

        <div class="card-body pr-2 pl-2">
<center>
<?php
if (isset($_POST['submit'])) {
    // Validate CAPTCHA
	// site key: 6Lcns8kqAAAAAFd124ZSKU_PBkKeDvvEjPYpX2ny
	// secret key: 6Lcns8kqAAAAAJOBkmgd6c7xcQsENvFraznwIGQs
	
    //$recaptchaResponse = $_POST['g-recaptcha-response'];


    if(empty($_SESSION['captcha_code'] ) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0){
		$msg="<span style='color:red'>The Validation code does not match!</span>";// Captcha verification is incorrect.	
    } else {
        // Sanitize form data
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $message = htmlspecialchars($_POST['message']);
        
        // Send email
        $to = "jalalkhan121@gmail.com";  // Replace with your email address
        $subject = "Contact Us Form Submission - Tender Zone";
        $body = "You have received a new message from $name.\n\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
//echo $body;
        if (mail($to, $subject, $body, $headers)) {
            echo 'Message sent successfully!';
        } else {
            echo 'Error: Unable to send the message.';
        }
    }
}
?>
<style>
.col-10 label {
	float:left;
	}
</style>
<div class="row">
<div class="col-1"></div>
<div class="col-10">
        <h1>Contact Us</h1>
    <form action="contact.php" method="POST">
        <label for="name">Name:</label><br>
        <input class="form-control" type="text" id="name" name="name" required><br>

        <label for="email">Email:</label><br>
        <input class="form-control" type="email" id="email" name="email" required><br>

        <label for="message">Message:</label><br>
        <textarea class="form-control" id="message" name="message" required></textarea>

        <!-- Google reCAPTCHA -->
        <div class="captcha" style="width: 100% !important;">
         <table width="220" border="0" align="center" cellpadding="5" cellspacing="1" class="table">
    <?php if(isset($msg)){?>
    <tr>
      <td colspan="2" align="center" style="background-color:#FFF; border:none 0px;" valign="top"><?php echo $msg;?></td>
    </tr>
    <?php } ?>
    <tr>
      <!--<td class="extxt" align="right" valign="top"> Validation code:</td>-->
      <td style="background-color:#FFF;border-top:none 0px;">
      <center><b>Validation code:</b><br /><img src="<?php echo SITE_URL; ?>/captcha.php?rand=<?php echo rand();?>" id='captchaimg'><br>
        Enter the code above here 
        <br>
        <input id="captcha_code" class="form-control" name="captcha_code" style="width:300px; float:none !important;" type="text"><br>
        Can't read the image? click <a href='javascript: refreshCaptcha();'>here</a> to refresh.</center></td>
    </tr>
    <tr>
      <!--<td>&nbsp;</td>
      <td><input name="Submit" type="submit" onclick="return validate();" value="Submit" class="button1"></td>
    </tr>-->
  </table>
        </div>

        <button class="btn btn-success" type="submit" name="submit">Send Message</button>
        </form>
        </center>
        </div>
      </div>

</div>
<div class="col-2"></div>
</div></td>
    <td width="10%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<?php } ?>
<style>
.anchFooter{
	clear:both;
	display:inline-block !important;
	color:#FFF !important;
	font-weight:bold;
	}
.card-body {
    -ms-flex: 1 1 auto;
    flex: 1 1 auto;
    padding: 2.65rem;
}
</style>
<div class="well card-footer" style="background-color:#019875 !important; color:#FFF">
<a class="anchFooter" href="<?php echo SITE_URL; ?>">Home</a> &nbsp; | &nbsp;
<a class="anchFooter" href="<?php echo SITE_URL; ?>/aboutus.php">About Us</a> &nbsp; | &nbsp;
<a class="anchFooter" href="<?php echo SITE_URL; ?>/disclosure.php">Disclosure</a> &nbsp; | &nbsp;
<?php /*?><a class="anchFooter" href="<?php echo SITE_URL; ?>/terms.php">Terms & Conditions</a> &nbsp; | &nbsp;
<a class="anchFooter" href="<?php echo SITE_URL; ?>/privacy.php">Privacy Policy</a> &nbsp; | &nbsp;<?php */?>
<a class="anchFooter" href="<?php echo SITE_URL; ?>/contact.php">Contact Us</a>
     <p><!--Webiste: https://codeceil.com/-->
      <span class="float-right"><small>Copyright &copy; Eastern Solution, All Rights Reserved</small></span>
          </p>
</div>
  </body>
  <!-- Jquery script -->
  <script src="<?php echo SITE_URL; ?>/assets/jquery.min.js"></script>
  <script src="<?php echo SITE_URL; ?>/assets/bootstrap.min.js"></script>
  <script src="<?php echo SITE_URL; ?>/assets/jquery.dataTables.min.js"></script>
  <script src="<?php echo SITE_URL; ?>/assets/dataTables.bootstrap4.min.js"></script>
  <script>
      $(document).ready(function () {
          $("#flash-msg").delay(7000).fadeOut("slow");
      });
      $(document).ready(function() {
          $('#example').DataTable();
      } );
  </script>
</html>