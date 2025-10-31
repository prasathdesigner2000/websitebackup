<?php

include 'db_connection.php';
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Vanitha Fireworks</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/favicon.jpg"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/themify/themify-icons.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/Linearicons-Free-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/elegant-font/html-css/style.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
<!--===============================================================================================-->
  
</head>
<body>
<!-- Messenger Chat plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "111101420602779");
      chatbox.setAttribute("attribution", "biz_inbox");

      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v11.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>
	<!-- Header -->
	<header class="header1">
		<!-- Header desktop -->
		<div class="container-menu-header">
			

			<div class="wrap_header">
				<!-- Logo -->
				<a href="index.php" class="logo">
					<img src="images/icons/logo.png" alt="IMG-LOGO">  
				</a>

				<!-- Menu -->
				<div class="wrap_menu">
					<nav class="menu">
						<ul class="main_menu" style="margin-left:160px;">
							<li>
								<a href="index.php" >Home</a>
								
							</li>

							<li>
								<a href="about.php">About Us</a>
							</li>

							<li>
								<a href="product.php">Products</a>
                                
							</li>

							<li>
								<a href="https://www.google.com/search?q=Vanitha+Fireworks+Industries,+Unnamed+Road,+Senayapuram+Colony,+Sivakasi,+Tamil+Nadu+626123&ludocid=13506773781127384530#lrd=0x3b06cee4c3ed3e8f:0xbb71b33125a84dd2,1,,," target="_blank">Reviews</a>
							</li>

							<li>
								<a href="safety_tips.php">Safety Tips</a>
							</li>

						

							<li class="sale-noti">
								<a href="contact.php">Contact</a>
							</li>
						</ul>
					</nav>
				</div>

				<!-- Header Icon -->
				<!--<div class="header-icons">
					<a href="#" class="header-wrapicon1 dis-block">
						<img src="images/icons/icon-header-01.png" class="header-icon1" alt="ICON">
					</a>

					<span class="linedivide1"></span>

					<div class="header-wrapicon2">
						<img src="images/icons/icon-header-02.png" class="header-icon1 js-show-header-dropdown" alt="ICON">
						<span class="header-icons-noti">0</span>

					
						<div class="header-cart header-dropdown">
							<ul class="header-cart-wrapitem">
								<li class="header-cart-item">
									<div class="header-cart-item-img">
										<img src="images/item-cart-01.jpg" alt="IMG">
									</div>

									<div class="header-cart-item-txt">
										<a href="#" class="header-cart-item-name">
											White Shirt With Pleat Detail Back
										</a>

										<span class="header-cart-item-info">
											1 x $19.00
										</span>
									</div>
								</li>

								<li class="header-cart-item">
									<div class="header-cart-item-img">
										<img src="images/item-cart-02.jpg" alt="IMG">
									</div>

									<div class="header-cart-item-txt">
										<a href="#" class="header-cart-item-name">
											Converse All Star Hi Black Canvas
										</a>

										<span class="header-cart-item-info">
											1 x $39.00
										</span>
									</div>
								</li>

								<li class="header-cart-item">
									<div class="header-cart-item-img">
										<img src="images/item-cart-03.jpg" alt="IMG">
									</div>

									<div class="header-cart-item-txt">
										<a href="#" class="header-cart-item-name">
											Nixon Porter Leather Watch In Tan
										</a>

										<span class="header-cart-item-info">
											1 x $17.00
										</span>
									</div>
								</li>
							</ul>

							<div class="header-cart-total">
								Total: $75.00
							</div>

							<div class="header-cart-buttons">
								<div class="header-cart-wrapbtn">
									
									<a href="cart.html" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										View Cart
									</a>
								</div>

								<div class="header-cart-wrapbtn">
								
									<a href="#" class="flex-c-m size1 bg1 bo-rad-20 hov1 s-text1 trans-0-4">
										Check Out
									</a>
								</div>
							</div>
						</div>
					</div> 
				</div>-->
			</div>
		</div>

		<!-- Header Mobile -->
		<div class="wrap_header_mobile"> 
    <!-- Logo moblie --> 
    <a href="index.php" class="logo-mobile"> <img src="images/icons/logo.png" alt="IMG-LOGO"> </a> 
    
    <!-- Button show menu -->
    <div class="btn-show-menu"> 
        
        
        
          <!-- Header Icon mobile -->
         
          <div class="btn-show-menu-mobile hamburger hamburger--squeeze"> <span class="hamburger-box"> <span class="hamburger-inner"></span> </span> </div>
        </div>
  </div>
      
      <!-- Menu Mobile -->
      <div class="wrap-side-menu" >
    <nav class="side-menu">
          <ul class="main-menu">
          <li class="item-menu-mobile"> <a href="index.php">Home</a>
         <li class="item-menu-mobile"> <a href="about.php">About Us</a> </li>
        <li class="item-menu-mobile"> <a href="product.php">Products</a> </li>
        <li class="item-menu-mobile"> <a href="https://www.google.com/search?q=Vanitha+Fireworks+Industries,+Unnamed+Road,+Senayapuram+Colony,+Sivakasi,+Tamil+Nadu+626123&ludocid=13506773781127384530#lrd=0x3b06cee4c3ed3e8f:0xbb71b33125a84dd2,1,,," target="_blank">Reviews</a> </li>
        <li class="item-menu-mobile"> <a href="safety_tips.php">Safety Tips</a> </li>
        <li class="item-menu-mobile"> <a href="contact.php">Contact</a> </li>
      </ul>
        </nav>
  </div>
	</header>

	<!-- Title Page -->
	<section class="bg-title-page p-t-40 p-b-50 flex-col-c-m banner_img">
    <div class="about_banner"></div>
		<!--<h2 class="l-text2 t-center">
			Contact
		</h2>-->
	</section>

	<!-- content page -->
	<section class="bgwhite p-t-50 p-b-60" style="padding-right:0px;">
		<div class="container">
			<div class="row">
			<div class="col-sm-12">
			   
				<div class="col-sm-6 float">
                <form class="leave-comment" id="form" method="post"  style="padding:10px;">
						<h4 class="m-text26 p-b-36">
							Send us your message
						</h4>
                        
                        <div id="msg"></div>
                        

						<div class="bo4 of-hidden size15 m-b-20">
							<input id="name" class="sizefull s-text7 p-l-22 p-r-22" type="text" name="name" placeholder="Name" pattern="[A-Z\sa-z]{3,20}" >
                           
						</div>
                        <div class="error_msg"></div>

						<div class="bo4 of-hidden size15 m-b-20">
							<input id="email" class="sizefull s-text7 p-l-22 p-r-22" type="email" id="email" name="email" placeholder="Your Email" >
                          	</div>

						<div class="bo4 of-hidden size15 m-b-20">
							<input id="number" class="sizefull s-text7 p-l-22 p-r-22" type="text" pattern="^\d{10}$" name="number" placeholder="Your Phone Number">
						</div>
                        
                        <div class="bo4 of-hidden size15 m-b-20">
							<input id="subject"  class="sizefull s-text7 p-l-22 p-r-22" type="text" name="subject" placeholder="Subject">
						</div>

						<textarea id="msg" class="dis-block s-text7 size20 bo4 p-l-22 p-r-22 p-t-13 m-b-20" name="msg" placeholder="Comments"></textarea>

						<div class="w-size25">
							<!-- Button -->
							<button type="submit" class="flex-c-m size2 bg1 bo-rad-23 hov1 m-text3 trans-0-4" id="submit">
								Submit
							</button>
						</div>
					</form>
				</div>
                 <div class="col-sm-6 float">
			        <div id="map-container-google-1" class="z-depth-1-half map-container" style="height: 500px; width:100%;">
  <iframe src="https://maps.google.com/maps?q=vanitha%20fireworks&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0"
    style="border:0;height:482px; width:100%; padding:10px;" allowfullscreen></iframe>
