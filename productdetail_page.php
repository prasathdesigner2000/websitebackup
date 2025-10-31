<?php

include 'db_connection.php';
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<title>Vanitha Fireworks | Product Detail</title>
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
    <link href="src/jquery.exzoom.css" rel="stylesheet" type="text/css"/>
<!--===============================================================================================-->

<style>

</style>
<script type="text/javascript">
<!--
if (screen.width <= 812) {

$('.exzoom_preview').css({"display":"none"});
$('.exzoom_zoom').css({"display":"none"});
}
//-->
</script>
<script language=javascript>
<!--
window.onorientationchange = function() { 
        var orientation = window.orientation; 
            switch(orientation) { 
                case 0:
                case 90:
                case -90: window.location.reload(); 
                break; } 
    };
-->
</script>

</head>
<body >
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
    <!-- <div class="topbar">
          <div class="topbar-social"> <a href="#" class="topbar-social-item fa fa-facebook"></a> 
       <a href="#" class="topbar-social-item fa fa-instagram"></a>
					<a href="#" class="topbar-social-item fa fa-pinterest-p"></a>
					<a href="#" class="topbar-social-item fa fa-snapchat-ghost"></a>
        <a href="#" class="topbar-social-item fa fa-youtube-play"></a> </div>
          <span class="topbar-child1"> Innovative Fireworks </span>
          <div class="topbar-child2"> <span class="topbar-email"> Phone : 8940300000, 8940355555 | <a href="mailto:info@vanithafireworks.com">info@vanithafireworks.com </a> </span> </div>
        </div>--> 
    <div class="wrap_header"> 
          <!-- Logo --> 
          <a href="index.php" class="logo"> <img src="images/icons/logo.png" alt="IMG-LOGO" /> </a> 
          
          <!-- Menu -->
          <div class="wrap_menu">
        <nav class="menu">
              <ul class="main_menu" style="margin-left:160px;">
            <li class="sale-noti"> <a href="index.php" >Home</a> </li>
            <li> <a href="about.php">About Us</a> </li>
            <li> <a href="product.php">Products</a> 
                  <!--<ul class="sub_menu">
									<li><a href="index.php">Productpage V1</a></li>
									<li><a href="home-02.html">Productpage V2</a></li>
									<li><a href="home-03.html">Productpage V3</a></li>
								</ul> --> 
                </li>
            <li> <a href="https://www.google.com/search?q=Vanitha+Fireworks+Industries,+Unnamed+Road,+Senayapuram+Colony,+Sivakasi,+Tamil+Nadu+626123&ludocid=13506773781127384530#lrd=0x3b06cee4c3ed3e8f:0xbb71b33125a84dd2,1,,," target="_blank">Reviews</a> </li>
            <li> <a href="safety_tips.php">Safety Tips</a> </li>
            <li> <a href="contact.php">Contact</a> </li>
          </ul>
            </nav>
      </div>
          
         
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

	<!-- breadcrumb -->
	
<div class="main_content">
<div class="container">
<div class="row">

