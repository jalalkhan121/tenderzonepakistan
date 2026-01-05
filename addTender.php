<?php
include 'inc/header.php';
Session::CheckSession();
/*Session::CheckSession();
$sId =  Session::get('roleid');
if ($sId === '1') {*/ 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addTender'])) {
//echo "Yessssssss"; exit(0);
  $userAdd = $users->addNewTenderByAdmin($_POST,$_FILES);
}

if (isset($userAdd)) {
  echo $userAdd;
}

// <!--============================================= CK EDITOR====================================-->
?>
<meta content="text/html; charset=utf-8" http-equiv="content-type" />
<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
<script src="ckeditor/_samples/sample.js" type="text/javascript"></script>
<link href="ckeditor/_samples/sample.css" rel="stylesheet" type="text/css" />
<style>
.pt-1, .py-1, .pt-3, .py-3 {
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
    <h3 class='text-center'>Add New Tender</h3>
  </div>
  <div class="cad-body">
    <div style="width:98%; margin:0px auto">
      <form class="" action="" method="post" enctype="multipart/form-data">
        <div class="form-group pt-3">
          <label for="name">Tender</label>
          <input type="text" id="slug-source" onchange="generateSlug();" required="required" name="title"  class="form-control">
          <br />
          <label for="name">Slug</label>
          <input type="text" id="slug-target" required="required" name="slug"  class="form-control">
        </div>
        <div class="form-group">
          <label for="username">Tender Type</label>
          <input type="text" name="type"  class="form-control">
        </div>
        <div class="form-group">
          <label for="mobile">File Type</label>
          <select class="form-control" name="fileType" id="fileType" onchange="showFileField(this.value);">
            <option value="">Select</option>
            <option selected="selected" value="internal">Internal (File e.g PDF)</option>
            <option value="external">External (Link e.g. http://www.example.com/file.pdf)</option>
          </select>
        </div>
        <div class="form-group" id="internal">
          <label for="email">File</label>
          <input type="file" required="required" name="fileToUpload"  class="form-control">
        </div>
        <div class="form-group" id="external" style="display:none">
          <label for="email">Link</label>
          <input type="text" name="link"  class="form-control">
        </div>
        <div class="form-group">
          <label for="mobile">Status</label>
          <select class="form-control" required name="status" id="category">
            <option value="">Select</option>
            <option value="enabled" selected="selected">Active</option>
            <option value="disabled">Deactive</option>
          </select>
        </div>
        <div class="form-group">
          <label for="mobile">Category</label>
          <select class="form-control" name="category" id="category">
            <option value="">Select</option>
            <option value="Dawn Newspaper">Dawn Newspaper</option>
            <option value="Express Newspaper">Express Newspaper</option>
            <option value="The News International">The News International</option>
            <option value="Jang Newspaper">Jang Newspaper</option>
            <option value="Nawa i Waqt Newspaper">Nawa-i-Waqt Newspaper</option>
            <option value="Daily Business Recorder">Daily Business Recorder</option>
            <option value="Daily Mail">Daily Mail</option>
            <option value="The Nation">The Nation</option>
            <option value="Khabrain Newspaper">Khabrain Newspaper</option>
            <option value="Daily Ausaf">Daily Ausaf</option>
            <option value="Sama News">Sama News</option>
            <option value="Government Institutions">Government Institutions</option>
            <option value="Private Sector">Private Sector</option>
            <option value="IO and NGOs Sector">IO and NGOs Sector</option>
            <option value="Online Tender Portals">Online Tender Portals</option>
            <option selected="selected" value="Others">Others</option>
          </select>
        </div>
        <div class="form-group">
          <label for="bid_date">Bid Date</label>
          <input type="datetime-local" required="required" name="bid_date" class="form-control">
        </div>
        <div class="form-group">
          <label for="expiry_date">Expiry Date</label>
          <input type="datetime-local" required="required" name="expiry_date"  class="form-control">
        </div>
        <div class="form-group">
          <label for="excerpt">Short Detail</label>
          <textarea class="form-control" name="excerpt"></textarea>
        </div>
        <div class="form-group" style="width:100%;">
          <label for="sel1">Description</label>
          <textarea id="editor1" class="form-control" name="des"></textarea>
          </select>
        </div>
        <div class="form-group">
          <button type="submit" name="addTender" class="btn btn-success"> Save Tender </button>
        </div>
      </form>
    </div>
  </div>
</div><?php
/*}else{

  header('Location:index.php');



}*/
 ?><script type="text/javascript">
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
				

			</script><?php
  include 'inc/footer.php';
  ?>