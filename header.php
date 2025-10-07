<!-- <!DOCTYPE html>
<html lang="en"> -->

<!-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Structures Buildings in Coimbatore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./files/main.css">

    
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer" />


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="./images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="./files/main.css">

</head> -->

<!-- <body> -->

<?php
 $pagename = basename($_SERVER['PHP_SELF']);
?>

<?php
  $servicesPages = [
    'structure.php',
    'showroom.php',
    'kerala.php',
    'roofing.php',
    'warehouse.php',
    'st-office.php',
    'shuttle-court.php'
  ];
?>


  <header class="main-header">
    <div class="header-sticky">
      <nav class="container">

        <nav class="navbar navbar-expand-lg ">
          <div class="container-fluid ">
            <a href="index.php"> <img src="./images/logo.png" alt="logo"></a>
           
            <button class="navbar-toggler" style="background-color: white;" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon" ></span>
            </button>
            <div class="collapse navbar-collapse  " id="navbarSupportedContent">
              <ul class="navbar-nav me-3 mb-2 mb-lg-0 ms-auto gap-4">
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='index.php'){echo "curr-page";}?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='about.php'){echo "curr-page";}?>" href="about.php">About Us</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle <?php if(in_array($pagename, $servicesPages)) { echo 'curr-page'; } ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Our Services  <i class="fa fa-angle-down"></i>
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item <?php if($pagename=='structure.php'){echo "curr-page";}?>" href="structure.php"><i class="fa-solid fa-building-columns"></i> Structure Buildings</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='showroom.php'){echo "curr-page";}?>" href="showroom.php"><i class="fa-solid fa-building-columns"></i> Showroom Interiors</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='kerala.php'){echo "curr-page";}?>" href="kerala.php"><i class="fa-solid fa-building-columns"></i> kerala Type Roofing</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='roofing.php'){echo "curr-page";}?>" href="roofing.php"><i class="fa-solid fa-building-columns"></i> Roofing Solutions</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='warehouse.php'){echo "curr-page";}?>" href="warehouse.php"><i class="fa-solid fa-building-columns"></i> Warehouse</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='st-office.php'){echo "curr-page";}?>" href="st-office.php"><i class="fa-solid fa-building-columns"></i> Structural Office & Houses</a></li>
                    <li><a class="dropdown-item <?php if($pagename=='shuttle-court.php'){echo "curr-page";}?>" href="shuttle-court.php"><i class="fa-solid fa-building-columns"></i> Shuttle Courts</a></li>
                  </ul>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='gallery.php'){echo "curr-page";}?>" href="gallery.php">Gallery</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='blog.php'){echo "curr-page";}?>" href="blog.php">Blog</a>
                </li>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='testimonials.php'){echo "curr-page";}?>" href="testimonials.php">Testimonials</a>
                </li>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php if($pagename=='contact.php'){echo "curr-page";}?>" href="contact.php">Contact Us</a>
                </li>
              </ul>

            </div>
          </div>
        </nav>


      </nav>
    </div>

  </header>

  



  
<!--       
</body>

</html> -->