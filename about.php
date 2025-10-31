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
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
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
<body class="animsition">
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

							<li class="sale-noti">
								<a href="about.php">About Us</a>
							</li>

							<li>
								<a href="product.php">Products</a>
                                <!--<ul class="sub_menu">
									<li><a href="index.php">Productpage V1</a></li>
									<li><a href="home-02.html">Productpage V2</a></li>
									<li><a href="home-03.html">Productpage V3</a></li>
								</ul> -->
							</li>

							<li>
								<a href="https://www.google.com/search?q=Vanitha+Fireworks+Industries,+Unnamed+Road,+Senayapuram+Colony,+Sivakasi,+Tamil+Nadu+626123&ludocid=13506773781127384530#lrd=0x3b06cee4c3ed3e8f:0xbb71b33125a84dd2,1,,," target="_blank">Reviews</a>
							</li>

							<li>
								<a href="safety_tips.php">Safety Tips</a>
							</li>

						

							<li>
								<a href="contact.php">Contact</a>
							</li>
						</ul>
					</nav>
				</div>

				<!-- Header Icon -->
			
			</div>
		</div>

		<!-- Header Mobile -->
		<div class="wrap_header_mobile"> 
    <!-- Logo moblie --> 
    <a href="index.php" class="logo-mobile"> <img src="images/icons/logo.png" alt="IMG-LOGO"> </a> 
    
    <!-- Button show menu -->
    <div class="btn-show-menu"> 
      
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
	<section class=" p-b-40 flex-col-c-m banner_img">
     <div >
    <img src="images/heading-pages-06.jpg" class="d-block w-100" alt="banner" />
    </div>
		<!--<h2 class="l-text2 t-center">
			PRODUCT
            		</h2>
		<p class="m-text13 t-center">
			New Arrivals 2019
		</p>-->
	</section>
	<!-- content page -->
	<div class="p-t-66">
		<div class="container">
			<div class="row">
				<div class="col-md-4 p-b-30" style="margin-top:1em;">
					<div class="hov-img-zoom">
						<img src="images/banner-14.jpg" alt="IMG-ABOUT">
					</div>
				</div>

				<div class="col-md-8 p-b-30">
					<h3 class="m-text26 p-t-15 p-b-16">
						Our Profile
					</h3>

					<p class="p-b-28">
						<p>Here’s presenting to you, the unique collection of fireworks from Vanitha: A true combination of state-of-the-art technology and creativity makes every product of ours a spot-on masterpiece. At Vanitha, fireworks are more than just an age-old pastime or a ritual activity. We believe that there’s something truly magical about watching the night sky explode in colours and sparks and sounds that get really deep in the human soul. 
                        Fireworks are your lifetime companion in all joyful movements and when you go for Vanitha, you will undoubtedly feel proud of your selection.</p><br>

<p>Right from our inception in the year 1952, we have been the pioneers of innovation and excellence in the fireworks industry. Over the years, with a well-grounded inspiration from tradition, we have developed a myriad of modern, path-breaking, and cutting-edge products. When it comes to Fireworks in India, we are proud to say that we are a giant leap ahead in terms of quality, reliability, and novelty. It is what we strongly stand for. This is largely because we put you, our beloved customers’ satisfaction at the heart of everything we do. With our firm commitment to producing the best of quality at an affordable price through technology upgrades, value additions and a deep concern for customer experience, our company is justifiably emerging as 
the No. 1 Choice for fireworks amongst the people of India.</p><br>

<p> We have been able to delight and garner the likes of several millions of our customers through our dedicated team who have shown nothing but pure brilliance in adapting to ever-changing processes. Currently, the Vanitha family is 1000+ people big. With each passing day, we, as a team,
 strive to put our hearts and souls into constantly innovating and coming up with smarter solutions to offer a cleaner and healthier tomorrow.</p>
 <br><p>The company has a wide marketing network with its dealers and retail outlets spread across the country. To every customer out there, we hope you step in and choose to become an integral part of our ever-expanding Vanitha family. We’re beyond excited to welcome you in on this journey towards excellence.</p>
					</p><br>

					<div class="bo13 p-l-29 m-l-9 p-b-10">
						<p class="p-b-11">
							Innovative Fireworks
						</p>

						<span class="s-text7">
							K. Sasibalan - CEO
						</span>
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
        <div class="t-center s-text8 padding footer_b"> Copyright Â© 2019 All rights reserved. | This template is made by <a class="footer_b" href="#" target="_blank">Vanitha Fireworks Industries</a> 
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
	<script src="js/main.js"></script>

</body>
</html>
