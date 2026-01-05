<?php
include 'inc/header.php';
//Session::CheckSession();
/*Session::CheckSession();
$sId =  Session::get('roleid');
if ($sId === '1') {*/ ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editTender'])) {

  $userAdd = $users->editTenderByAdmin($_POST,$_FILES);
}
if (isset($_GET['slug'])) {
//echo "Yessssssss"; exit(0);
  $tenderSel = $users->getTenderInfoBySlug(trim($_GET['slug']));
}

if (isset($userAdd)) {
  echo $userAdd;
}


 ?>
<style>
.pt-1, .py-1,.pt-3, .py-3 {
     padding-top: 0px !important; 
}
.form-group {
    margin-bottom: 1rem;
    width: 95%;
    float: left;
    margin-left: 36px;
    margin-top: 10px;
}
  @media screen and (max-width: 576px) {
/*=== for pdf view on mobile ======*/	  
 .form-group {
    width: 98%;
    margin-left: 5px !important;
}
}


.portfolio-details .portfolio-info {
    padding: 30px;
    box-shadow: 0px 0 30px rgba(69, 80, 91, 0.08);
}
</style>
<link rel="stylesheet" href="assets/viewDetail.css">
 <div class="card ">
 <div class="" style="background-color:#efefe5; height:40px;"><marquee direction="right" behavior="scroll" style="font-family:Georgia, 'Times New Roman', Times, serif; font-size:18px;line-height:40px;color:#6c757d;
    text-shadow: 0px 0px 0px #383d41;">ٹینڈر زون میں خوش آمدید۔۔۔! ٹینڈرہب میں مختلف اخبارات سے کئی قسم کےسرکاری(گورنمنٹ) اور نجی(پرائیوٹ) ٹینڈرزکی تشہیرکی جاتی ہے۔یہاں پر آپ مفت میں کسی بھی قسم کا ٹینڈردیکھ سکتے ہیں اور خاص طور پر اُسےڈاؤن لوڈ کر سکتے ہیں۔ شکریہ</marquee></div>
   <div class="card-header">
          <h3 class='text-center'>Tender Detail</h3>
        </div>
        <div class="cad-body">
 		       <div style="width:98%; margin:0px auto">

      <main id="mainOld">

        <!-- ======= Portfolio Details Section ======= -->
        <section id="portfolio-details" class="portfolio-details">
          <div class="container">

            <div class="row gy-4">

              <div class="col-lg-8">
              <div class="form-group pt-3">
                          <h3><?php echo $tenderSel->title; ?> <?php //echo $tenderSel->link; ?></h3>
                          <p><?php echo $tenderSel->excerpt; ?></p> 
                        </div>
                       
                        
                        <div class="form-group" id="internal">
                      <?php 
                $target_file = "uploads/".$tenderSel->link;
                $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                // Allow certain file formats
                if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg"
                || $imageFileType == "gif") {
                ?> <img width="100%" src="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link ?>"  /> <a class="btn btn-success" href="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" target="_blank"> <i class="fa fa-download"></i> Download</a>
                        <?php } else { // "pdf", "doc", "docx"  ?>
                        <iframe src="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" width="100%" height="400px"></iframe>
                          <a class="btn btn-success" href="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" target="_blank"> <i class="fa fa-download"></i> Download</a>
                          <?php } ?>
                          
                        </div>
              </div>

              <div class="col-lg-4">
                <div class="portfolio-info">
                  <h3>Tender Information</h3>
                  <ul>
                  <?php if(!empty($tenderSel->type)) { ?>
                    <li><strong>Type</strong>: <?php echo $tenderSel->type; ?></li>
                    <?php } if(!empty($tenderSel->category)) { ?>
                    <li><strong>Category</strong>: <?php echo $tenderSel->category; ?></li>
                    <?php } if(!empty($tenderSel->bid_date)) { ?>
                    <li><strong>Bid Opening Date</strong>: <?php echo date('F d, Y',strtotime($tenderSel->bid_date)); ?></li>
                    <?php } if(!empty($tenderSel->expiry_date)) { ?>
                    <li><strong>Bid Expiry date</strong>: <?php echo date('F d, Y',strtotime($tenderSel->expiry_date)); ?></li>
                    <?php } if(!empty($tenderSel->description)) { ?>
                    <li><strong>Description</strong>: <?php echo $tenderSel->description; ?></li>
                    <?php } ?>
                  </ul>
                </div>
                <div class="portfolio-description">
                  <h3><?php echo $tenderSel->title; ?></h3>
                  <p>
                  <?php echo $tenderSel->description; ?>
                  </p>
                  <a style="display:block;float:right;" href="<?php echo SITE_URL; ?>" class="btn btn-dark"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
              </div>

            </div>

          </div>
        </section><!-- End Portfolio Details Section -->

        </main><!-- End #main -->

    </div>
  </div>
</div>
<?php
/*}else{

  header('Location:index.php');



}*/
 ?>
<script>
function showFileField(val) {
	if(val == 'internal') {
		document.getElementById("internal").style="display:block;";
		document.getElementById("external").style="display:none;";
	} else {
		document.getElementById("internal").style="display:none;";
		document.getElementById("external").style="display:block;";
		}
	
	}
</script>
  <?php
  include 'inc/footer.php';

  ?>
