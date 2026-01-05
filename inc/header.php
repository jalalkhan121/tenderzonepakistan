<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// for website
define("SITE_URL","https://www.tenderzonepakistan.com");
//define("SITE_URL","http://localhost/tenderSimple");
/*
define("SITE_TITLE_SEO","Find Business Tenders & Procurement Opportunities");
define("SITE_DES_SEO","Tender Zone Pakistan is your one-stop platform for the latest government and private sector tenders across Pakistan. Find, search, and download tenders for free with ease. Stay updated with tender opportunities in construction, IT, healthcare, and more. Empowering businesses with real-time tender notifications.");
*/
$filepath = realpath(dirname(__FILE__));
include_once $filepath."/../lib/Session.php";
Session::init();

/*spl_autoload_register(function($classes){

  include 'classes/'.$classes.".php";

});*/
include "classes/Users.php";


$users = new Users();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editTender'])) {

  $userAdd = $users->editTenderByAdmin($_POST,$_FILES);
}
//if (isset($_GET['slug'])) {
//echo "Yessssssss"; exit(0);
//  $tenderSel = $users->getTenderInfoByCategory(trim($_GET['slug']));
//}

//--------------------- for index and viewTender ------------------------------
$currentUrl = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; 
$key = 'viewCategory'; 
$keyViewDetail = 'viewTender'; 
  
if (strpos($currentUrl, $key) == false && strpos($currentUrl, $keyViewDetail) == true) { // tender detail page SEO 
 $tenderSel = $users->getTenderInfoBySlug(trim($_GET['slug']));
$slugTitle = "Tender Zone - ".str_replace("-"," ",$_GET['slug']);
define("SITE_URL_SEO","https://www.tenderzonepakistan.com");
	define("SITE_TITLE_SEO",$slugTitle);
	define("SITE_DES_SEO",'Discover the latest tenders, bids, and procurement opportunities on our dedicated ePortal. Stay ahead with up-to-date listings of government, private sector, and other tenders, all in one place. Access detailed tender documents, deadlines, and requirements, just like a trusted newspaper, providing you with timely, relevant information to make informed business decisions. Your go-to platform for competitive tender opportunities.');
	
} 
else if (strpos($currentUrl, $key) == true && strpos($currentUrl, $keyViewDetail) == false) { // tender category page SEO
$tenderSel = $users->getTenderInfoByCategory(trim(str_replace("-"," ",$_GET['slug'])));
$slugTitle = "Tender Zone - ".str_replace("-"," ",$_GET['slug']);
define("SITE_URL_SEO","https://www.tenderzonepakistan.com");
	define("SITE_TITLE_SEO",$slugTitle);
	define("SITE_DES_SEO",'Discover comprehensive tender resources in Pakistan, including newspapers, e-portals, and opportunities from both the government and private sectors. Stay updated with the latest procurement notices, bid submissions, and project opportunities for businesses across various industries.');
	}
	else { //index and other CMS pages SEO
		define("SITE_URL_SEO","https://www.tenderzonepakistan.com");
   define("SITE_TITLE_SEO","Find Business Tenders & Procurement Opportunities");
   define("SITE_DES_SEO","Tender Zone Pakistan is your one-stop platform for the latest government and private sector tenders across Pakistan. Find, search, and download tenders for free with ease. Stay updated with tender opportunities in construction, IT, healthcare, and more. Empowering businesses with real-time tender notifications.");
		} 

