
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
    <link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="vendor/lightbox2/css/lightbox.min.css">
    <!--===============================================================================================-->
    <link rel="stylesheet" type="text/css" href="css/util.css">
    <link rel="stylesheet" type="text/css" href="css/main.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!--===============================================================================================-->

    <link rel="stylesheet" type="text/css" href="css/cmninoxmaster.css">
    <link rel="stylesheet" type="text/css" href="css/UserStyleSheet.css">
    
   

    <!--  popup start -->

    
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
<!-- Banner carousel start here -->
<div class="slider-area banner_img">
<div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
  
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/BANNER1.gif" class="d-block w-100" alt="...">
   <!--   <div class="ri col-sm-12 col-md-12 col-lg-12">
        <img class="col-sm-12 col-lg-10 col-md-12 animated fadeInUp" style="animation-delay: 2s;"  alt="" src="images/vanitha.png">
        <img class="col-sm-12 col-lg-12 col-md-12 animated fadeInDown" style="animation-delay: 1s;" alt="" src="images/iso.png">
        <img class="col-sm-12 col-lg-5 col-md-10 animated zoomIn"  style="animation-delay: 3s;" alt="" src="images/no1.png">
        </div> -->
    </div>
    
      <div class="carousel-item">
      <img src="images/BANNER2.gif" class="d-block w-100" alt="...">
      </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>
</div>


<!-- Banner carousel end here -->




    
 <!--carousel start-->
    <section class="newproduct bgwhite" style="background-color:#f5f5f5;">
      <div class="container categoreies">
   <!-- <div class="sec-title p-b-60">
          <h3 class="m-text5 t-center"> Featured Products </h3>
        </div>-->
    
    <!-- Slide2 -->
      <div class="wrap-slick2">
          <div class="slick2">
          
          	<?php
                        
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `product` where categories = 21";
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
                                <div class="item-slick2 p-l-15 p-r-15"> 
    							<!-- Block2 -->
    							<div class="block2">
                                <div class="block2-img wrap-pic-w of-hidden pos-relative">
                                <?php
                                if($row['categories'] == 21)
                                {
                                   ?> 
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>'>
                                <img src='<?php echo "". $row['Product_Image']."" ?>' style="background-color: white; background-image: url('img/img_bg.png'); background-repeat: no-repeat; background-size: 100%;" alt="IMG-PRODUCT">
                                <img src='images/product/new.png' style="position: absolute;top: 0;left: 0;">
                                </a>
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
                                else
                                {
                                    ?>
                                    
                                    <?php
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

	


<!-- container start -->
<div class="container">

 <div class="row p-b-50 p-t-10">
 	<?php
                        
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `categories` ORDER BY `Cat_Id` ASC";
                        //echo $sql;
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            
                                    ?>
                                    
      <div class="col-sm-4 p-3 hov-img-zoom">
        <a href='productlist.php?Product_Id=1'><img src="images/f-images/d_skyshot.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=2'><img src="images/f-images/d_colorflash.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=3'><img src="images/f-images/d_cracklings.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3  hov-img-zoom">
        <a href='productlist.php?Product_Id=9'><img src="images/f-images/d_skyshots.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=7'><img src="images/f-images/d_colorfountainmini.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=8'><img src="images/f-images/d_colorfountain.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=15'><img src="images/f-images/d_floerpots.png" class="d_img"></a>
      </div>
      <div class="col-sm-8 p-3  hov-img-zoom">
        <a href='productlist.php?Product_Id=5'><img src="images/f-images/d_handlighter.png" class="d_img"></a>
      </div>
     
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=18'><img src="images/f-images/d_vseries.png" class="d_img"></a>
      </div>
      
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=19'><img src="images/f-images/d_masterseries.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3  hov-img-zoom">
        <a href='productlist.php?Product_Id=14'><img src="images/f-images/d_spinners.png" class="d_img"></a>
      </div>
      
      <div class="col-sm-8 p-3  hov-img-zoom">
        <a href='productlist.php?Product_Id=1'><img src="images/f-images/d_banner1.jpg" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=6'><img src="images/f-images/d_specra.png" class="d_img"></a>
      </div>
     
      
       <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=17'><img src="images/f-images/d_bijili.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3  hov-img-zoom">
        <a href='productlist.php?Product_Id=16'><img src="images/f-images/d_rocket.png" class="d_img"></a>
      </div>
      <div class="col-sm-4 p-3 hov-img-zoom">
         <a href='productlist.php?Product_Id=21'><img src="images/f-images/d_newproducts.png" class="d_img"></a>
      </div>
                                    
                                    <?php
                                    while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                //$categories = $row['categories'];
                                //echo $categories;
                                //echo $counter;
                               
                                 
                                   if($row['Cat_Id'] != "")
                                {
                                  
                                    //echo "". $row["Cat_Name"]."";
                              
                                }
                                else
                                {
                                    
                                    //echo '<script>window.location.href = "http://localhost/Vanitha/index.php";</script>';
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

</div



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
<div class="btn-back-to-top bg0-hov" id="myBtn"> <span class="symbol-btn-back-to-top"> <i class="fa fa-angle-double-up" aria-hidden="true"></i> </span> </div>

<!-- Container Selection1 -->
<div id="dropDownSelect1"></div>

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
	</script> 
<!--===============================================================================================--> 
<script type="text/javascript" src="vendor/slick/slick.min.js"></script> 
<script type="text/javascript" src="js/slick-custom.js"></script> 
<!--===============================================================================================--> 
<script type="text/javascript" src="vendor/countdowntime/countdowntime.js"></script> 
<!--===============================================================================================--> 
<script type="text/javascript" src="vendor/lightbox2/js/lightbox.min.js"></script> 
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
	</script> 

<!--===============================================================================================--> 
<script src="js/main.js"></script> 
<!-- Start of  Zendesk Widget script --> 

<!-- End of  Zendesk Widget script -->

</body>
</html>