<div class="exzoom p-t-50 col-sm-4" id="exzoom">
  <!-- Images -->
  <div class="exzoom_img_box">
    <ul class='exzoom_img_ul'>
     <?php
                        $id = $_GET['Product_Id'];
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `product` where Product_Id = ".$id."";
                        //echo $sql;
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                //echo $counter;
                                ?>
                                <?php
                                if($row["Product_Id"] == $id)
                                {
                                    $_POST['cate_gories'] = $row['categories'];
                                    $cate_gories = $_POST['cate_gories'];
                                   ?> 
                                   <li><img src='<?php echo "". $row["Product_image_big"]."" ?>'/> </li>
                                   <li><img src='<?php echo "". $row["Product_inner"]."" ?>'/> </li>
                                   </div>
                                   <div class="exzoom_nav"></div>
                                  
                                </div>
                                <div class="col-sm-8 p-t-50 padding-left">
                                <h4 class="product-detail-name m-text16 p-b-13 padding-left" style="font-weight: bold;">
                					<?php echo "". $row["Product Name"]."" ?>
                				</h4>
                
                			
                                <div class="p-t-10"> 
                                <h6 class="product-detail-name col-sm-2 col-md-3 col-lg-2 p-b-13 padding-left" style="float: left;color: #afadad; font-weight: bold;">Function:</h6>
                                <div class="product-detail-name col-sm-10 col-md-9 col-lg-10  p-b-13 padding-left" style="float: left;">
                                <ul class="des_text">
                                <li><?php echo "". $row["Function"]."" ?></li>
                                </ul>
                                </div>
                                </div>
                                
                                <div class="p-t-10"> 
                                <h6 class="product-detail-name col-sm-2 col-md-3 col-lg-2 p-b-13 padding-left" style="float: left;color: #afadad; font-weight: bold;">Box:</h6>
                                <div class="product-detail-name col-sm-10 col-md-9 col-lg-10  p-b-13 padding-left" style="float: left;">
                                <ul class="des_text">
                                <li><?php echo "". $row["Per"]."" ?></li>
                                </ul>
                                </div>
                                </div>
                                
                                 <div class="p-t-10"> 
                                <h6 class="product-detail-name col-sm-2 col-md-3 col-lg-2 p-b-13 padding-left" style="float: left;color: #afadad; font-weight: bold;">Carton:</h6>
                                <div class="product-detail-name col-sm-10 col-md-9 col-lg-10  p-b-13 padding-left" style="float: left;">
                                <ul class="des_text">
                                <li><?php echo "". $row["C/S Qty"]."" ?></li>
                                </ul>
                                </div>
                                </div>
                                
                              <!--  <div class="p-t-10"> 
                                <h6 class="product-detail-name col-sm-2 col-md-3 col-lg-2  p-b-13 padding-left" style="float: left;color: #afadad; font-weight: bold;">Product Description:</h6>
                                <div class="product-detail-name col-sm-10 col-md-9  col-lg-10 p-b-13 padding-left" style="float: left;">
                                <p class="des_text">Stay connected to the world and get fit in style with the Apple Watch Series 4. Strap on the stylish Apple Watch and listen to music, view photos and messages, track your fitness levels and more. Featuring a stylish design, this Apple watch is your ideal partner when it comes to work or workouts.</p>
                                </div>
                                </div>
                                -->
                                <div class="p-t-10"> 
                                <h6 class="product-detail-name col-sm-2 col-md-3 col-lg-2  p-b-13 padding-left" style="float: left;color: #afadad; font-weight: bold;">Watch Video:</h6>
                                <?php 
                                
                                if($row["Video"] == "")
                                {
                                    ?>
                                    <a class="product-detail-name col-sm-10 col-md-9 col-lg-10  p-b-13 padding-left des_text" style="float: left;" href="https://www.youtube.com/channel/UCdJQWi7mKYoP7RTZNJHpLmw/videos" target="_blank">
                                <span><i class="fa fa-youtube-play" style="font-size:px;color:red"></i></span><span style="font-weight: bold;"> &nbsp;Click Here !</span>
                                </a>
                                    <?php
                                }
                                else
                                {
                                    ?>
                                    <a class="product-detail-name col-sm-10 col-md-9 col-lg-10  p-b-13 padding-left des_text" style="float: left;" href="https://www.youtube.com/embed/<?php echo "".$row["Video"]."" ?>" target="_blank">
                                <span><i class="fa fa-youtube-play" style="font-size:px;color:red"></i></span><span style="font-weight: bold;"> &nbsp;Click Here !</span>
                                </a>
                                    <?php
                                }
                                 ?>
                                </div>

                                </div>
                                    <?php
                                //echo "". $row["Cat_Name"]."";
                                
                                }
                                else
                                {
                                   echo "0 results";
                                }
                                //echo "". $row["Cat_Name"]."";
                                ?>
                            
                            </ul>
                            <?php
                            }
                            
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>

  
</div>
</div>

 <!--carousel start-->
    <section class="newproduct bgwhite p-b-50 p-t-50">
    
    
      <div class="container">
      <h4 class="p-b-50" style="font-weight: bold;">Related Products</h4>
   <!-- <div class="sec-title p-b-60">
          <h3 class="m-text5 t-center"> Featured Products </h3>
        </div>-->
    
    <!-- Slide2 -->
      <div class="wrap-slick2">
          <div class="slick2">
          
          	<?php
                        $_GET['related'] = $cate_gories;
                        $id = $_GET['Product_Id'];
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `product` where categories = ".$_GET['related']."";
                        //echo $sql;
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                //$categories = $row['categories'];
                                //echo $categories;
                                //echo $counter;
                                ?>
                                
                                <?php
                                if($row['categories'] == $cate_gories)
                                {
                                    
                                    if($row['Product_Id'] == $id)
                                    {
                                       // echo "".$row['Product_Id']."";
                                    
                                   ?>
                                   <div class="item-slick2 p-l-15 p-r-15" style="display: none;"> 
    							<!-- Block2 -->
    							<div class="block2">
                                <div class="block2-img wrap-pic-w of-hidden pos-relative "> 
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>'><img src='<?php echo "". $row['Product_Image']."" ?>' style="background-color: white;background-image: url('img/img_bg.png'); display: none;" alt="IMG-PRODUCT"></a>
                                </div>
                                <div class="block2-txt p-t-20">
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>' class="block2-name dis-block s-text3 p-b-5" style="display: none;">
                                <?php
                                    echo "". $row["Product Name"]."";
                                ?> 
                                </a>
                                </div>
          	                    </div>
	                            </div>
                      
                   
                                <?php
                                    
                                    }
                                    else
                                    {
                                    
                                   ?>
                                   <div class="item-slick2 p-l-15 p-r-15"> 
    							<!-- Block2 -->
    							<div class="block2">
                                <div class="block2-img wrap-pic-w of-hidden pos-relative "> 
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>'><img src='<?php echo "". $row['Product_Image']."" ?>' style="background-color: white;background-image: url('img/img_bg.png');" alt="IMG-PRODUCT"></a>
                                </div>
                                <div class="block2-txt p-t-20">
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>' class="block2-name dis-block s-text3 p-b-5">
                                <?php
                                    echo "". $row["Product Name"]."";
                                ?> 
                                </a>
                                </div>
          	                    </div>
	                            </div>
                      
                   
                                <?php
                                    
                                    }
                                }
                                else
                                {
                                    
                                    echo "0 results";
                                    //echo '<script>window.location.href = "http://localhost/Vanitha/index.php";</script>';
                                }
                                //echo "". $row["Cat_Name"]."";
                                ?>
                            
                            <?php
                            }
                            
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>
          
      
        
      </div>
        </div>
  </div>
    </section>
    <!--carousel end-->
</div>
	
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
	<script type="text/javascript" src="vendor/slick/slick.min.js"></script>
	<script type="text/javascript" src="js/slick-custom.js"></script>
<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/sweetalert/sweetalert.min.js"></script>
	<script type="text/javascript">
		$('.block2-btn-addcart').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.block2-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to cart !", "success");
			});
		});

		$('.block2-btn-addwishlist').each(function(){
			var nameProduct = $(this).parent().parent().parent().find('.block2-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");
			});
		});

		$('.btn-addcart-product-detail').each(function(){
			var nameProduct = $('.product-detail-name').html();
			$(this).on('click', function(){
				swal(nameProduct, "is added to wishlist !", "success");
			});
		});
	</script>

<!--===============================================================================================-->
	<script src="js/main.js"></script>
    <script src="src/jquery.exzoom.js"></script>
    <script>
    $(function(){

  $("#exzoom").exzoom({
    // options here
    "autoPlay":false

  });

});
    </script>

</body>
</html>