/* green #019875, red #dc3545, dark green #346828 */
// for css
$theme_color = '#019875';
?><!DOCTYPE html>
<html lang="en" dir="ltr">
	<head>
	<meta charset="UTF-8">
	<meta name="language" content="en">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!------------------------ GOOGLE ADSENSE ------------------------------>
	<meta name="google-adsense-account" content="ca-pub-8349670175651372">
	<!----------------------------- favicon ---------------------------------->
	<link rel="icon" type="image/x-icon" href="<?php echo basename(__DIR__); ?>/../assets/images/pak-flag.png">

	<!--********************************************************************-->
	<!---------------------------- Meta tags for SEO ------------------------->
	<!--********************************************************************-->
	<!-- for google -->
	<title><?php echo SITE_TITLE_SEO; ?><?php /*?>| Latest Tenders <?php echo date('F Y'); ?><?php */?></title>
	<meta name="description" content="<?php echo SITE_DES_SEO; ?>">
	<!-- Keywords -->
	<meta name="keywords" content="tenders Pakistan, latest tenders, government tenders, private tenders, tender portal Pakistan, construction tenders, IT tenders, healthcare tenders, tenders Pakistan, latest tenders, government tenders, private tenders, tender portal Pakistan, online tender platform, Pakistan tender updates, construction tenders Pakistan, IT tenders Pakistan, healthcare tenders Pakistan, engineering tenders Pakistan, education tenders Pakistan, transportation tenders Pakistan, infrastructure tenders Pakistan, tender search Pakistan, real-time tender notifications, Download tenders Pakistan, public sector tenders, procurement opportunities Pakistan, e-tendering platform, how to find tenders in Pakistan, latest government tender notices Pakistan, private sector tenders in Pakistan, online tender bidding system, Pakistan tender opportunities <?php echo date('Y'); ?>, tenders in Karachi, tenders in Lahore, tenders in Islamabad, tenders in Punjab, tenders in Sindh">
	<!-- Author -->
	<meta name="author" content="<?php echo SITE_TITLE_SEO; ?>">
	<!-- Robots -->
	<meta name="robots" content="index, follow">
	<!--Use canonical tags to avoid duplicate content issues and indicate the preferred URL for search engines-->
	<link rel="canonical" href="<?php echo SITE_URL_SEO; ?>">
	<!-- Open Graph Meta Tags
Optimize for social sharing across platforms like Facebook, LinkedIn, and others:-->
	<?php 
if(!empty($tenderSel->link)) { // tender detail page
	$tenImg = $tenderSel->link;
	} else {
$a=array("img1.jpg","img2.jpg","img3.jpg","img4.jpg","img5.jpg","img6.jpg","img7.jpg","img8.jpg","img9.jpg");
$random_keys=array_rand($a,3);
$tenImg = $a[$random_keys[0]];
	}
?>
	<meta property="og:title" content="<?php echo SITE_TITLE_SEO; ?> | Latest Tenders <?php echo date('Y'); ?>">
	<meta property="og:description" content="<?php echo SITE_DES_SEO; ?>">
	<meta property="og:image" content="<?php echo SITE_URL_SEO; ?>/assets/tenderimg/<?php echo $tenImg; ?>">
	<meta property="og:url" content="<?php echo SITE_URL_SEO; ?>">
	<meta property="og:type" content="Tender">
	<!--Twitter Card Meta Tags
Optimize for Twitter sharing by including the following:-->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo SITE_TITLE_SEO; ?> | Latest Tenders <?php echo date('Y'); ?>">
	<meta name="twitter:description" content="<?php echo SITE_DES_SEO; ?>">
	<meta name="twitter:image" content="<?php echo SITE_URL_SEO; ?>/assets/tenderimg/<?php echo $tenImg; ?>">
	<!--Apple Touch Icons and Android Icons
Ensure your website supports bookmarks or shortcuts on mobile devices:-->
	<link rel="apple-touch-icon" href="<?php echo SITE_URL_SEO; ?>/apple-touch-icon.png">
	<link rel="icon" type="image/png" sizes="192x192" href="<?php echo SITE_URL_SEO; ?>/assets/tenderimg/<?php echo $tenImg; ?>">
	<!--Structured Data (Schema.org)
Implement structured data using JSON-LD for better indexing and rich snippets:-->
	<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "url": "<?php echo SITE_URL_SEO; ?>",
  "name": "<?php echo SITE_TITLE_SEO; ?>",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "<?php echo SITE_URL_SEO; ?>/category?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
	<!--*****************************************************************************-->
	<!---------------------------- Meta tags for SEO code end ------------------------->
	<!--*****************************************************************************-->

	<!--<meta name="viewport" content="width=720, initial-scale=1" />-->

	<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/bootstrap.min.css">
	<link href="https://use.fontawesome.com/releases/v5.0.4/css/all.css" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/style.css">
	<style>
