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
	<link rel="stylesheet" type="text/css" href="vendor/noui/nouislider.min.css">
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

							<li>
								<a href="about.php">About Us</a>
							</li>
                            
                            <li  class="sale-noti">
								<a href="product.php">Products</a>
                               <!-- <ul class="sub_menu">
									<li><a href="index.php">Productpage V1</a></li>
									<li><a href="home-02.html">Productpage V2</a></li>
									<li><a href="home-03.html">Productpage V3</a></li>
								</ul>-->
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
          <li class="item-menu-mobile"> <a href="index.php">Home</a></li>
         <li class="item-menu-mobile"> <a href="about.php">About Us</a> </li>
        <li class="item-menu-mobile"> <a href="product.php">Products</a> </li>
        <li class="item-menu-mobile">
                        <?php
                        $id = $_GET['Product_Id'];
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `categories` ORDER BY `categories`.`Cat_Id` ASC";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                
                                if($counter == $id)
                                {
                                   ?>
                                   <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text13 sm-text-over1"> 
                                   <?php
                                echo "". $row["Cat_Name"]."<br />";
                                //echo "</br>";
                                ?> 
                                </a>
                                <?php
                                }
                                else
                                {
                                    ?>
                                    <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text13"> 
                                    <?php echo "". $row["Cat_Name"].""; ?>
                                    </a><br/>
                                    <?php
                                }
                                //echo "". $row["Cat_Name"]."";
                               
                            }
                            
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>

							</li>
        <li class="item-menu-mobile"> <a href="https://www.google.com/search?q=Vanitha+Fireworks+Industries,+Unnamed+Road,+Senayapuram+Colony,+Sivakasi,+Tamil+Nadu+626123&ludocid=13506773781127384530#lrd=0x3b06cee4c3ed3e8f:0xbb71b33125a84dd2,1,,," target="_blank">Reviews</a> </li>
        <li class="item-menu-mobile"> <a href="safety_tips.php">Safety Tips</a> </li>
        <li class="item-menu-mobile"> <a href="contact.php">Contact</a> </li>
      </ul>
        </nav>
  </div>
	</header>
    
    

	<!-- Title Page -->
    <div class="main_content">
	<section class="p-b-40 flex-col-c-m banner_img">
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


	<!-- Content page -->
	<section class="banner_img">
		<div class="container p-t-50">
			<div class="row">
				<div class="col-sm-3 col-md-4 col-lg-2 p-b-50 categoreies_list">
					<div class="leftbar p-r-20 p-r-0-sm">
						<!--  -->
						<h4 class="m-text14 p-b-7">
							Categories
						</h4>
                        
                        <?php
                        $id = $_GET['Product_Id'];
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `categories` ORDER BY `categories`.`Cat_Id` ASC";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                //echo $counter;
                                ?>
                                <ul>
                                <li class="p-t-4">
                                <?php
                                if($counter == $id)
                                {
                                   ?> <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text13 sm-text-over"> 
                                   <?php
                                echo "". $row["Cat_Name"]."";
                                ?> 
                                </a>
                                <?php
                                }
                                else
                                {
                                    ?>
                                    <a href='productlist.php?Product_Id=<?php echo "". $row['Cat_Id']."" ?>' class="s-text13"> 
                                    <?php echo "". $row["Cat_Name"].""; ?>
                                    </a>
                                    <?php
                                }
                                //echo "". $row["Cat_Name"]."";
                                ?>
                                
							</li>
                            </ul>
                            <?php
                            }
                            
                        } else {
                            echo "0 results";
                        }
                        $conn->close();
                        //echo "Connected successfully";
                        ?>

						

						<!-- 
						<h4 class="m-text14 p-b-32">
							Filters
						</h4> -->

						<!--<div class="filter-price p-t-22 p-b-50 bo3">
							<div class="m-text15 p-b-17">
								Price
							</div>

							<div class="wra-filter-bar">
								<div id="filter-bar"></div>
							</div>

							<div class="flex-sb-m flex-w p-t-16">
								<div class="w-size11">
									
									<button class="flex-c-m size4 bg7 bo-rad-15 hov1 s-text14 trans-0-4">
										Filter
									</button>
								</div>

								<div class="s-text3 p-t-10 p-b-10">
									Range: $<span id="value-lower">610</span> - $<span id="value-upper">980</span>
								</div>
							</div>
						</div> -->

						<!--<div class="filter-color p-t-22 p-b-50 bo3">
							<div class="m-text15 p-b-12">
								Color
							</div>

							<ul class="flex-w">
								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter1" type="checkbox" name="color-filter1">
									<label class="color-filter color-filter1" for="color-filter1"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter2" type="checkbox" name="color-filter2">
									<label class="color-filter color-filter2" for="color-filter2"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter3" type="checkbox" name="color-filter3">
									<label class="color-filter color-filter3" for="color-filter3"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter4" type="checkbox" name="color-filter4">
									<label class="color-filter color-filter4" for="color-filter4"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter5" type="checkbox" name="color-filter5">
									<label class="color-filter color-filter5" for="color-filter5"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter6" type="checkbox" name="color-filter6">
									<label class="color-filter color-filter6" for="color-filter6"></label>
								</li>

								<li class="m-r-10">
									<input class="checkbox-color-filter" id="color-filter7" type="checkbox" name="color-filter7">
									<label class="color-filter color-filter7" for="color-filter7"></label>
								</li>
							</ul>
						</div> -->

						<!--<div class="search-product pos-relative bo4 of-hidden">
							<input class="s-text7 size6 p-l-23 p-r-50" type="text" name="search-product" placeholder="Search Products...">

							<button class="flex-c-m size5 ab-r-m color2 color0-hov trans-0-4">
								<i class="fs-12 fa fa-search" aria-hidden="true"></i>
							</button>
						</div> -->
					</div>
				</div>

				<div class="col-sm-9 col-md-8 col-lg-10 p-b-50">
					<!-- 
					<div class="flex-sb-m flex-w p-b-35">
						<div class="flex-w">
							<div class="rs2-select2 bo4 of-hidden w-size12 m-t-5 m-b-5 m-r-10">
								<select class="selection-2" name="sorting">
									<option>Default Sorting</option>
									<option>Popularity</option>
									<option>Price: low to high</option>
									<option>Price: high to low</option>
								</select>
							</div>

							<div class="rs2-select2 bo4 of-hidden w-size12 m-t-5 m-b-5 m-r-10">
								<select class="selection-2" name="sorting">
									<option>Price</option>
									<option>$0.00 - $50.00</option>
									<option>$50.00 - $100.00</option>
									<option>$100.00 - $150.00</option>
									<option>$150.00 - $200.00</option>
									<option>$200.00+</option>

								</select>
							</div>
						</div>

						<span class="s-text8 p-t-5 p-b-5">
							Showing 1–12 of 16 results
						</span>
					</div> -->

					<!-- Product -->
                    
                    
					<div class="row">
                    	
                    	<?php
                        $id = $_GET['Product_Id'];
                        //$id = 6;
                        //echo $id;
                        // Create connection
                        $conn = new mysqli($dbhost, $dbuser, $dbpass , $db);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        $sql = "SELECT * FROM `product` where categories = '".$id."'";
                        //echo $sql;
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            // output data of each row
                            $counter = 0;
                            while($row = $result->fetch_assoc()) 
                            {
                                $counter ++;
                                //echo $counter;
                                //$categories = $row['categories'];
                                //echo $categories;
                                //echo $counter;
                                ?>
                                <?php
                                if($row['categories'] == $id)
                                {
                                   ?> 
                                <div class="col-sm-12 col-md-6 col-lg-4 p-b-50">
    							<!-- Block2 -->
    							<div class="block2">
                                <div class="block2-img wrap-pic-w of-hidden pos-relative">
                                
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id']."" ?>'><img src='<?php echo "". $row['Product_Image']."" ?>' alt="IMG-PRODUCT"></a>
                                </div>
                                <div class="block2-txt p-t-20">
                                <a href='productdetail_page.php?Product_Id=<?php echo "". $row['Product_Id'].""  ?>' class="block2-name dis-block s-text3 p-b-5">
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
                            
                        } 
                        else 
                        {
                            echo "0 results";
                        }
                            $conn->close();
                        //echo "Connected successfully";
                        ?>
						
			</div>
            
              
                  

					<!-- Pagination -->
					
				</div>
			</div>
		</div>
	</section>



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
	<script type="text/javascript" src="vendor/daterangepicker/moment.min.js"></script>
	<script type="text/javascript" src="vendor/daterangepicker/daterangepicker.js"></script>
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
	</script>

<!--===============================================================================================-->
	<script type="text/javascript" src="vendor/noui/nouislider.min.js"></script>
	<script type="text/javascript">
		/*[ No ui ]
	    ===========================================================*/
	    var filterBar = document.getElementById('filter-bar');

	    noUiSlider.create(filterBar, {
	        start: [ 50, 200 ],
	        connect: true,
	        range: {
	            'min': 50,
	            'max': 200
	        }
	    });

	    var skipValues = [
	    document.getElementById('value-lower'),
	    document.getElementById('value-upper')
	    ];

	    filterBar.noUiSlider.on('update', function( values, handle ) {
	        skipValues[handle].innerHTML = Math.round(values[handle]) ;
	    });
	</script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>

</body>
</html>