</div>  
			    </div>
			</div>				

				
			</div>
		</div>
	</section>

<!-- Footer -->
<footer class="col-sm-12 bg6 p-t-45 none_padding">


      <div class="container flex-w p-b-30">
    <div class="col-sm-3">
          <h4 class="s-text12 p-b-30"> GET IN TOUCH </h4>
          <div>
        <p class="s-text7 s-text8px  p-b-30"> <b>Any questions?</b><br /></p>
        <p class="s-text7 s-text8px  p-b-30"><i class="fa fa-map-marker" id="padding_right" aria-hidden="true"></i>3-AA, Maruthu Pandiar Mettu Street,</p>
        <p class="s-text7 s-text8px  p-b-30"><i class="fa fa-map-marker" id="padding_right" aria-hidden="true"></i>Sivakasi.</p>
        <p class="s-text7 s-text8px  p-b-30"><i class="fa fa fa-phone" id="padding_right" aria-hidden="true"></i>04562-274185 & 228185</p>
       <div class="flex-m p-t-30"> 
              <a href="https://www.facebook.com/Vanitha-Fireworks-Industries-111101420602779" target="_blank" class="fs-18 color1 p-r-20 fa fa-facebook"></a> 
              <a href="https://www.instagram.com/vanitha_fireworks/" target="_blank" class="fs-18 color1 p-r-20 fa fa-instagram"></a>
			  <!-- <a href="#" class="fs-18 color1 p-r-20 fa fa-pinterest-p"></a>
			  <a href="#" class="fs-18 color1 p-r-20 fa fa-snapchat-ghost"></a> -->
              <a href="https://www.youtube.com/channel/UCdJQWi7mKYoP7RTZNJHpLmw" target="_blank" class="fs-18 color1 p-r-20 fa fa-youtube-play"></a> 
        </div>
      </div>
        </div>
     <div class="col-sm-2">
                               
          <?php
                        //$id = $_GET['Product_Id'];
                        //$id = 1;
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `categories` ORDER BY `categories`.`Cat_Id` ASC";
                        $result = $conn->query($sql);
                        
                        ?>
                                <h4 class="s-text12 p-b-30"> Categories I </h4>
                                
                                <?php
                                
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            $total_count = $result->num_rows;
                            $total = round($total_count / 2);
                            $_POST['total'] = $total;
                            $cat_count = $_POST['total'];
                            //echo $cat_count;
                            while($row = $result->fetch_assoc()) 
                            {
                                //$counter ++;
                                //$divide = $counter % 2;
                                if($row['Cat_Id'] <= $total)
                                {

                                   ?> <ul>
                                <li class="p-t-4">
                                <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text7 s-text8px"> 
                                   <?php
                                echo "". $row["Cat_Name"]."";
                                ?> 
                                </a>
                               </li></ul>
                                <?php
                                }
                                else
                                
                                {
                                    
                                }
                                //echo "". $row["Cat_Name"]."";
                                
                            }
                           
                        } else {    
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>

        </div>
        <div class="col-sm-2">
                               
          <?php
                        $_GET['total'] = $cat_count;
                        $cate_gories = $_GET['total'] + 1;
                        //$id = 1;
                        //echo $cate_gories;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `categories` ORDER BY `categories`.`Cat_Id` ASC";
                        $result = $conn->query($sql);
                        
                        ?>
                                <h4 class="s-text12 p-b-30"> Categories II</h4>
                                
                                <?php
                                
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            $total_count = $result->num_rows;
                            $total = round($total_count / 2);
                            $_POST['total'] = $total;
                            //echo $total;
                            while($row = $result->fetch_assoc()) 
                            {
                                //$counter ++;
                                //$divide = $counter % 2;
                                if($row['Cat_Id'] >= $cate_gories)
                                {

                                   ?> <ul>
                                <li class="p-t-4">
                                <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text7 s-text8px"> 
                                   <?php
                                echo "". $row["Cat_Name"]."";
                                ?> 
                                </a>
                               </li></ul>
                                <?php
                                }
                                else
                                
                                {
                                    
                                }
                                //echo "". $row["Cat_Name"]."";
                                
                            }
                           
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>

        </div>
        
        
    
    <div class="col-sm-2">
          <h4 class="s-text12 p-b-30"> Quick Links </h4>
          <ul>
        <li class="p-b-9"> <a href="index.php" class="s-text7 s-text8px"> Home</a> </li>        
        <li class="p-b-9"> <a href="about.php" class="s-text7 s-text8px"> About Us</a> </li>
        <li class="p-b-9"> <a href="product.php" class="s-text7 s-text8px"> Product </a> </li>
        <li class="p-b-9"> <a href="safety_tips.php" class="s-text7 s-text8px"> Safety Tips </a> </li>
        <li class="p-b-9"> <a href="contact.php" class="s-text7 s-text8px"> Contact Us </a> </li>
      </ul>
        </div>
    <div class="col-sm-3 w-size8 p-t-30 p-l-15 p-r-15 respon3"> 
         
          <div><img src="images/bottom_logo.png" alt="logo" style="width: 100%;"></div>
        </div>
  </div>
      <div class="t-center none_padding">
        <div class="t-center s-text8 padding footer_b"> Copyright © 2019 All rights reserved. | This template is made by <a class="footer_b" href="#" target="_blank">Vanitha Fireworks Industries</a> 
        </div>
      </div>
    </footer>


	<!-- Back to top -->
	<div class="btn-back-to-top bg0-hov" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="fa fa-angle-double-up" aria-hidden="true"></i>
		</span>
	</div>

	<!-- Container Selection -->
	<div id="dropDownSelect1"></div>
	<div id="dropDownSelect2"></div>



<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/bootstrap/js/popper.js"></script>
	<script type="text/javascript" src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/select2/select2.min.js"></script>
	<script type="text/javascript">
		$(".selection-1").select2({
			minimumResultsForSearch: 20,
			dropdownParent: $('#dropDownSelect1')
		});

		$(".selection-2").select2({
			minimumResultsForSearch: 20,
			dropdownParent: $('#dropDownSelect2')
		});
	</script>
<!--===============================================================================================-->
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAKFWBqlKAGCeS1rMVoaNlwyayu0e0YRes"></script>
	<script src="js/map-custom.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
    <script>
    $(document).ready(function(){
        $('form').on('submit', function (e) {
           
            //alert("hi");

          e.preventDefault();
       
          $.ajax({
            type: 'post',
            url: 'contact_details.php',
            data: $('form').serialize(),
            success: function (html) {
                $('form').trigger('reset');
               // $('#msg').trigger('reset');
               
              //alert(html);
               $('#msg').html(html);
              
            }
          });
          
          var form = document.getElementById("form").value;
          

        });
    })
    
    </script>
    
    

</body>
</html>