.breadcrumb {
	padding: 0 0.5rem;
}
.breadcrumb ol {
	display: flex;
	flex-wrap: wrap;
	list-style: none;
	margin: 0;
	padding: 0;
	align-items: end;
}
.breadcrumb li:not(:last-child)::after {
	display: inline-block;
	margin: 0 0.25rem;
	content: "→";
}
.card {
	margin-top: 2px !important;
}
.txtYellow {
	color: #cfa971;
	font-weight: bold;
	font-size: 48px;
	text-shadow: 4px 5px 5px #0a0a0a;
}
.txtWhite {
	color: #ffffff;
	font-weight: bold;
	font-size: 48px;
	text-shadow: 4px 5px 5px #0a0a0a;
}
.slogan {
	display: block;
	margin-left: 40px;
	color: #FFF;
	font-size: 16px;
}
.bg-dark {
 background-color: <?php echo $theme_color;
?>!important;
}
a:link {
 color:<?php echo $theme_color;
?>;
}
.slogan {
	margin-left: 15px !important;
}
/* visited link */
/* visited link */
a:visited {
	color: #17a2b8;
}
a.btn-sm:visited {
	background-color: #17a2b8;
}
/* mouse over link */
a:hover {
	color: #17a2b8;
}
a.btn-sm:hover {
	background-color: #17a2b8;
}
/* selected link */
a:active {
 color: <?php echo $theme_color;
?>;
}
a.btn, a.btn-sm {
	color: #FFF;
}
.reg {
	width: 600px;
	margin: 0px auto;
	min-height: 405px;
}
table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {
	text-align: left;
}
.trhd, .btn-success {
 background-color: <?php echo $theme_color;
?>;
	color: white !important;
 border:solid 1px <?php echo $theme_color;
?>;
}
.table-bordered {
 border:solid 1px <?php echo $theme_color;
?>;
}
.odt {
	display: none;
}
.navbar-dark .navbar-nav .nav-link {
	font-size: 16px;
}
.navbar-dark .navbar-nav .nav-link:hover {
	color: #cfa971;
}
  /*.hdn{
    display:none;
  }*/

  /* Extra small devices (phones, 600px and down) */
  @media screen and (max-width: 776px) {
.card-body, .table {
	width: 100%;
}
.hdn {
	display: none;
}
td a.btn {
	margin-top: 8px !important;
}
.container {
	margin: 0px !important;
	padding: 0px !important;
}
/*=== for pdf view ======*/	  
.form-group {
	width: 98%;
	margin-left: 5px !important;
}
.tenderTitle {
	width: 70%;
}
.sr {
	width: 30px;
}
a:link {
 color:<?php echo $theme_color;
?>
}
/* visited link */
a:visited {
	color: #17a2b8;
}
a.btn-sm:visited {
	background-color: #17a2b8;
}
/* mouse over link */
a:hover {
	color: #17a2b8;
}
a.btn-sm:hover {
	background-color: #17a2b8;
}
/* selected link */
a:active {
	color: blue;
}
a.btn, a.btn-sm {
	color: #FFF;
}
.reg .form-group {
	margin: 0px 15px 15px;
	padding: 0px 15px;
}
input button {
	display: block !important;
	padding: 10px 20px !important;
	margin: 10px 10px !important;
}
.reg {
	width: 90%;
	padding: 20px;
}
a.btn-success {
	display: inline-block;
	margin-top: 8px;
}
.odt {
	display: block;
	color: #cfa971;
}
.row .col-sm-3 {
        margin-top: 21px;
    }
}

/* Small devices (portrait tablets and large phones, 600px and up) */
@media only screen and (min-width: 600px) {
}

/* Medium devices (landscape tablets, 768px and up) */
@media only screen and (min-width: 768px) {
...
}

/* Large devices (laptops/desktops, 992px and up) */
@media only screen and (min-width: 992px) {
...
}

