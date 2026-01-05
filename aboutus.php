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
    <li><span aria-current="page"> Disclosure</span></li>
  </ol>
</nav>
        <div class="card-body pr-2 pl-2">
          <p data-start="93" data-end="105"><h2 data-start="93" data-end="105">About Us</h2></p>
          <p data-start="107" data-end="461">Welcome to Tender Zone, your trusted partner in navigating the complex world of tenders and procurement. At Tender Zone, we provide businesses with the tools, resources, and expertise needed to access and excel in the tendering process. Whether you are a seasoned professional or a new player in the field, we are here to guide you every step of the way.</p>
          <p data-start="463" data-end="780"><h3 data-start="463" data-end="478">Our Mission</h3>
            Our mission is simple – to empower businesses by helping them identify, pursue, and win the right tenders. We believe in providing our clients with the most up-to-date and comprehensive information, strategies, and support to ensure they have the best chance of success in their procurement efforts.</p>
          <p data-start="782" data-end="954"><h3 data-start="782" data-end="799">What We Offer</h3>
            Tender Zone is more than just a tender database. We offer a range of services designed to make your tendering process seamless and efficient, including:</p>
          <ul data-start="956" data-end="1538">
            <li data-start="956" data-end="1067"><strong data-start="958" data-end="991">Tender Alerts &amp; Notifications</strong> – Get real-time notifications for tenders that match your business profile.</li>
            <li data-start="1068" data-end="1169"><strong data-start="1070" data-end="1094">Tender Opportunities</strong> – Access a vast database of tenders across various sectors and industries.</li>
            <li data-start="1170" data-end="1272"><strong data-start="1172" data-end="1196">Bid Writing Services</strong> – Improve your chances with professional bid writing and proposal services.</li>
            <li data-start="1273" data-end="1408"><strong data-start="1275" data-end="1299">Training &amp; Resources</strong> – Enhance your skills with expert-led training programs and resources tailored to tendering and procurement.</li>
            <li data-start="1409" data-end="1538"><strong data-start="1411" data-end="1433">Tender Consultancy</strong> – Receive personalized guidance and consultancy to help you succeed in the competitive world of tenders.</li>
          </ul>
          <p data-start="1540" data-end="1560"><h3 data-start="1540" data-end="1558">Why Choose Us?</h3></p>
          <ul data-start="1561" data-end="2086">
            <li data-start="1561" data-end="1690"><strong data-start="1563" data-end="1576">Expertise</strong>: Our team of experienced professionals has in-depth knowledge of the tendering process across various industries.</li>
            <li data-start="1691" data-end="1832"><strong data-start="1693" data-end="1705">Accuracy</strong>: We ensure that our tender alerts and databases are always up-to-date, providing you with accurate and relevant opportunities.</li>
            <li data-start="1833" data-end="1953"><strong data-start="1835" data-end="1846">Support</strong>: We offer continuous support and advice to help your business succeed in the competitive world of tenders.</li>
            <li data-start="1954" data-end="2086"><strong data-start="1956" data-end="1976">Custom Solutions</strong>: Whether you are a small business or a large corporation, we tailor our services to meet your specific needs.</li>
          </ul>
          <p data-start="2088" data-end="2383"><h3 data-start="2088" data-end="2102">Our Vision</h3>
            To be the leading platform for tender opportunities, providing businesses of all sizes with the resources and tools needed to thrive in the world of procurement. We envision a future where businesses can easily and confidently access opportunities that drive growth and success.</p>
          <p data-start="2385" data-end="2721"><h3 data-start="2385" data-end="2419">Join the Tender Zone Community</h3>
            At Tender Zone, we believe in the power of collaboration. Our community of businesses, consultants, and procurement professionals is always growing, and we invite you to be a part of it. Together, we can navigate the ever-changing landscape of tenders and unlock the potential for new opportunities.</p>
</div></div>



  <?php
  include 'inc/footer.php';

  ?>
