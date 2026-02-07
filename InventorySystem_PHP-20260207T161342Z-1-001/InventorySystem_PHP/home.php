<?php
  $page_title = 'Home Page';
  require_once('includes/load.php');
  if (!$session->isUserLoggedIn(true)) { redirect('index.php', false);}
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
 <div class="col-md-12">
    <div class="panel">
      <div class="jumbotron text-center">
         <h1>Welcome User <hr> Inventory Management System</h1>
         <p>Browse around to find out the pages that you can access!</p>
      </div>
      <div class="mtb-12ss">
      <div id="carouselExample" class="carousel slide mt-4" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="libs/images/LOGO.png" class="d-block w-100" alt="Image 1">
          </div>
          <div class="carousel-item">
            <img src="path/to/your/image2.jpg" class="d-block w-100" alt="Image 2">
          </div>
          <div class="carousel-item">
            <img src="path/to/your/image3.jpg" class="d-block w-100" alt="Image 3">
          </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExample" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExample" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
 </div>
</div>
      
<?php include_once('layouts/footer.php'); ?>