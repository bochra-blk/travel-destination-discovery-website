<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>result</title>
    <link rel="stylesheet" href="../css/design.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }
        .header{
            position: sticky;
            top:0; left:0; right:0;
            z-index: 1000;
            background-color: rgba(0, 0, 0, 0.3); 
            display: flex;
            padding-top: 2rem;
            padding-bottom: 2rem;
            box-shadow: var(--box-shadow);
            align-items: center;
            justify-content: space-between;
            height: 150px;
         }
         
         .header-log .logo{
            color:var(--main-color);
            font-size: 4rem;
            font-family: Arial;
            text-align: center;
            margin-bottom: 3rem;
            text-transform: uppercase;
         }
        header {
            position: relative;
            color: white;
            text-align: center;
            padding: 20px 0;
            overflow: hidden;
        }
        header video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            z-index: 1;
            opacity: 0.5;
            transform: translate(-50%, -50%);
        }
        h1 {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 6rem;
            text-transform: uppercase;
            color: #000;
        }
        .container {
            display: flex;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .photo {
            flex: 1;
            margin-right: 20px;
        }
        .photo img {
            width: 100%;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .description {
            flex: 2;
            line-height: 1.6;
            color: #333;
        }
       
    </style>
</head>
<body>

<header>
    <video autoplay loop muted>
        <source src="../images/4340782-hd_1080_1920_25fps.mp4" type="video/mp4">
    </video>
    
    <section class="header-log">
        <a href="../index2.html" class="logo">sabozo</a>
        <div id="menu-btn" class="fas fa-bars"></div>
     </section>
     <h1>know before you go</h1>
</header>
<div class="container">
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
          if ($row['image'] !== null) { 
            $imageData = $row['image']; $imageType = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $imageData); echo "<div class='photo'>
            <img src='data:" . $imageType . ";base64," . base64_encode($imageData) . "' alt='" . $row["country"] . "'></div>"; } else { echo " <img src='https://via.placeholder.com/400' alt='Sample Photo'>" . $row["country"]; }
 echo "<div class='description'><h1>" . $row["country"] . "</h1>
 <h3>" . $row["discription"] . "</h3></div></div>"; } } else { echo "No results found."; } } $stmt->close(); } 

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
</div>
<h1 class="heading-title">food to test</h1>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
        <div class="container">
         <div class="description">
                <h2>  <?php echo $row['food']; ?></h2>
                <h3><?php echo $row['discription']; ?></h3>
            </div>
            <div class="photo">
                <?php
                echo '<img src="data:../images/jpeg;base64,' . base64_encode($row['image']) . '" alt="' . $row['food'] . '">';
                ?>
            </div>
           
        </div>
        <?php
            }
        } else {
            echo "No food found.";
        }
        ?>
      
    </div>
</section>
<?php
        $output = ob_get_clean();
        echo $output;
    }
    $stmt->close();
}$sql = "SELECT * FROM places WHERE country = ?";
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
</div>
<h1 class="heading-title">place to visit</h1>
       <?php
       if ($result->num_rows > 0) {
           while ($row = $result->fetch_assoc()) {
       ?>
       <div class="container">
       <div class="photo">
               <?php
               echo '<img src="data:../images/jpeg;base64,' . base64_encode($row['image']) . '" alt="' . $row['place'] . '">';
               ?>
           </div>
        <div class="description">
               <h2>  <?php echo $row['place']; ?></h2>
               <h3><?php echo $row['discription']; ?></h3>
           </div>
          
          
       </div>
       <?php
           }
       } else {
           echo "No place found.";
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

<section class="footer">

    <div class="box-container">
    
       <div class="box">
          <h3>quick links</h3>
          <a href="../index2.html"> <i class="fas fa-angle-right"></i> home</a>
          <a href="../html/about.html"> <i class="fas fa-angle-right"></i> about</a>
          <a href="../html/contact.html                                                                                                                            "> <i class="fas fa-angle-right"></i> contact</a>
       </div>
       <div class="box">
          <h3>contact info</h3>
          <a href="#"> <i class="fas fa-phone"></i> +123-456-7890 </a>
          <a href="#"> <i class="fas fa-phone"></i> +111-222-3333 </a>
          <a href="#"> <i class="fas fa-envelope"></i>  sabozo.travel@gmail.com</a>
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

</body>
</html>