<?php include("common/top.php")?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("common/head.php");?>
</head>
<body>
    <?php include("common/header.php");?>

<!-- banner section start -->

<div class="banner">
    <div class="container">
        <div class="row">
            <div  class="">
                <div class="col-lg-4">
                    <img src="assets/images/shape-7.png"  alt="" class="ps-5" width="30%">
                    <img src="assets/images/shape-8.png"  alt=""  style="margin:50px 0px 0px 130px;"  width="15%">
                </div>
                <div class="col-lg-4">
                    <strong class=" pb-3 pt-5 ps-4 text-center" style="font-size:30px;">Wedding Decorations</strong>
                        <p class="text-decoration-none text-center">
                            <a href="index.php" class="fs-4 text-black text-decoration-none">Home</a> / 
                            <a href="decoration.php" class="fs-4  text-decoration-none">Wedding decoration</a>
                        </p>
                </div>
                <div class="col-lg-4">
                    <img src="assets/images/shape-7.png"  alt="" class="ps-3" width="25%">

                    <img src="assets/images/shape-8.png"  alt="" style="margin:50px 0px 20px 120px;" width="15%">
                    
                </div>
            </div>
        </div>
    </div>
</div>



<!-- baneer section end -->

 
<!--  -->

<div class="pb-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="text-center">
                <p style="font-size:15px; padding:40px 350px 10px 350px; color:#016296;">Your requirement will be shared with our registeed wedding planners for them to quote the price. We will share you the best and the lowest quote from multiple wedding planers from your city</p>
                <strong style="font-size:33px;">Mantap Decorations</strong>
            </div>

            <div class="col-lg-6" >
                <div class="input-group"  style=" margin:70px 50px 0px 150px; padding:0px 370px 0px 0px;" >
                    <input type="text" class="form-control fs-5" placeholder="Search Product" aria-label="Search" style="padding:20px; background-color:#ECF0F2;">
                    <button class="btn btn-primary px-4" type="button"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="dropup" style="margin:70px 0px 0px 300px ;">
                    <button type="button" class="fs-5 p-3 btn btn-light  dropdown-toggle" data-bs-toggle="dropdown">
                        Select Wedding Categories
                    </button>
                    <ul class="dropdown-menu fs-3 my-dropdown" >
                        <li><a class="dropdown-item " href="#">mantap decoration</a></li>
                        <li><a class="dropdown-item" href="#">Reception Decoration</a></li>
                        <li><a class="dropdown-item" href="#">Chapra for home</a></li>
                        <li><a class="dropdown-item" href="#">Entrance decoration</a></li>
                        <li><a class="dropdown-item" href="#">Menendi Decoration</a></li>
                        <li><a class="dropdown-item" href="#">Wedding Phot Boooth</a></li>
                        <li><a class="dropdown-item" href="#">Walk path Decoration </a></li>
                        <li><a class="dropdown-item" href="#">Entrance Name Board </a></li>
                        <li><a class="dropdown-item" href="#">Door Decoration </a></li>
                        <li><a class="dropdown-item" href="#">Sangeet Decoration</a></li>
                        <li><a class="dropdown-item" href="#">Anchor / Emcee</a></li>
                        <li><a class="dropdown-item" href="#">Dj and Dj Machine</a></li>
                        <li><a class="dropdown-item" href="#">Fabrication Essentials</a></li>
                        <li><a class="dropdown-item" href="#">Dj and Dj Machine</a></li>
                        <li><a class="dropdown-item" href="#">Fabrication Essentials</a></li>
                        <li><a class="dropdown-item" href="#">Generator</a></li>
                        <li><a class="dropdown-item" href="#">Lights Essentials</a></li>
                        <li><a class="dropdown-item" href="#">live Broadcasting</a></li>
                        <li><a class="dropdown-item" href="#">Man Power</a></li>
                        <li><a class="dropdown-item" href="#">Entertainments</a></li>
                        <li><a class="dropdown-item" href="#">LED Walss</a></li>
                        <li><a class="dropdown-item" href="#">Tent House Essentials</a></li>
                        <li><a class="dropdown-item" href="#">Projector</a></li>
                        <li><a class="dropdown-item" href="#">Sound System and Microphone</a></li>
                        <li><a class="dropdown-item" href="#">TV</a></li>

                    
                    </ul>
                </div>
            </div>


            <!-- mantap decoration option -->

        
        </div>
    </div>
</div>
<!--  -->



<div class="container">
    <div class="row">
        <?php

        $sql ="SELECT p.product_id, p.product_name, p.product_img,p.description,p.product_price,c.category_name,c.category_id FROM product_table p
          INNER JOIN  category_table c ON p.category_id = c.category_id";
            
    
        // $sql="SELECT* from product_table";
        $result=$conn->query($sql);
        foreach($result as $row){
            ?>

                <div class="col-lg-4 p-4 ">
                    <div class="text-center shadow-lg h-100">
                        <a href="products.php?product_id=<?=$row['product_id']?>">
 
                            <img src="assets/images/<?=$row['product_img']?>" alt="" class="bounce-on-load mantapimage zoom-hover p-4" width="100%" height=300px>                    
                        </a>
                        <div class="text-left ps-4 py-2 d-flex"><h3>Category:</h3> <h2><?=$row['category_name']?></h2></div>
                        <div class="text-left ps-4 pb-2  fs-3" style="color:#2A6296;"><strong> <?=$row['product_name']?></strong> </div>
                        <div class="text-left ps-4 pb-4 fs-4 text-success">₹ <?=$row['product_price']?></div>
                        <div class="text-left ps-4 pt-5 pb-5  fs-5 d-flex " style="overflow-wrap: break-word; word-wrap: break-word;"><?=$row['description']?></div>


                        <div class="pb-5">
                            <div class="col-md-6" style="padding:20px 20px 30px 0px;"> 
                                <button 
                                    class="border-0 rounded-circle text-black viewBtn" 
                                    style="width: 50px; height: 50px; background-color: #016296 ;"
                                    onmouseover="this.style.backgroundColor='white';this.style.color='#016296';" 
                                    onmouseout="this.style.backgroundColor='#016296';">
                                    <a href="#" class=""><i class="fa-regular fa-eye" style="font-size:20px; text-color:black;"></i></a>
                                </button>
                                                                   
                            </div>
                            <div class="col-md-6" style="padding:20px 20px 30px 0px;"> 
                                <button 
                                    class="border-0 rounded-circle text-black" 
                                    style="width: 50px; height: 50px; background-color: #016296;"
                                    onmouseover="this.style.backgroundColor='white'; this.style.color='black';"                                                 onmouseout="this.style.backgroundColor='#016296';">
                                        <a href="products.php?product_id=<?=$row['product_id']?>" class="text-whitesmoke" style="background-color:;"><i class="fa-solid fa-cart-shopping" style="font-size:20px; text-color:black;"></i></a>
                                </button>                                   
                            </div>
                        </div>

                        
                    </div>
                    

                </div>
                <?php
        }
        ?>
    </div>
</div>






    <?php include("common/footer.php");?>



    
</body>
</html>