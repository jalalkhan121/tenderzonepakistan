<?php
include 'inc/header.php';

Session::CheckSession();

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
        <div class="card-header">
          <h3><i class="fas fa-users mr-2"></i>Tender list <span class="float-right">Welcome! <strong>
            <span class="badge badge-lg badge-secondary text-white">
<?php
$actWidth = '18%';
$username = Session::get('username');
if (isset($username)) {
  echo $username;
  $actWidth = '23%';
}
 ?></span>

          </strong></span></h3>
        </div>
        <div class="card-body pr-2 pl-2">

          <table id="example" class="table table-striped table-bordered" style="width:100%">
                  <thead>
                    <tr>
                      <th class="text-center">SL</th>
                      <th width='15%' class="text-center">Tender</th>
                      <th class="text-center">Status</th>
                      <th width='15%' class="text-center">Detail</th>
                      <th class="text-center">Link</th>
                      <th class="text-center">Category</th>
                      <th width="18%" class="text-center">Bid Date & Time</th>
                      <th width='<?php echo $actWidth;?>' class="text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php

                      $allUser = $users->selectAllTenderData();

                      if ($allUser) {
                        $i = 0;
                        foreach ($allUser as  $value) {
                          $i++;

                     ?>

                      <tr class="text-center"
                      <?php if (Session::get("id") == $value->id) {
                        echo "style='background:#d9edf7' ";
                      } ?>
                      >

                        <td><?php echo $i; ?></td>
                        <td><a class="" href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>" title="Show Detail"><strong><?php echo $value->title; ?></strong><br  /><i class="odt">Open Date: <?php echo date('F d, Y',strtotime($value->bid_date));  ?></i></a></td>
                        <td><?php echo $value->status; ?> <br>
                          <?php if ($value->status == 'enabled') {
                          echo "<span class='badge badge-lg badge-primary text-white'>Active</span>";
                        }else {
                            echo "<span class='badge badge-lg badge-danger text-white'>Deactive</span>";
                        } ?></td>
                        <td><?php echo substr($value->excerpt,0,15); ?></td>

                        <td><?php echo $value->link; ?></td>
                        <td>
                          <?php echo $value->category; ?>

                        </td>
                        <td><span class="badge badge-lg badge-dark text-white"><?php echo date('d-M-Y',strtotime($value->bid_date))." at ".date('H:i',strtotime($value->bid_date));  ?></span></td>

                        <td>
                       <?php if (Session::get('id') == TRUE) { ?>
            				<?php if (Session::get('roleid') == '1') { ?>
                            <a class="btn btn-success btn-sm
                            " href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>">View</a>
                            <a class="btn btn-info btn-sm " href="<?php echo SITE_URL; ?>/editTender.php?id=<?php echo $value->id;?>">Edit</a>
                            <a onclick="return confirm('Are you sure To Delete ?')" class="btn btn-danger btn-sm " href="<?php echo SITE_URL; ?>/?remove=<?php echo $value->id;?>">Remove</a>
                            <a class="btn btn-warning btn-sm " href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>">Download</a>
                            <?php }
							else {
								?><a class="btn btn-info btn-sm
                            " href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>"> Detail</a>
							
							<a class="btn btn-success btn-sm " href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>">Download</a><?php
								}} else {
								?><a class="btn btn-info btn-sm
                            " href="<?php echo SITE_URL; ?>/viewTender/<?php echo $value->slug;?>">Detail</a>
							<a class="btn btn-success btn-sm " href="<?php echo SITE_URL; ?>/uploads/<?php echo $value->link;?>">Download</a><?php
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

        </div>
      </div>



  <?php
  include 'inc/footer.php';

  ?>
