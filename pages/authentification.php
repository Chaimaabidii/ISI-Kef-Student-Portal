<?php  
 session_start();  
 $host = "localhost";  
 $username = "root";  
 $password = "";  
 $database = "mabase";  
 $message = "";  
 try  
 {  
      $connect = new PDO("mysql:host=$host; dbname=$database", $username, $password);  
      $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  
      if(isset($_POST["login"]))  
      {  
           if(empty($_POST["username"]) || empty($_POST["password"]))  
           {  
                $message = '<label>All fields are required</label>';  
           }  
           else  
           {  
                $query = "SELECT * FROM user WHERE mail = :username AND password = :password";  
                $statement = $connect->prepare($query);  
                $statement->execute(  
                     array(  
                          'username'     =>     $_POST["username"],  
                          'password'     =>     $_POST["password"]  
                     )  
                );  
                $count = $statement->rowCount();  
                if($count > 0)  
                {  
                     $_SESSION["username"] = $_POST["username"]; 
                     $_SESSION['password'] = $_POST["password"] ;  
                     header("location:login_success.php");  
                }  
                else  
                {  
                     $message = '<label>Wrong Data</label>';  
                }  
           }  
      }  
 }  
 catch(PDOException $error)  
 {  
      $message = $error->getMessage();  
 }  
 ?>  
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Institut Superieur d'Informatique du Kef</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../assets/vendor/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../assets/vendor/animate/animate.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../assets/css/style.css" rel="stylesheet">

     <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  
    
     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script> 
          
      </head>  
      <body> 


      <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-dark px-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <small class="me-3 text-light"><i class="fa fa-map-marker-alt me-2"></i>5 Rue Saleh Ayech - 7100 Kef</small>
                    <small class="me-3 text-light"><i class="fa fa-phone-alt me-2"></i>TÃ©l :+216 78 201 056 - Fax : (216) 78 200 237</small>
                    <small class="text-light"><i class="fa fa-envelope-open me-2"></i>www.isikef.rnu.tn</small>
                </div>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center" style="height: 45px;">
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-twitter fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="https://www.facebook.com/profile.php?id=100057592473413"><i class="fab fa-facebook-f fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href=""><i class="fab fa-instagram fw-normal"></i></a>
                    <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle" href=""><i class="fab fa-youtube fw-normal"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
            <a href="../index.php" class="navbar-brand p-0">
                <h1 class="m-0"><i class=""></i>ISI-KEF</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="../index.php" class="nav-item nav-link active">ACCUEIL</a>
                    <a href="about.html" class="nav-item nav-link">L'INSTITUT</a>
                    <a href="service.html" class="nav-item nav-link">SERVICES</a>
                    <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">EVENEMENT</a>
                        <div class="dropdown-menu m-0">
                            <a href="blog.html" class="dropdown-item">VOTRE JOURNEE</a>
                            <a href="detail.php" class="dropdown-item">VOTRE AVIS</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">VIE ESTUDIANTINE</a>
                        <div class="dropdown-menu m-0">
                            <a href="price.html" class="dropdown-item">ACTIVITEE CULTURELLES</a>
                            <a href="feature.html" class="dropdown-item">ACTIVITES SPORTIVES</a>
                            <a href="testimonial.html" class="dropdown-item">ENSEIGNANT</a>
                            <a href="quote.html" class="dropdown-item">CONTACT</a>
                            <li><a href="form_inscription.php" class="dropdown-item">INSCRIPTION</a></li>
                            <li><a href="authentification.php" class="dropdown-item">SE CONNECTER</a></li>
                        </div>
                    </div>
                    <a href="contact.html" class="nav-item nav-link">CONTACT US</a>
                </div>
                
            </div>
        </nav>
        <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">VIE ESTUDIANTINE</h1>
                    <a href="../index.php" class="h5 text-white">ACCUEIL</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="authentification.php" class="h5 text-white">SE CONNECTER</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->

       
           <br />  
           <div class="container" style="width:500px;">  
                <?php  
                if(isset($message))  
                {  
                     echo '<label class="text-danger">'.$message.'</label>';  
                }  
                ?> 
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Institut Superieur d'Informatique du Kef</h5>
                <h1 class="mb-0">CONNECTEZ  A  VOTRE  ESPACE ENSEIGNANT/ETUDIANT</h1>
            </div>
                <form name="connexion" method="post" onsubmit="return test()">  
                     <input type="email" name="username"  class="form-control bg-light border-0" placeholder="E-Mail *"  style="height: 55px;" />  
                     <br />  
                     <input type="password" name="password" class="form-control bg-light border-0" placeholder="Password *" style="height: 55px;" />  
                     <br />  
                     <input type="submit" name="login" class="btn btn-dark w-100 py-3" value="Login" />  
                </form>  
           </div>  
           <br />  
           <script>
        function test() {
            var login = connexion.username.value;
            var pwd = connexion.password.value;
            var a = "@";
            

            if (login.length === 0 || pwd.length === 0) {
                alert("VÃ©rifier votre login et votre de mot de passe");
                return false;
            }
            else {
                if (pwd.length < 8 || pwd.length > 8) {
                    alert("Votre mot de passe doit avoir une longueur Ã©gale Ã  8 caractÃ¨res");
                    return false;
                }

                if (login.substring(login.indexOf(a)) != '@isiKef.u-jandouba.tn') {
                    alert("Votre E-Mail doit avoir une adresse .@isiKef.u-jandouba.tn");
                    return false;
                } 
            }
        }
    </script>
       
  <!-- Footer Start -->
  <div class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row gx-5">
                <div class="col-lg-4 col-md-6 footer-about">
                    <div class="d-flex flex-column align-items-center justify-content-center text-center h-100 bg-primary p-4">
                        <a href="../index.php" class="navbar-brand">
                            <h1 class="m-0 text-white"><i class=""></i>Lâ€™INSTITUT</h1>
                        </a>
                        <p class="mt-3 mb-4">Notre institut d'informatique du kef vous propose une formation de qualitÃ© pour rÃ©pondre aux exigences du marchÃ© de l'emploi. </p>
                        <form action="">
                            <div class="input-group">
                                <input type="text" class="form-control border-white p-3" placeholder="Your Email">
                                <button class="btn btn-dark">Sign Up</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-8 col-md-6">
                    <div class="row gx-5">
                        <div class="col-lg-4 col-md-12 pt-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">CONTACTE</h3>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <p class="mb-0">5 Rue Saleh Ayech - 7100 Kef</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-envelope-open text-primary me-2"></i>
                                <p class="mb-0">Isikef@example.com</p>
                            </div>
                            <div class="d-flex mb-2">
                                <i class="bi bi-telephone text-primary me-2"></i>
                                <p class="mb-0">TÃ©l.: (216) 78 201 056 </p>
                            </div>
                            <div class="d-flex mt-4">
                                <a class="btn btn-primary btn-square me-2" href="#"><i class="fab fa-twitter fw-normal"></i></a>
                                <a class="btn btn-primary btn-square me-2" href="https://www.facebook.com/profile.php?id=100057592473413"><i class="fab fa-facebook-f fw-normal"></i></a>
                                <a class="btn btn-primary btn-square me-2" href="#"><i class="fab fa-linkedin-in fw-normal"></i></a>
                                <a class="btn btn-primary btn-square" href="#"><i class="fab fa-instagram fw-normal"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">Lâ€™INSTITUT</h3>
                            </div>
                            <div class="link-animated d-flex flex-column justify-content-start">
                                <a class="text-light mb-2" href="../index.php"><i class="bi bi-arrow-right text-primary me-2"></i>ACCUEIL</a>
                                <a class="text-light mb-2" href="about.html"><i class="bi bi-arrow-right text-primary me-2"></i>L'INSTITUT</a>
                                <a class="text-light mb-2" href="service.html"><i class="bi bi-arrow-right text-primary me-2"></i>Services</a>
                                <a class="text-light mb-2" href="blog.html"><i class="bi bi-arrow-right text-primary me-2"></i>EVENEMENT</a>
                                <a class="text-light mb-2" href="price.html"><i class="bi bi-arrow-right text-primary me-2"></i>VIE ESTUDIANTINE</a>
                                <a class="text-light" href="contact.html"><i class="bi bi-arrow-right text-primary me-2"></i>Contact </a>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12 pt-0 pt-lg-5 mb-5">
                            <div class="section-title section-title-sm position-relative pb-3 mb-4">
                                <h3 class="text-light mb-0">LIENS UTILES</h3>
                            </div>
                            <div class="link-animated d-flex flex-column justify-content-start">
                                <a class="text-light mb-2" href="http://www.uj.rnu.tn/Fr/accueil_46_4"><i class="bi bi-arrow-right text-primary me-2"></i>UNIVERSITE JENDOUBA</a>
                                <a class="text-light mb-2" href="https://www4.inscription.tn/"><i class="bi bi-arrow-right text-primary me-2"></i>Inscription en ligne</a>
                                <a class="text-light mb-2" href="https://www.ooun.rnu.tn/web/ar/index.php"><i class="bi bi-arrow-right text-primary me-2"></i>Oeuvres universitaires</a>
                                <a class="text-light mb-2" href="https://www.emploi.nat.tn/fo/Fr/global.php"><i class="bi bi-arrow-right text-primary me-2"></i> Emploi</a>
                                <a class="text-light mb-2" href="http://www.cnudst.rnrt.tn/"><i class="bi bi-arrow-right text-primary me-2"></i>CNUDST</a>
                                <a class="text-light" href="http://www.parcours-lmd.salima.tn/"><i class="bi bi-arrow-right text-primary me-2"></i>Parcours LMD</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid text-white" style="background: #061429;">
        <div class="container text-center">
            <div class="row justify-content-end">
                <div class="col-lg-8 col-md-6">
                    <div class="d-flex align-items-center justify-content-center" style="height: 75px;">
                        <p class="mb-0">&copy; <a class="text-white border-bottom" href="#">Isi kef</a>. All Rights Reserved. 
						
						<!--/*** This template is free as long as you keep the footer authorâ€™s credit link/attribution link/backlink. If you'd like to use the template without the footer authorâ€™s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
						Designed by <a class="text-white border-bottom" href="https://htmlcodex.com">HTML Codex</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/vendor/wow/wow.min.js"></script>
    <script src="../assets/vendor/easing/easing.min.js"></script>
    <script src="../assets/vendor/waypoints/waypoints.min.js"></script>
    <script src="../assets/vendor/counterup/counterup.min.js"></script>
    <script src="../assets/vendor/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="../assets/js/main.js"></script>
</body>

</html>

