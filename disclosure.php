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
        <h2><strong>Disclosure</strong></h2>
          <p data-start="331" data-end="647">Welcome to <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>, a platform dedicated to providing transparent and accessible tender information to businesses and individuals in Pakistan. In compliance with regulations and to maintain the highest standards of transparency, the following disclosure guidelines are provided for users of this website.</p>
          <h3 data-start="649" data-end="700">1. <strong data-start="656" data-end="700">Purpose of Tender Advertisement Platform</strong></h3>
          <p data-start="704" data-end="964">Our platform publishes notices for public tenders, procurement opportunities, and other official announcements related to government and private sector contracts. The content published on this website is intended to inform and facilitate the tendering process.</p>
          <h3 data-start="966" data-end="1000">2. <strong data-start="973" data-end="1000">Accuracy of Information</strong></h3>
          <p data-start="1004" data-end="1314">While we make every effort to ensure that the information provided is accurate and up to date, <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is not responsible for any errors or omissions in the tender advertisements. It is the responsibility of the user to verify all tender details directly with the issuing authority or organization.</p>
          <h3 data-start="1316" data-end="1356">3. <strong data-start="1323" data-end="1356">Tender Issuance and Authority</strong></h3>
          <p data-start="1360" data-end="1654">Tender advertisements on this website are sourced from various governmental and private organizations, and <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> serves as a facilitator for information dissemination only. All tenders are issued by authorized entities in accordance with relevant laws and regulations in Pakistan.</p>
          <h3 data-start="1656" data-end="1694">4. <strong data-start="1663" data-end="1694">Tender Terms and Conditions</strong></h3>
          <p data-start="1698" data-end="2034">Each tender notice includes specific terms and conditions provided by the issuer. By accessing and viewing any tender advertisement on our website, you agree to comply with the terms set forth by the relevant authority. It is highly recommended that you carefully read and understand the full details of the tender before participating.</p>
          <h3 data-start="2036" data-end="2074">5. <strong data-start="2043" data-end="2074">Confidentiality and Privacy</strong></h3>
          <p data-start="2078" data-end="2336"><a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> values user privacy and confidentiality. Any personal information provided during tender submissions or inquiries will be handled in accordance with Pakistan's data protection laws. For further details, please refer to our Privacy Policy.</p>
          <h3 data-start="2338" data-end="2363">6. <strong data-start="2345" data-end="2363">No Endorsement</strong></h3>
          <p data-start="2367" data-end="2650">The publication of a tender notice on this website does not constitute an endorsement or recommendation by <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a>. We are an impartial platform that simply provides access to relevant tender information and do not influence the selection process of any tender or bidder.</p>
          <h3 data-start="2652" data-end="2695">7. <strong data-start="2659" data-end="2695">Changes to Tender Advertisements</strong></h3>
          <p data-start="2699" data-end="3001">Tender details, deadlines, and specifications are subject to change by the issuing authority. <a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> is not responsible for any alterations to the tenders once they have been published. We strongly recommend that interested parties monitor official sources for updates on specific tenders.</p>
          <h3 data-start="3003" data-end="3034">8. <strong data-start="3010" data-end="3034">Tender Participation</strong></h3>
          <p data-start="3038" data-end="3321">By accessing the tender advertisements on this website, you acknowledge that the responsibility to participate in tenders, including submitting bids and required documents, rests with the bidder. All procedures must be followed as per the guidelines provided in the tender documents.</p>
          <h3 data-start="3323" data-end="3357">9. <strong data-start="3330" data-end="3357">Limitation of Liability</strong></h3>
          <p data-start="3361" data-end="3536"><a href="<?php echo SITE_URL; ?>" target="_blank"><?php echo SITE_URL; ?></a> holds no responsibility over the use of this site and participating in a tendering process that causes one any damage or loss of an opportunity, besides the expenses for such usage and participation.
</p>
          <h3 data-start="3538" data-end="3569">10. <strong data-start="3546" data-end="3569">Contact Information</strong></h3>
          <p data-start="3573" data-end="3656">If you have any questions or require assistance, please feel free to contact us at:</p>
          <ul data-start="3664" data-end="3778">
            <li data-start="3664" data-end="3700"><strong data-start="3666" data-end="3676">Email:</strong> <a rel="noopener">jalalkhan121@gmail.com</a></li>
            
            <li data-start="3742" data-end="3778"><strong data-start="3744" data-end="3756">Address:</strong> Bahawalpur, Pakistan</li>
          </ul>
          <hr data-start="3780" data-end="3783" />
          <h3 data-start="3785" data-end="3803"><strong data-start="3789" data-end="3803">Disclaimer</strong></h3>
          <p data-start="3807" data-end="4106">The information published on this website is for general informational purposes only. We make no representations or warranties of any kind regarding the accuracy, completeness, or reliability of any content on this site. All tenders and related documents must be verified with the issuing authority.</p>
</div></div>



  <?php
  include 'inc/footer.php';

  ?>
