<?php
include 'inc/header.php';

/*$to      = 'jalalkhan@gmail.com';
$subject = 'the subject';
$message = 'Hey, new email using PHP 8.3';
$headers = 'From: webmaster@example.com' . "\r\n" .
    'Reply-To: webmaster@example.com' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();

mail($to, $subject, $message, $headers);*/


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


   /* if(empty($_SESSION['captcha_code'] ) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0){
		$name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $message = htmlspecialchars($_POST['message']);
		$msg="<span style='color:red'>The Validation code does not match!</span>";// Captcha verification is incorrect.	
    } else {*/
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
  //  }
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
    <!-- modify this form HTML and place wherever you want your form -->
<form id="my-form" action="https://formspree.io/f/xqawayba" method="POST">
   <label for="name">Name:</label><br>
        <input class="form-control" type="text" id="name" name="name" value="<?php if(isset($name) && $name !="") { echo $name; } ?>" required><br>

        <label for="email">Email:</label><br>
        <input class="form-control" type="email" id="email" name="email" value="<?php if(isset($email) && $email !="") { echo $email; } ?>" required><br>

        <label for="message">Message:</label><br>
        <textarea class="form-control" id="message" name="message" required><?php if(isset($message) && $message !="") { echo $message; } ?></textarea><br>
  <button id="my-form-button" class="btn btn-lg btn-success">Submit</button>
  <p id="my-form-status"></p>
</form>

<!-- Place this script at the end of the body tag -->
<script>
  var form = document.getElementById("my-form");
  
  async function handleSubmit(event) {
    event.preventDefault();
    var status = document.getElementById("my-form-status");
    var data = new FormData(event.target);
    fetch(event.target.action, {
      method: form.method,
      body: data,
      headers: {
          'Accept': 'application/json'
      }
    }).then(response => {
      if (response.ok) {
        status.innerHTML = "Thanks for your submission!";
        form.reset()
      } else {
        response.json().then(data => {
          if (Object.hasOwn(data, 'errors')) {
            status.innerHTML = data["errors"].map(error => error["message"]).join(", ")
          } else {
            status.innerHTML = "Oops! There was a problem submitting your form"
          }
        })
      }
    }).catch(error => {
      status.innerHTML = "Oops! There was a problem submitting your form"
    });
  }
  form.addEventListener("submit", handleSubmit)
</script>
        </center>
        </div>
      </div>

</div>
<div class="col-2"></div>
</div>

  <?php
  include 'inc/footer.php';

  ?>
