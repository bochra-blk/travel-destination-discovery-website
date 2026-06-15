<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>vibrant cities</title>

   <!-- swiper css link  -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/design.css">

</head>
<body>
   
<!-- header section starts  -->

<section class="header">

   <a href="home.php" class="logo">sabozo</a>

   <nav class="navbar">
      <a href="../index2.html">home</a>
      <a href="../html/about.html">about</a>
      <a href="../html/contact.html                                                                                                                            ">contact</a>
   </nav>

   <div id="menu-btn" class="fas fa-bars"></div>

</section>

<!-- header section ends -->

<div class="heading" style="background:url(../images/header-bg-2.png) no-repeat">
   <h1>vibrant cities</h1>
</div>

<!-- packages section starts  -->

<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "daw";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to retrieve country data
$sql = "SELECT country, discription, image FROM countries WHERE type ='viberant'";
$result = $conn->query($sql);

// Start output buffer
ob_start();
?>

<section class="packages">
    <h1 class="heading-title">top destinations</h1>
    <div class="box-container">
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="box">
            <div class="image">
                <?php
                // Display the country image
                echo '<img src="data:../images/jpeg;base64,' . base64_encode($row['image']) . '" alt="' . $row['country'] . '">';
                ?>
            </div>
            <div class="content">
                <h3><?php echo $row['country']; ?></h3>
                <p><?php echo $row['discription']; ?></p>
                <a href="../php/searchresult.php?selected_country=<?php echo urlencode($row['country']); ?>" class="btn">book now</a>
            </div>
        </div>
        <?php
            }
        } else {
            echo "No countries found.";
        }
        ?>
    </div>
    <div class="load-more"><span class="btn">load more</span></div>
</section>

<?php
// Get the output buffer and clear it
$html = ob_get_clean();
echo $html;

// Close the database connection
$conn->close();
?>
<!-- packages section ends -->
















<!-- footer section starts  -->

<section class="footer">

   <div class="box-container">

      <div class="box">
         <h3>quick links</h3>
         <a href="index.html"> <i class="fas fa-angle-right"></i> home</a>
         <a href="about.html"> <i class="fas fa-angle-right"></i> about</a>
         <a href="contact.html"> <i class="fas fa-angle-right"></i> contact</a>
      </div>

      <div class="box">
         <h3>extra links</h3>
         <a href="#"> <i class="fas fa-angle-right"></i> ask questions</a>
         <a href="#"> <i class="fas fa-angle-right"></i> about us</a>
         <a href="#"> <i class="fas fa-angle-right"></i> privacy policy</a>
         <a href="#"> <i class="fas fa-angle-right"></i> terms of use</a>
      </div>

      <div class="box">
         <h3>contact info</h3>
         <a href="#"> <i class="fas fa-phone"></i> +123-456-7890 </a>
         <a href="#"> <i class="fas fa-phone"></i> +111-222-3333 </a>
         <a href="#"> <i class="fas fa-envelope"></i>  sabozo.travel@gmail.com< </a>
         <a href="#"> <i class="fas fa-map"></i> bechar,algeria </a>
      </div>

      <div class="box">
         <h3>follow us</h3>
         <a href="#"> <i class="fab fa-facebook-f"></i> facebook </a>
         <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
         <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
         <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
      </div>

   </div>

   <div class="credit"> created by <span>mrs.bouchra</span> | all rights reserved! </div>

</section>

<!-- footer section ends -->









<!-- swiper js link  -->
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

<!-- custom js file link  -->
<script src="script.js"></script>

</body>
</html>