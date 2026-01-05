<?php
include 'inc/header.php';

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
    <li><span aria-current="page">  Terms & Conditions</span></li>
  </ol>
</nav>
        <div class="card-body pr-2 pl-2">

          <h2><strong>Terms and Conditions</strong></h2>
          <p>Welcome to <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, your trusted platform for tender advertisements and related services. Please read these Terms and Conditions carefully before using our website or services. By accessing or using this website, you agree to be bound by these terms.</p>
          <hr />
          <h3>1. <strong>Acceptance of Terms</strong></h3>
          <p>By using <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, including browsing or engaging with the services provided, you agree to these Terms and Conditions and our Privacy Policy. If you do not agree to these terms, please refrain from using our website.</p>
          <hr />
          <h3>2. <strong>Services Provided</strong></h3>
          <p><a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is a platform that allows businesses, contractors, suppliers, and other entities to advertise and access tenders, including relevant information such as specifications, deadlines, and other documentation.</p>
          <ul>
            <li><strong>Advertisers</strong>: Individuals or organizations wishing to post tenders on the platform.</li>
            <li><strong>Users</strong>: Individuals or organizations browsing, viewing, or responding to tenders.</li>
          </ul>
          <hr />
          <h3>3. <strong>User Responsibilities</strong></h3>
          <p>Users agree to:</p>
          <ul>
            <li>Provide accurate and complete information when creating an account or responding to tenders.</li>
            <li>Use the website for lawful purposes only and in accordance with applicable laws.</li>
            <li>Not misuse, modify, or disrupt the website&rsquo;s functionality, systems, or data.</li>
          </ul>
          <p>You are responsible for safeguarding your login credentials and ensuring that no unauthorized person gains access to your account.</p>
          <hr />
          <h3>4. <strong>Account Registration</strong></h3>
          <p>To access certain features, users may need to register for an account. During registration, you agree to provide accurate, up-to-date, and complete information. You are responsible for maintaining the confidentiality of your account details and for all activities that occur under your account.</p>
          <hr />
          <h3>5. <strong>Tender Advertising and Bidding</strong></h3>
          <p>Advertisers are responsible for ensuring that the tenders they post are accurate, truthful, and comply with all relevant legal and regulatory requirements. <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> does not guarantee the accuracy or completeness of any tender listed on the site.</p>
          <ul>
            <li><strong>Tender Advertisers</strong>: You may submit, modify, or remove your tenders at any time.</li>
            <li><strong>Bidders</strong>: When responding to a tender, ensure that all information submitted is correct. <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is not responsible for any issues or disputes arising from the submission of tenders or responses.</li>
          </ul>
          <hr />
          <h3>6. <strong>Payment Terms</strong></h3>
          <p>For any paid services offered by <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, such as paid advertisements, premium listings, or featured tenders, users agree to pay the applicable fees. Payment terms, prices, and methods will be outlined during the transaction process.</p>
          <p>Fees may be subject to change, and any changes will be communicated to users in advance.</p>
          <hr />
          <h3>7. <strong>Prohibited Activities</strong></h3>
          <p>Users agree not to:</p>
          <ul>
            <li>Post or distribute content that is unlawful, defamatory, offensive, or violates the rights of others.</li>
            <li>Engage in fraudulent activities, including misrepresentation or submission of false tenders.</li>
            <li>Attempt to breach or circumvent the security of the website or any systems.</li>
          </ul>
          <p>Failure to comply with these prohibitions may result in account suspension or termination.</p>
          <hr />
          <h3>8. <strong>Intellectual Property</strong></h3>
          <p>All content on <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, including logos, graphics, text, and software, is the intellectual property of <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> or its licensors and is protected by copyright, trademark, and other intellectual property laws.</p>
          <p>You may not reproduce, modify, distribute, or otherwise use any of our content without prior written consent.</p>
          <hr />
          <h3>9. <strong>Privacy and Data Protection</strong></h3>
          <p>We take your privacy seriously. Please review our Privacy Policy for details on how we collect, use, and protect your personal information.</p>
          <hr />
          <h3>10. <strong>Limitation of Liability</strong></h3>
          <p><a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is not liable for any direct, indirect, incidental, or consequential damages arising from the use or inability to use the website, including but not limited to lost profits, data loss, or business interruption.</p>
          <p>We are not responsible for any disputes or agreements between users, including advertisers and bidders.</p>
          <hr />
          <h3>11. <strong>Dispute Resolution</strong></h3>
          <p>In the event of a dispute arising from the use of our services, both parties agree to attempt to resolve the issue through informal negotiations. If a resolution cannot be reached, the dispute may be escalated to arbitration or other legal processes in accordance with applicable laws.</p>
          <hr />
          <h3>12. <strong>Changes to Terms</strong></h3>
          <p>We reserve the right to modify or update these Terms and Conditions at any time. All changes will be posted on this page, and the updated version will be effective as soon as it is published.</p>
          <p>It is your responsibility to review these Terms periodically to stay informed of any updates.</p>
          <hr />
          <h3>13. <strong>Termination</strong></h3>
          <p>We may suspend or terminate your account or access to the website at our discretion, with or without cause, for any violation of these Terms and Conditions. Upon termination, you must cease all use of the website.</p>
          <hr />
          <h3>14. <strong>Governing Law</strong></h3>
          <p>These Terms and Conditions shall be governed by and construed in accordance with the laws of [Your Country/Region], without regard to its conflict of law principles.</p>
          <hr />
          <p><strong>Contact Us:</strong></p>
          <p>If you have any questions regarding these Terms and Conditions, please contact us at:</p>
          <p>jalalkhan121@gmail.com</p>
          <hr />
          <p><strong>Last updated:</strong>January 27,2025</p>
        </div>
      </div>



  <?php
  include 'inc/footer.php';

  ?>
