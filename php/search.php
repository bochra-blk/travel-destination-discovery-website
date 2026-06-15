<!DOCTYPE html>
<html lang="en">
<head>
    <title>result</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"
    />
    <link rel="stylesheet" href="../css/design.css">
    <style>
        .content{
            background: #777;

        }
        .content .par{
    padding-left: 20px;
padding-bottom: 25px;
    font-family: Arial;
    letter-spacing: 1.2px;
    line-height: 30px;
    color: #fff;
    font-size: 18px;
  }
  .content h1{
    font-family: 'Times New Roman';
    font-size: 40px;
    padding-left: 20px;
    letter-spacing: 2px;
  }
   .conten{
    background:#fff;
   max-width:70rem;
   margin:0 auto;
}
.image{
    background: #fff;
}
 .conten h3{
   font-size: 3.5rem;
   text-transform: uppercase;
   color:#000;
}

.conten p{
   font-size: 1.5rem;
   color:#000;
   line-height: 2;
   padding:1rem 0;
}
    </style>
</head>
<body>
<section class="header">

<a href="#" class="logo">sabozo</a>

<nav class="navbar">
   <a href="../index2.html">home</a>
   <a href="../html/about.html">about</a>
   <a href="../html/contact.html                                                                                                                            ">contact</a>
</nav>

<div id="menu-btn" class="fas fa-bars"></div>

</section>
<?php $servername = "localhost";
$username = "root";
$password = "";
$database = "daw";

 $conn = new mysqli($servername, $username, $password, $database);
  if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); } 
    $selected_country = $_GET['selected_country']; 
    $sql = "SELECT * FROM countries WHERE country = ?"; 
    $stmt = $conn->prepare($sql); 
    if ($stmt === false) { 
        echo "Error preparing the statement: " . $conn->error; 
    } else { 
        $stmt->bind_param("s", $selected_country);
         $result = $stmt->execute();
          if ($result === false) { 
            echo "Error executing the query: " . $conn->error;
         } else {
             $result = $stmt->get_result();
              if ($result->num_rows > 0) { 
                while ($row = $result->fetch_assoc()) { 
                       echo "<div class='heading'> <video width='100%' height='auto' controls>
                          <source src='4340782-hd_1080_1920_25fps.mp4' ></video></div>"; 
          if ($row['image'] !== null) { 
            $imageData = $row['image']; $imageType = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $imageData); echo "<div class='image'>
            <img src='data:" . $imageType . ";base64," . base64_encode($imageData) . "' alt='" . $row["country"] . "'></div>"; } else { echo "No image available for " . $row["country"]; } echo "<div class='content'><h1>" . $row["country"] . "</h1><br><p class='par'>" . $row["discription"] . "</p></div>"; } } else { echo "No results found."; } } $stmt->close(); } 

$sql = "SELECT food , discription, image FROM food WHERE country = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    echo "Error preparing the statement: " . $conn->error;
} else {
    $stmt->bind_param("s", $selected_country);
    $result = $stmt->execute();
    if ($result === false) {
        echo "Error executing the query: " . $conn->error;
    } else {
        $result = $stmt->get_result();
        ob_start();
?>

<section class="packages">
    <h1 class="heading-title">food to test</h1>
    <div class="box-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <div class="box">
            <div class="image">
                <?php
                echo '<img src="data:../images/jpeg;base64,' . base64_encode($row['image']) . '" alt="' . $row['food'] . '">';
                ?>
            </div>
            <div class="conten">
                <h3>  <?php echo $row['food']; ?></h3>
                <p><?php echo $row['discription']; ?></p>
            </div>
        </div>
        <?php
            }
        } else {
            echo "No food found.";
        }
        $conn->close();
        ?>
      
    </div>
</section>
<?php
        $output = ob_get_clean();
        echo $output;
    }
    $stmt->close();
}
?>
     </div>
     <main>
  <div class="swiper">
    <div class="swiper-wrapper">
      <?php
        // Database connection details
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "daw";

        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }

        // Get the selected country from the user input
        $selectedCountry =  $_GET['selected_country'];

        // SQL query to retrieve places based on the selected country
        $sql = "SELECT * FROM places WHERE country = '$selectedCountry'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
          // Loop through the results and create the HTML for each place
          while($row = $result->fetch_assoc()) {
            echo '<div class="swiper-slide">';
            echo '  <div class="swiper-slide-img">';
            echo '    <img src="data:image/jpeg;base64,' . base64_encode($row["image"]) . '" alt="">';
            echo '    <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">';
            echo '      <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>';
            echo '      <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>';
            echo '      <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>';
            echo '    </svg>';
            echo '  </div>';
            echo '  <div class="swiper-slide-content">';
            echo '    <div>';
            echo '      <h2>' . $row["place"] . '</h2>';
            echo '      <p>' . $row["discription"] . '</p>';
            echo '      <a class="show-more" href="https://en.wikipedia.org/wiki/' . $row["place"] . '" target="_blank">';
            echo '        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">';
            echo '          <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"></path>';
            echo '        </svg>';
            echo '      </a>';
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
          }
        } else {
          echo "No places found for the selected country.";
        }

        // Close the database connection
        $conn->close();
      ?>
    </div>
  </div>
</main>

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
<script
      defer
      src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/8.4.5/swiper-bundle.min.js"
    ></script>
    <script defer src="../script.js"></script>
</body>
    </html>