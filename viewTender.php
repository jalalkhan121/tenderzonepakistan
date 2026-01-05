<?php
include 'inc/header.php';
//Session::CheckSession();
/*Session::CheckSession();
$sId =  Session::get('roleid');
if ($sId === '1') {*/ ?>

<?php

if (isset($userAdd)) {
  echo $userAdd;
}
// $tenderSel = $users->getTenderInfoBySlug(trim($_GET['slug']));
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
.zoomable {
      transition: transform 0.3s ease;
	  z-index:1000;
    }
.relten{
	margin-top: 10px;
	}
.relten a{
	font-size: 17px;
	}
.relten small{
	font-size: 12px;
	color:#cfa971;
	}	
</style>
 <script src="https://cdn.jsdelivr.net/npm/medium-zoom/dist/medium-zoom.min.js"></script>
<link rel="stylesheet" href="assets/viewDetail.css">
 <div class="card ">
 <div class="" style="background-color:#efefe5; height:40px;"><marquee direction="right" behavior="scroll" style="font-family:Georgia, 'Times New Roman', Times, serif; font-size:18px;line-height:40px;color:#6c757d;
    text-shadow: 0px 0px 0px #383d41;">ٹینڈر زون میں خوش آمدید۔۔۔! ٹینڈر زون میں مختلف اخبارات سے کئی قسم کےسرکاری(گورنمنٹ) اور نجی(پرائیوٹ) ٹینڈرزکی تشہیرکی جاتی ہے۔یہاں پر آپ مفت میں کسی بھی قسم کا ٹینڈردیکھ سکتے ہیں اور خاص طور پر اُسےڈاؤن لوڈ کر سکتے ہیں۔ شکریہ</marquee></div>
    <nav aria-label="Breadcrumb" class="breadcrumb">
  <ol>
    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
    <li><span aria-current="page"><a href="<?php echo SITE_URL; ?>/viewCategory/<?php echo @str_replace(" ","-",@$tenderSel->category); ?>"><?php echo @str_replace("-"," ",@$tenderSel->category); ?></a></span></li>
    <li><span aria-current="page"><?php echo @$tenderSel->title; ?></span></li>
    <!--<li><a href="#">Sub Category</a></li>
    <li><a href="#">Type</a></li>-->
  </ol>