/* Extra large devices (large laptops and desktops, 1200px and up) */
@media only screen and (min-width: 1200px) {
...
}
</style>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-7CQ7HQKCYX"></script>
	<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-7CQ7HQKCYX');
</script>
	<!-- Google tag end (gtag.js) -->
	<script type="text/javascript">
	function generateSlug() {

    const a = document.getElementById("slug-source").value.trim().replace(/\s+/g, " ");
 
    const b = a.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
 
    document.getElementById("slug-target").value = b;
 
   // document.getElementById("slug-target-span").innerHTML = b;
}
	</script>
	<!-- google adsense -->
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8349670175651372"
     crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=678243aac1886b001ae16e88&product=sticky-share-buttons&source=platform" async></script>
	</head>
	<body>
<div class="sharethis-sticky-share-buttons"></div>
<?php
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
  // Session::set('logout', '<div class="alert alert-success alert-dismissible mt-3" id="flash-msg">
  // <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
  // <strong>Success !</strong> You are Logged Out Successfully !</div>');
  Session::destroy();
} ?><div class="container">
<nav class="navbar navbar-expand-md navbar-dark bg-dark card-header" style="min-height: 105px;"> <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
  <h2 style="color:#ff9900"><i class="fa fa-envelope-open" style="font-size: 38px;color: #fff;">&nbsp;<span class="txtYellow">Tender</span> <span class="txtWhite">Zone</i></h2>
  <!--<img width="220px" src="assets/images/logo.png" />-->
  <p class="slogan">Connecting Opportunities, Building Futures</p>
  </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
    <ul class="navbar-nav ml-auto">
     <li><a class="nav-link" href="<?php echo SITE_URL; ?>"><i class="fas fa-home mr-2"></i>Home <span class="sr-only">(current)</span></a></li>
     
     <li><a class="nav-link" href="<?php echo SITE_URL; ?>/aboutus.php"><i class="fas fa-user mr-2"></i>About Us<span class="sr-only">(current)</span></a></li>
     <li><a class="nav-link opt" href="<?php echo SITE_URL; ?>/terms.php"><i class="fas fa-file mr-2"></i>Terms & Conditions <span class="sr-only">(current)</span></a></li>
     <li><a class="nav-link opt" href="<?php echo SITE_URL; ?>/privacy.php"><i class="fas fa-lock mr-2"></i>Privacy Policy <span class="sr-only">(current)</span></a></li>
   
     
          <li class="nav-item dropdown">
         <a class="nav-link dropdown-toggle" href="sdhfjsdhfjkdshfjkh" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
         <i class="fas fa-list mr-2"></i> All Tenders
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
           <a class="dropdown-item" href="<?php echo SITE_URL; ?>//viewCategory/The-News-International"> <!--<i class="fas fa-list mr-2"></i>-->The News International</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Express-Newspaper"> <!--<i class="fas fa-list mr-2"></i>-->Express Newspaper</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Daily-Mail"> <!--<i class="fas fa-list mr-2"></i>-->Daily Mail</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/The-Nation"> <!--<i class="fas fa-list mr-2"></i>-->The Nation</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Daily-Ausaf"> <!--<i class="fas fa-list mr-2"></i>-->Daily Ausaf</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Sama-News"> <!--<i class="fas fa-list mr-2"></i>-->Sama News</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Nawa-i-Waqt-Newspaper"> <!--<i class="fas fa-list mr-2"></i>-->Nawa-i-Waqt Newspaper</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/The-News-International"> <!--<i class="fas fa-list mr-2"></i>-->The News International</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Khabrain-Newspaper"> <!--<i class="fas fa-list mr-2"></i>-->Khabrain Newspaper</a>
          <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Daily-Business-Recorder"> <!--<i class="fas fa-list mr-2"></i>-->Daily Business Recorder</a>
          <div class="dropdown-divider"></div>
         <a class="dropdown-item" href="<?php echo SITE_URL; ?>/viewCategory/Others"> <!--<i class="fas fa-list mr-2"></i>-->Others</a>
        </div>
      </li> 
          <?php if (Session::get('id') == TRUE) { ?>
          <?php if (Session::get('roleid') == '1') { // ADMINISTRATOR 
		  echo '<style>.opt{display:none;}</style>';
		  ?>
         <?php /*?> <li><a class="nav-link" href="<?php echo SITE_URL; ?>/tenders.php"><i class="fab fa-500px mr-2"></i>Tenders <span class="sr-only">(current)</span></a></li>
          <li><a class="nav-link" href="<?php echo SITE_URL; ?>/tendersDeactive.php"><i class="fab fa-500px mr-2"></i>Tenders  Deactive <span class="sr-only">(current)</span></a></li>
          <li><a class="nav-link" href="<?php echo SITE_URL; ?>/addTender.php"><i class="fab fa-500px mr-2"></i>New Tender <span class="sr-only">(current)</span></a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo SITE_URL; ?>/users.php"><i class="fas fa-users mr-2"></i>User lists </span></a></li>
          <li class="nav-item <?php $path = $_SERVER['SCRIPT_FILENAME'];
                          $current = basename($path, '.php');
                          if ($current == 'addUser') {
                            echo " active ";
                          } ?>"> <a class="nav-link" href="<?php echo SITE_URL; ?>/addUser.php"><i class="fas fa-user-plus mr-2"></i>Add user </span></a> </li><?php */?>
                         
                          <li class="dropdown">
        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">Pages
        <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item"  href="<?php echo SITE_URL; ?>/tenders.php"><i class="fab fa-500px mr-2"></i>Tenders <span class="sr-only">(current)</span></a></li>
          <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/tendersDeactive.php"><i class="fab fa-500px mr-2"></i>Tenders  Deactive <span class="sr-only">(current)</span></a></li>
          <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/addTender.php"><i class="fab fa-500px mr-2"></i>New Tender <span class="sr-only">(current)</span></a></li>
          <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/users.php"><i class="fas fa-users mr-2"></i>User lists </span></a></li>
          <li class="nav-item <?php $path = $_SERVER['SCRIPT_FILENAME'];
                          $current = basename($path, '.php');
                          if ($current == 'addUser') {
                            echo " active ";
                          } ?>"> <a class="dropdown-item" href="<?php echo SITE_URL; ?>/addUser.php"><i class="fas fa-user-plus mr-2"></i>Add user </span></a> </li>
        </ul>
      </li>
          <?php  } ?>
          <li class="nav-item <?php $path = $_SERVER['SCRIPT_FILENAME'];
      				$current = basename($path, '.php');
      				if ($current == 'profile') {
      					echo "active ";
      				} ?>"> <a class="nav-link" href="<?php echo SITE_URL; ?>/profile.php?id=<?php echo Session::get("id"); ?>"><i class="fab fa-500px mr-2"></i>Profile <span class="sr-only">(current)</span></a> </li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo SITE_URL; ?>?action=logout"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a> </li>
          <?php }else{ ?>
         
      <!--<li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#">Page 1
        <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li><a href="#">Page 1-1</a></li>
          <li><a href="#">Page 1-2</a></li>
          <li><a href="#">Page 1-3</a></li>
        </ul>
      </li>-->
         
      <li class="nav-item <?php $path = $_SERVER['SCRIPT_FILENAME'];
                          $current = basename($path, '.php');
                          if ($current == 'register') {
                            echo " active ";
                          }?>"> <a class="nav-link" href="<?php echo SITE_URL; ?>/register.php"><i class="fas fa-user-plus mr-2"></i>Register</a> </li>
          <li class="nav-item <?php $path = $_SERVER['SCRIPT_FILENAME'];
                    				$current = basename($path, '.php');
                    				if ($current == 'login') {
                    					echo " active ";
                    				}?>"> <a class="nav-link" href="<?php echo SITE_URL; ?>/login.php"><i class="fas fa-sign-in-alt mr-2"></i>Login</a> </li>
          <?php } ?>
        </ul>
  </div>
</nav>