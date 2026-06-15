<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>archeology</title>
   <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" href="../css/design.css">

</head>
<body>
<section class="header">

   <a href="../index2.html" class="logo">sabozo</a>

   <nav class="navbar">
      <a href="../index2.html">home</a>
      <a href="../html/about.html">about</a>
      <a href="../html/contact.html                                                                                                                            ">contact</a>
   </nav>

   <div id="menu-btn" class="fas fa-bars"></div>

</section>
<div class="heading" style="background:url(../images/header-bg-2.png) no-repeat">
   <h1>archeology</h1>
</div>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "daw";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT country, discription, image FROM countries WHERE type ='archeology'";
$result = $conn->query($sql);
ob_start();
?>

<section class="packages">
    <h1 class="heading-title">top destinations</h1>
    <div class="box-container">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="box">
            <div class="image">
                <?php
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
$html = ob_get_clean();
echo $html;

$conn->close();
?>
<section class="footer">

   <div class="box-container">

      <div class="box">
         <h3>quick links</h3>
         <a href="../index2.html"> <i class="fas fa-angle-right"></i> home</a>
         <a href="../html/about.html"> <i class="fas fa-angle-right"></i> about</a>
         <a href="../html/contact.html                                                                                                                            "> <i class="fas fa-angle-right"></i> contact</a>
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
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>