</nav>   
   <div class="card-header">
          <h3 class='text-center'>Tender Detail</h3>
        </div>
         
        <div class="cad-body">
 		       <div style="width:98%; margin:0px auto">

      <main id="mainOld">

        <!-- ======= Portfolio Details Section ======= -->
        <section id="portfolio-details" class="portfolio-details">
          <div class="container">
		<?php if(!empty($tenderSel->title)) { ?>
            <div class="row gy-4">

              <div class="col-lg-8">
              <div class="form-group pt-3">
              
                          <h3><?php echo $tenderSel->title; ?> <?php //echo $tenderSel->link; ?></h3>
                          <p><?php echo $tenderSel->excerpt; ?></p> 
                          
                          <table width="100%" border="0" cellspacing="5" cellpadding="5">
                              <tr>
                                <td><strong>Type</strong>:</td>
                                <td><?php echo $tenderSel->type; ?></td>
                              </tr>
                              <tr>
                                <td><strong>Reference</strong>: </td>
                                <td><?php echo $tenderSel->category; ?></td>
                              </tr>
                              <tr>
                                <td><strong>Bid Opening Date:</strong></td>
                                <td><?php echo date('F d, Y',strtotime($tenderSel->bid_date)); ?></td>
                              </tr>
                              <tr>
                                <td><strong>Bid Expiry Date:</strong></td>
                                <td><?php echo date('F d, Y',strtotime($tenderSel->expiry_date)); ?></td>
                              </tr>
                          </table>

                        </div>
                       
                        
                        <div class="form-group" id="internal">
                      <?php 
                $target_file = "uploads/".$tenderSel->link;
                $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
                // Allow certain file formats
                if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg"
                || $imageFileType == "gif") {
                ?> <img class="zoomable" width="100%" src="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link ?>"  />
                 
                        <?php } else { // "pdf", "doc", "docx"  ?>
                        <iframe src="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" width="100%" height="400px"></iframe>
                          <a class="btn btn-success" href="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" target="_blank"> <i class="fa fa-download"></i> Download</a>
                          <?php } ?>
                          <hr />
                          <?php echo $tenderSel->description; ?>
                          
                          
                          <hr />
                          <a class="btn btn-success" href="<?php echo SITE_URL; ?>/uploads/<?php echo $tenderSel->link; ?>" target="_blank"> <i class="fa fa-download"></i> Download</a>
                           <a style="display:block;float:right;" href="<?php echo SITE_URL; ?>" class="btn btn-dark"><i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                        
              </div>

              <div class="col-lg-4">
                <div class="portfolio-info">
                  <?php /*?><h3>Tender Information</h3>
                  <ul>
                  <?php if(!empty($tenderSel->type)) { ?>
                    <li><strong>Type</strong>: <?php echo $tenderSel->type; ?></li>
                    <?php } if(!empty($tenderSel->category)) { ?>
                    <li><strong>Category</strong>: <?php echo $tenderSel->category; ?></li>
                    <?php } if(!empty($tenderSel->bid_date)) { ?>
                    <li><strong>Bid Opening Date</strong>: <?php echo date('F d, Y',strtotime($tenderSel->bid_date)); ?></li>
                    <?php } if(!empty($tenderSel->expiry_date)) { ?>
                    <li><strong>Bid Expiry date</strong>: <?php echo date('F d, Y',strtotime($tenderSel->expiry_date)); ?></li>
                    <?php } if(!empty($tenderSel->excerpt)) { ?>
                    <li><strong>Description</strong>: <?php echo $tenderSel->excerpt; ?></li>
                    <?php } ?>
                  </ul><?php */
				  
				 $relatedTender = $users->selectAllTenderCategory($tenderSel->category);
				 echo '<h3>Related Tender</h3>';
				 echo '<ol>';
				 //print_r($relatedTender);
				 foreach($relatedTender as $related) {
					 echo '<li class="relten"> &nbsp;<a class="" href="'.SITE_URL.'/viewTender/'.$related->slug.'" title="Show Detail"><strong>'. $related->title.'</strong><br  /><small class="odtOLD">Published Date: '.date("F d, Y",strtotime($related->created_date)).'</small></a></li>';
					 }
				  ?>
                  </ol>
                </div>
                <div class="portfolio-description">
                  <h3><?php //echo $tenderSel->title; ?></h3>
                  <p>
                  <?php //echo $tenderSel->description; ?>
                  </p>
                  <?php /*?><a style="display:block;float:right;" href="<?php echo SITE_URL; ?>" class="btn btn-dark"><i class="fa fa-arrow-left"></i> Back</a><?php */?>
                </div>
              </div>

            </div>
            <?php
						 } else{
						
						 ?>
						<table width="100%" border="0" cellspacing="5" cellpadding="5">
                              <tr>
                                <td height="275" valign="top"><h3>This tender has been expired <a href="<?php echo SITE_URL; ?>">Click here</a> to find more tenders</h3>:</td></td>
                              </tr>
                             
                          </table>
                          <hr />
             <center><h2>News Papers & Resources</h2></center>             
            <div class="row">
            <?php 
             $allCategories = $users->getTenderCategories();
            
                      if ($allCategories) {
                        $i = 0;
                        foreach ($allCategories as $Category) {
                            ?>
                            <div class="col-sm-3"><a  class="" title="View Detail" href="<?php echo SITE_URL; ?>/viewCategory/<?php echo str_replace(" ","-",$Category->category); ?>"><strong style="font-size:18px; line-height:24px;"><i class="fas fa-arrow-right mr-2"></i> <?php echo $Category->category; ?></strong></a></div>
                            <?php
                          $i++;
                        }
                      }
            
            
            ?>
            </div>
						<?php
						
						}
						 ?>

          </div>
        </section><!-- End Portfolio Details Section -->

        </main><!-- End #main -->

    </div>
  </div>
</div>

  <script>
    mediumZoom('img', {
      margin: 24,
      background: '#000',
      scrollOffset: 0
    });
  </script>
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
	///////////////////// zoom ////////////////////////////
	
   /* const zoomableElement = document.querySelector('.zoomable');
    let isZoomed = false;

    zoomableElement.addEventListener('click', function() {
      if (isZoomed) {
        zoomableElement.style.transform = 'scale(1)';
      } else {
        zoomableElement.style.transform = 'scale(2)';
      }
      isZoomed = !isZoomed;
    });*/
  </script>
  <?php
  include 'inc/footer.php';

  ?>
