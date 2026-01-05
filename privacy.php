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
    <li><span aria-current="page">Privacy Policy</span></li>
  </ol>
</nav>
        <div class="card-body pr-2 pl-2">

          <h2><strong>Privacy Policy</strong></h2>
          <p>At <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, we value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, disclose, and protect your data when you use our website and services. By accessing or using <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, you agree to the terms of this Privacy Policy.</p>
          <hr />
          <h3>1. <strong>Information We Collect</strong></h3>
          <p>We collect the following types of information to provide and improve our services:</p>
          <p><strong>a. Personal Information</strong><br />
            When you create an account, respond to tenders, or otherwise interact with our platform, we may collect personal details such as:</p>
          <ul>
            <li>Name</li>
            <li>Contact information (email address, phone number)</li>
            <li>Company name (if applicable)</li>
            <li>Billing and payment details (for paid services)</li>
            <li>Profile information (for tender advertisers and bidders)</li>
          </ul>
          <p><strong>b. Usage Data</strong><br />
            We may collect information on how you access and use our website, including:</p>
          <ul>
            <li>IP address</li>
            <li>Browser type and version</li>
            <li>Pages visited</li>
            <li>Time and date of visits</li>
            <li>Time spent on each page</li>
          </ul>
          <p><strong>c. Cookies and Tracking Technologies</strong><br />
            We use cookies and similar tracking technologies to track user activity on our website. These technologies help us understand how you use our site and enhance your experience. You can adjust your browser settings to block or delete cookies, but this may affect the functionality of our website.</p>
          <hr />
          <h3>2. <strong>How We Use Your Information</strong></h3>
          <p>We use the information we collect for the following purposes:</p>
          <ul>
            <li>To provide and maintain our services, including listing tenders and processing responses</li>
            <li>To improve the functionality and user experience of our website</li>
            <li>To communicate with you, including sending you account-related information, updates, and promotional content (with your consent)</li>
            <li>To process payments for paid services</li>
            <li>To personalize your experience by customizing content and features</li>
            <li>To ensure the security and integrity of our website and protect against fraud</li>
            <li>To comply with legal obligations and resolve disputes</li>
          </ul>
          <hr />
          <h3>3. <strong>How We Share Your Information</strong></h3>
          <p>We do not sell or rent your personal information to third parties. However, we may share your data in the following circumstances:</p>
          <ul>
            <li><strong>With Service Providers:</strong> We may share your information with trusted third-party service providers who assist us in operating our website, processing payments, and providing other services. These service providers are required to keep your data secure and use it only for the purposes we specify.</li>
            <li><strong>With Other Users:</strong> If you are a tender advertiser, your tender details, including the information provided in the advertisement, may be visible to users responding to your tender. Bidders may also share their contact details when submitting proposals.</li>
            <li><strong>For Legal Reasons:</strong> We may disclose your information if required by law, regulation, or legal process, or in response to valid requests from public authorities (e.g., a court or government agency).</li>
            <li><strong>In Case of Business Transfers:</strong> If we are involved in a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction. You will be notified of any change in ownership or the use of your personal information.</li>
          </ul>
          <hr />
          <h3>4. <strong>Data Security</strong></h3>
          <p>We take the security of your personal information seriously. We implement reasonable administrative, technical, and physical safeguards to protect your data from unauthorized access, alteration, or disclosure. However, please be aware that no method of transmission over the internet or electronic storage is 100% secure, and we cannot guarantee absolute security.</p>
          <hr />
          <h3>5. <strong>Advertisements</strong></h3>
          <p></p>
          <ul>
          <li>Ads appearing on our website may be delivered to users by advertising partners, who may set cookies.</li>
		  <li>These cookies allow the ad server to recognize your computer each time they send you an online advertisement to compile information about you or others who use your computer.</li>
		  <li>This information allows ad networks to, among other things, deliver targeted advertisements that they believe will be of most interest to you.</li>
		  <li>This Privacy Policy covers the use of cookies by <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> and does not cover the use of cookies by any advertisers.</li>
          </ul>
          <hr />
          <h3>6. <strong>Your Rights and Choices</strong></h3>
          <p>You have the following rights regarding your personal data:</p>
          <ul>
            <li><strong>Access</strong>: You can request to access the personal information we hold about you.</li>
            <li><strong>Correction</strong>: You can update or correct any inaccurate or incomplete information.</li>
            <li><strong>Deletion</strong>: You can request the deletion of your personal data, subject to certain exceptions (e.g., if we need to retain it for legal reasons).</li>
            <li><strong>Opt-out of Marketing Communications</strong>: If you no longer wish to receive promotional emails, you can opt out by following the unsubscribe instructions in the email or contacting us directly.</li>
            <li><strong>Cookies Preferences</strong>: You can control the use of cookies through your browser settings. Please note that disabling cookies may affect the functionality of our website.</li>
          </ul>
          <p>To exercise any of these rights, please contact us using the details provided in the <strong>Contact Us</strong> section below.</p>
          <hr />
          <h3>7. <strong>Children&rsquo;s Privacy</strong></h3>
          <p><a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is not intended for individuals under the age of 18. We do not knowingly collect or solicit personal information from children. If we become aware that we have collected personal data from a child under 18, we will take steps to delete such information as quickly as possible.</p>
          <hr />
          <h3>8. <strong>Third-Party Websites</strong></h3>
          <p>Our website may contain links to third-party websites or services that are not operated by us. We have no control over and assume no responsibility for the content, privacy policies, or practices of third-party websites. We encourage you to review the privacy policies of any third-party sites you visit.</p>
          <hr />
          <h3>9. <strong>Changes to This Privacy Policy</strong></h3>
          <p>We may update this Privacy Policy from time to time to reflect changes in our practices, legal requirements, or business operations. When we make changes, we will post the updated policy on this page and update the &ldquo;Last updated&rdquo; date at the bottom of this page. We encourage you to review this Privacy Policy periodically to stay informed about how we protect your information.</p>
          <hr />
          <h3>10. <strong>Contact Us</strong></h3>
          <p>If you have any questions or concerns about this Privacy Policy or our data practices, please contact us at:</p>
          <p>Eastern Solution<br />
            Bahawalpur, Pakistan<br />
           jalalkhan121@gmail.com<br />
          <hr />
          <p><strong>Last updated:</strong> January 27,2025</p>
        </div>
      </div>



  <?php
  include 'inc/footer.php';

  ?>
