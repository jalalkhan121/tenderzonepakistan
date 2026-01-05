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
          <h3><i class="fas fa-envelope mr-2"></i>Tender list<span class="float-right">Welcome! <strong>
            <span class="badge badge-lg badge-secondary text-white">
<?php
$actWidth = '18%';
$username = Session::get('username');
if (isset($username)) {
  echo $username;
  $actWidth = '22%';
}
 ?>
 
 </span>

          </strong></span></h3>
        </div>
 <nav aria-label="Breadcrumb" class="breadcrumb">
  <ol>
    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
    <li><span aria-current="page"><?php echo str_replace("-"," ",$_GET['slug']); ?></span></li>
    <!--<li><a href="#">Sub Category</a></li>
    <li><a href="#">Type</a></li>
    <li><span aria-current="page">Product</span></li>-->
  </ol>
</nav>      
        <div class="card-body pr-2 pl-2"><center><h2><?php echo str_replace("-"," ",$_GET['slug']); ?><div class="col-sm-3"><a  class="" title="View Detail" href="<?php echo SITE_URL; ?>/viewCategory/<?php echo str_replace(" ","-",$_GET['slug']); ?>"><strong><?php //echo $Category->category; ?></strong><?php /*?><img style="vertical-align:middle !important" class="img-thumbnail" src="<?php echo SITE_URL; ?>/assets/images/<?php echo str_replace(" ","-",$_GET['slug']); ?>.jpg" /><?php */?></a></div></center></h2>

          <table id="example" cellpadding="0" cellspacing="0" class="table table-light table-striped table-bordered" style="width:100%">
                  <thead>
                    <tr class="trhd">
                      <th class="sr text-center">SL</th>
                      <th class="tenderTitle text-center">Tender Title</th>
                      <th class="text-center hdn">Status</th>
                      <th width='21%' class="text-center hdn">Detail</th><!--
                      <th class="text-center hdn">Category</th>-->
                      <th width='18%' class="hdn text-center">Published Date</th>
                      <th width='<?php echo $actWidth;?>' class="text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                     // get tenders by category slug
						  //$tenderSel = $users->getTenderInfoByCategory(trim(str_replace("-"," ",$_GET['slug'])));

                      if ($tenderSel) {
                        $i = 0;
                        foreach ($tenderSel as  $value) {
                          $i++;

                     ?>

                      <tr class="text-center"
                      <?php if (Session::get("id") == $value->id) {
                        echo "style='background:#d9edf7' ";
                      } ?>
                      >

                        <td class=""><?php echo $i; ?></td>
                        <td><a class="" href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>" title="Show Detail"><strong><?php echo $value->title; ?></strong><br  /><i class="odt">Published Date: <?php echo date('F d, Y',strtotime($value->created_date));  ?></i></a></td>
                        <td class="hdn"><?php //echo $value->status; ?>
                          <?php if ($value->status == 'enabled') {
                          echo "<span>Active</span>";
                        }else {
                            echo "<span>Deactive</span>";
                        } ?></td>
                        <td class="hdn" align="left"><?php echo substr($value->excerpt,0,35); ?></td>
                        <?php /*?><td class="hdn">
                          <?php echo $value->category; ?>

                        </td><?php */?>
                        <td class="hdn"><span class=""><?php echo date('F d, Y',strtotime($value->created_date));  ?></span><br  />
                       <?php /*?> <span class="badge text-danger">Expiry:<?php echo date('F-d-Y',strtotime($value->expiry_date));  ?></span><?php */?></td>

                        <td>
                         <?php if (Session::get('id') == TRUE) { ?>
            				<?php if (Session::get('roleid') == '1') { ?>
                           <a class="" href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>" title="Show Detail"><strong>View</strong></a>
                             | <a class="" href="<?php echo SITE_URL; ?>/editTender.php?id=<?php echo $value->id;?>" title="Edit">Edit</a>
                             | <a onclick="return confirm('Are you sure To Delete ?')" class="" href="<?php echo SITE_URL; ?>/?remove=<?php echo $value->id;?>" title="Delete">Delete</a>
                             | <a class="" title="Download" href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>">Download</a>
                            <?php }
							else {
								?><a class="" href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>" title="Show Detail"><strong>View</strong></a> &nbsp; <a  class="btn-sm btn-success" title="Download" href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>"><strong>Download</strong></a>
							
							
							<?php
								}} else {
								?><a class="btn-sm btn-success" href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>" title="Show Detail"><strong>View</strong></a> &nbsp; <a  class="btn-sm btn-success" title="Download" href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>"><strong>Download</strong></a>
							 
							<?php
								} ?>
                  

                        </td>
                      </tr>
                    <?php }}else{ ?>
                      <tr class="text-center">
                      <td colspan="8">No tender availabe now !</td>
                    </tr>
                    <?php } ?>

                  </tbody>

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

		</div>
      </div>

<script>
/*function perPageItems(num) { alert(num);
// Get the select element by its name
var selectElement = document.getElementsByName('example_length')[0];
// Change the selected value (for example, setting it to "2")
selectElement.value = num;
}
perPageItems(50);*/

</script>

  <?php
  include 'inc/footer.php';

  ?>