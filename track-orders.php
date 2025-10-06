<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
		<meta name="description" content="">
		<meta name="author" content="">
	    <meta name="keywords" content="MediaCenter, Template, eCommerce">
	    <meta name="robots" content="all">

	    <title>Track Orders</title>
	    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
	    <link rel="stylesheet" href="assets/css/main.css">
	    <link rel="stylesheet" href="assets/css/red.css">
	    <link rel="stylesheet" href="assets/css/owl.carousel.css">
		<link rel="stylesheet" href="assets/css/owl.transitions.css">
		<link href="assets/css/lightbox.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/animate.min.css">
		<link rel="stylesheet" href="assets/css/rateit.css">
		<link rel="stylesheet" href="assets/css/bootstrap-select.min.css">
		<link rel="stylesheet" href="assets/css/config.css">
		<link href="assets/css/green.css" rel="alternate stylesheet" title="Green color">
		<link href="assets/css/blue.css" rel="alternate stylesheet" title="Blue color">
		<link href="assets/css/red.css" rel="alternate stylesheet" title="Red color">
		<link href="assets/css/orange.css" rel="alternate stylesheet" title="Orange color">
		<link href="assets/css/dark-green.css" rel="alternate stylesheet" title="Darkgreen color">
		<link rel="stylesheet" href="assets/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
		<link rel="shortcut icon" href="assets/images/favicon.ico">
	</head>
    <body class="cnt-home">
	
<header class="header-style-1">

	<!-- ============================================== TOP MENU ============================================== -->
<?php include('includes/top-header.php');?>
<!-- ============================================== TOP MENU : END ============================================== -->
<?php include('includes/main-header.php');?>
	<!-- ============================================== NAVBAR ============================================== -->
<?php include('includes/menu-bar.php');?>
<!-- ============================================== NAVBAR : END ============================================== -->

</header>
<!-- ============================================== HEADER : END ============================================== -->
<div class="breadcrumb" style="background-color: #f8f8f8; padding: 10px 0;">
		<div class="container">
			<div class="breadcrumb-inner">
				<ul class="list-inline list-unstyled">
					<li><a href="index.php" style="color: #333;">Home</a></li>
					<li class='active' style="color: #e74c3c;">Track your orders</li>
				</ul>
			</div>
		</div>
	</div>

	<!-- Track Order Section -->
	<div class="body-content outer-top-bd" style="padding: 60px 0;">
		<div class="container">
			<div class="track-order-page inner-bottom-sm">
				<div class="row">
					<div class="col-md-12">
						<h2 style="font-size: 32px; font-weight: bold; color: #e74c3c; text-align: center; margin-bottom: 30px;">Track Your Order</h2>
						<p style="font-size: 18px; text-align: center; color: #555; margin-bottom: 40px;">Please enter your Order ID and Registered Email to track your order. This information was given to you on your receipt and confirmation email.</p>

						<form class="register-form outer-top-xs" role="form" method="post" action="order-details.php" style="max-width: 500px; margin: 0 auto; padding: 30px; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
							<div class="form-group" style="margin-bottom: 20px;">
								<label class="info-title" for="orderid" style="font-size: 18px; color: #333;">Order ID</label>
								<input type="text" class="form-control unicase-form-control text-input" name="orderid" id="orderid" placeholder="Enter your Order ID" style="font-size: 16px; padding: 15px; border-radius: 6px; border: 1px solid #ddd;">
							</div>

							<div class="form-group" style="margin-bottom: 30px;">
								<label class="info-title" for="email" style="font-size: 18px; color: #333;">Registered Email</label>
								<input type="email" class="form-control unicase-form-control text-input" name="email" id="email" placeholder="Enter your Registered Email" style="font-size: 16px; padding: 15px; border-radius: 6px; border: 1px solid #ddd;">
							</div>

							<button type="submit" name="submit" class="btn-upper btn btn-primary checkout-page-button" style="font-size: 16px; padding: 15px 30px; background-color: #e74c3c; border-radius: 50px; border: none; color: #fff; width: 100%; cursor: pointer; transition: background-color 0.3s;">
								Track
							</button>
						</form>
					</div>
				</div><!-- /.row -->
			</div><!-- /.track-order-page -->

			<!-- Brands Carousel Section -->
			<?php include('includes/brands-slider.php'); ?>
		</div><!-- /.container -->
	</div><!-- /.body-content -->

</div>
</div>
<?php include('includes/footer.php');?>
	<script src="assets/js/jquery-1.11.1.min.js"></script>
	
	<script src="assets/js/bootstrap.min.js"></script>
	
	<script src="assets/js/bootstrap-hover-dropdown.min.js"></script>
	<script src="assets/js/owl.carousel.min.js"></script>
	
	<script src="assets/js/echo.min.js"></script>
	<script src="assets/js/jquery.easing-1.3.min.js"></script>
	<script src="assets/js/bootstrap-slider.min.js"></script>
    <script src="assets/js/jquery.rateit.min.js"></script>
    <script type="text/javascript" src="assets/js/lightbox.min.js"></script>
    <script src="assets/js/bootstrap-select.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
	<script src="assets/js/scripts.js"></script>

	<!-- For demo purposes – can be removed on production -->
	
	<script src="switchstylesheet/switchstylesheet.js"></script>
	
	<script>
		$(document).ready(function(){ 
			$(".changecolor").switchstylesheet( { seperator:"color"} );
			$('.show-theme-options').click(function(){
				$(this).parent().toggleClass('open');
				return false;
			});
		});

		$(window).bind("load", function() {
		   $('.show-theme-options').delay(2000).trigger('click');
		});
	</script>
	<!-- For demo purposes – can be removed on production : End -->

	

</body>
</html>