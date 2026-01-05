<?php
include 'inc/header.php';
Session::CheckSession();
/*Session::CheckSession();
$sId =  Session::get('roleid');
if ($sId === '1') {*/ ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editTender'])) {

  $userAdd = $users->editTenderByAdmin($_POST,$_FILES);
}
if (isset($_GET['id'])) {
//echo "Yessssssss"; exit(0);
  $tenderSel = $users->getTenderInfoById(trim($_GET['id']));
}

if (isset($userAdd)) {
  echo $userAdd;
}


 ?>
 <!--============================================= CK EDITOR====================================-->
    <meta content="text/html; charset=utf-8" http-equiv="content-type" />

	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<script src="ckeditor/_samples/sample.js" type="text/javascript"></script>
	<link href="ckeditor/_samples/sample.css" rel="stylesheet" type="text/css" />
<style>
.pt-1, .py-1,.pt-3, .py-3 {
     padding-top: 0px !important; 
}
.form-group {
    margin-bottom: 1rem;
    width: 45%;
    float: left;
    margin-left: 36px;
    margin-top: 10px;
}
 @media screen and (max-width: 776px) {
	 .form-group {
    margin-bottom: 1rem;
    width: 92%;
	 }
</style>
 <div class="card ">
   <div class="card-header">
          <h3 class='text-center'>Change Tender</h3>
        </div>
        <div class="cad-body">
 		  <div style="width:98%; margin:0px auto">
            <form class="" action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" />
                <div class="form-group pt-3">
                  <label for="name">Tender</label>
                  <input type="text" id="slug-source" required="required" name="title" value="<?php echo $tenderSel->title; ?>"  class="form-control" onchange="generateSlug();"><br /><label for="name">Slug</label>
                    <input type="text" id="slug-target" required="required" name="slug" value="<?php echo $tenderSel->slug; ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label for="username">Type</label>
                  <input type="text" name="type" value="<?php echo $tenderSel->type; ?>" class="form-control">
                </div>
                <div class="form-group">
                  <label for="mobile">File Type</label>
                  <select class="form-control" name="fileType" id="fileType" onchange="showFileField(this.value);">
                      <option value="">Select</option>
                      <option value="internal" selected="selected">Internal (File e.g PDF)</option>
                      <option value="external">External (Link e.g. http://www.example.com/file.pdf)</option>

                    </select>
                </div>
                <div class="form-group" id="internal">
               
				
                  <label for="email">File</label> 
                   <?php 
				 $target_file = "uploads/".$tenderSel->link;
				 $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
				// Allow certain file formats
				if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg"
				|| $imageFileType == "gif") {
				?> <img width="80" height="80" src="uploads/<?php echo $tenderSel->link ?>"  />
                <?php } else { // "pdf", "doc", "docx"  ?>
                  <a href="uploads/<?php echo $tenderSel->link; ?>" target="_blank"><?php echo $tenderSel->link; ?></a>
                  <?php } ?>
                  <input type="file" name="fileToUpload" class="form-control">
                </div>
                 <div class="form-group" id="external" style="display:none">
                  <label for="email">Link</label>
                  <input type="text" name="link" value="<?php echo $tenderSel->link; ?>"  class="form-control">
                </div>
                <div class="form-group">
                  <label for="mobile">Status</label>
                  <select class="form-control" name="status" id="status">
                      <option value="">Select</option>
                      <option value="enabled" <?php if($tenderSel->status == "enabled") { echo 'selected'; } ?>>Active</option>
                      <option value="disabled" <?php if($tenderSel->status == "disabled") { echo 'selected'; } ?>>Deactive</option>

                    </select>
                </div>
                <div class="form-group">
                  <label for="mobile">Category</label>
                  <select class="form-control" name="category" id="category">
                      <option value="">Select</option>
                      <option value="Dawn Newspaper" <?php if($tenderSel->category == "Dawn Newspaper") { echo 'selected'; } ?>>Dawn Newspaper</option>
                      <option value="Express Newspaper" <?php if($tenderSel->category == "Dawn Newspaper") { echo 'selected'; } ?>>Express Newspaper</option>
                      <option value="The News International" <?php if($tenderSel->category == "The News International") { echo 'selected'; } ?>>The News International</option>
                      <option value="Jang Newspaper" <?php if($tenderSel->category == "Jang Newspaper") { echo 'selected'; } ?>>Jang Newspaper</option>
                      <option value="Nawa-i-Waqt Newspaper" <?php if($tenderSel->category == "Nawa i Waqt Newspaper") { echo 'selected'; } ?>>Nawa-i-Waqt Newspaper</option>
                      <option value="Daily Business Recorder" <?php if($tenderSel->category == "Daily Business Recorder") { echo 'selected'; } ?>>Daily Business Recorder</option>
                      <option value="Daily Mail" <?php if($tenderSel->category == "Daily Mail") { echo 'selected'; } ?>>Daily Mail</option>
                      <option value="The Nation" <?php if($tenderSel->category == "The Nation") { echo 'selected'; } ?>>The Nation</option>
                      <option value="Khabrain Newspaper" <?php if($tenderSel->category == "Khabrain Newspaper") { echo 'selected'; } ?>>Khabrain Newspaper</option>
                      <option value="Daily Ausaf" <?php if($tenderSel->category == "Daily Ausaf") { echo 'selected'; } ?>>Daily Ausaf</option>
                      <option value="Sama News" <?php if($tenderSel->category == "Sama News") { echo 'selected'; } ?>>Sama News</option>
                      <option value="Government Institutions" <?php if($tenderSel->category == "Government Institutions") { echo 'selected'; } ?>>Government Institutions</option>
                      <option value="Private Sector" <?php if($tenderSel->category == "Private Sector") { echo 'selected'; } ?>>Private Sector</option>
                      <option value="IO and NGOs Sector" <?php if($tenderSel->category == "IO and NGOs Sector") { echo 'selected'; } ?>>IO and NGOs Sector</option>
                      <option value="Online Tender Portals" <?php if($tenderSel->category == "Online Tender Portals") { echo 'selected'; } ?>>Online Tender Portals</option>
                      <option value="Others" <?php if($tenderSel->category == "Others") { echo 'selected'; } ?>>Others</option>

                    </select>
                </div>
                <div class="form-group">
                  <label for="bid_date">Bid Date</label>
                  <input type="datetime-local" name="bid_date" value="<?php echo $tenderSel->bid_date; ?>" class="form-control">
                </div>
                 <div class="form-group">
                  <label for="expiry_date">Expiry Date</label>
                  <input type="datetime-local" name="expiry_date" value="<?php echo $tenderSel->expiry_date; ?>"  class="form-control">
                </div>
                <div class="form-group">
                  <label for="password">Short Detail</label>
                  <textarea class="form-control" name="excerpt"><?php echo $tenderSel->excerpt; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="sel1">Description</label>
                    <textarea id="editor1" class="form-control" name="description"><?php echo $tenderSel->description; ?></textarea>

                    </select>
                </div>
                <div class="form-group">
                <?php if(isset($_GET['action']) && $_GET['action'] == "view") { ?>
                <a href="index.php" class="btn btn-danger">Back</a>
                <?php } else { ?>
                  <button type="submit" name="editTender" class="btn btn-success"> Save Tender</button>
                  <?php } ?>
                </div>


            </form>
          </div>


        </div>
      </div>

<?php
/*}else{

  header('Location:index.php');



}*/
 ?>
<script type="text/javascript">
function showFileField(val) {
	if(val == 'internal') {
		document.getElementById("internal").style="display:block;";
		document.getElementById("external").style="display:none;";
	} else {
		document.getElementById("internal").style="display:none;";
		document.getElementById("external").style="display:block;";
		}
	
	}
 //========================= CKEDITOR ==============================
// SKIN 
//skin : 'kama'
//skin : 'office2003'
//skin : 'v2'
				CKEDITOR.replace( 'editor1',

					{
						skin : 'kama'

					});
				

			</script>
  <?php
  include 'inc/footer.php';

  ?>
