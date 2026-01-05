<?php
include 'inc/header.php';
<?php

$to = 'jalalkhan121@gmail.com';
$subject = 'Hey...!';

$headers['From'] = 'sender@example.com';
$headers['MIME-Version'] = 'MIME-Version: 1.0';
$headers['Content-type'] = 'text/html; charset=iso-8859-1'

$message = '
<html>
<head>
    <title>Review Request Reminder</title>
</head>
<body>
    <p>Here are the cases requiring your review in December:</p>
    <table>
        <tr>
            <th>Case title</th><th>Category</th><th>Status</th><th>Due date</th>
        </tr>
        <tr>
            <td>Case 1</td><td>Development</td><td>pending</td><td>Dec-20</td>
        </tr>
        <tr>
            <td>Case 2</td><td>DevOps</td><td>pending</td><td>Dec-21</td>
        </tr>
    </table>
</body>
</html>
';

$result = mail($to, $subject, $message, $headers);

if ($result) {
    echo 'Success!' . PHP_EOL;
} else {
    echo 'Error.' . PHP_EOL;
}

//Session::CheckSession();

$logMsg = Session::get('logMsg');
if (isset($logMsg)) {
  echo $logMsg;
}
$msg = Session::get('msg');
if (isset($msg)) {
  echo $msg;
}
Session::set("msg", NULL);
Session::set("logMsg", NULL);
?>
<?php

if (isset($_GET['remove'])) {
  $remove = preg_replace('/[^a-zA-Z0-9-]/', '', (int)$_GET['remove']);
  $removeUser = $users->deleteTenderById($remove);
}

if (isset($removeUser)) {
  echo $removeUser;
}
if (isset($_GET['deactive'])) {
  $deactive = preg_replace('/[^a-zA-Z0-9-]/', '', (int)$_GET['deactive']);
  $deactiveId = $users->userDeactiveByAdmin($deactive);
}

if (isset($deactiveId)) {
  echo $deactiveId;
}
if (isset($_GET['active'])) {
  $active = preg_replace('/[^a-zA-Z0-9-]/', '', (int)$_GET['active']);
  $activeId = $users->userActiveByAdmin($active);
}

if (isset($activeId)) {
  echo $activeId;
}


 ?>
 <!--====================   Captcha Code   ======================-->
<link href="<?php echo SITE_URL; ?>/css/style.css" rel="stylesheet">
<script type='text/javascript'>
function refreshCaptcha(){
	var img = document.images['captchaimg'];
	img.src = img.src.substring(0,img.src.lastIndexOf("?"))+"?rand="+Math.random()*1000;
}
</script>
      <div class="card ">
      <div class="" style="background-color:#efefe5; height:40px;"><marquee direction="right" behavior="scroll" style="font-family:Georgia, 'Times New Roman', Times, serif; font-size:18px;line-height:40px;color:#6c757d;
    text-shadow: 0px 0px 0px #383d41;">ٹینڈر زون میں خوش آمدید۔۔۔! ٹینڈر زون میں مختلف اخبارات سے کئی قسم کےسرکاری(گورنمنٹ) اور نجی(پرائیوٹ) ٹینڈرزکی تشہیرکی جاتی ہے۔یہاں پر آپ مفت میں کسی بھی قسم کا ٹینڈردیکھ سکتے ہیں اور خاص طور پر اُسےڈاؤن لوڈ کر سکتے ہیں۔ شکریہ</marquee></div>
        <div class="card-header">
          <h3><i class="fas fa-users mr-2"></i>Tender list <span class="float-right">Welcome! <strong>
            <span class="badge badge-lg badge-secondary text-white">
<?php
$actWidth = '18%';
$username = Session::get('username');
if (isset($username)) {
  echo $username;
  $actWidth = '22%';
}
 ?></span>

          </strong></span></h3>
        </div>
<nav aria-label="Breadcrumb" class="breadcrumb">
  <ol>
    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
    <li><span aria-current="page">Contact Us</span></li>
  </ol>
</nav>
        <div class="card-body pr-2 pl-2">
<center>
<?php
if (isset($_POST['submit'])) {
    // Validate CAPTCHA
	// site key: 6Lcns8kqAAAAAFd124ZSKU_PBkKeDvvEjPYpX2ny
	// secret key: 6Lcns8kqAAAAAJOBkmgd6c7xcQsENvFraznwIGQs
	
    //$recaptchaResponse = $_POST['g-recaptcha-response'];


    if(empty($_SESSION['captcha_code'] ) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0){
		$name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $message = htmlspecialchars($_POST['message']);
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
        if (@mail($to, $subject, $body, $headers)) {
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
        <input class="form-control" type="text" id="name" name="name" value="<?php if(isset($name) && $name !="") { echo $name; } ?>" required><br>

        <label for="email">Email:</label><br>
        <input class="form-control" type="email" id="email" name="email" value="<?php if(isset($email) && $email !="") { echo $email; } ?>" required><br>

        <label for="message">Message:</label><br>
        <textarea class="form-control" id="message" name="message" required><?php if(isset($message) && $message !="") { echo $message; } ?></textarea>

        <!-- Google reCAPTCHA -->
        <div class="captcha" style="width: 100% !important;">
         <table width="300" border="0" align="center" cellpadding="5" cellspacing="1" class="table">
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
        <input id="captcha_code" class="form-control" name="captcha_code" value="<?php if(isset($_POST['captcha_code']) && $_POST['captcha_code'] !="") { echo $_POST['captcha_code']; } ?>" style="width:300px; float:none !important;" type="text"><br>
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
</div>

  <?php
  include 'inc/footer.php';

  ?>
