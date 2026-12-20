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
                            <a href="form_inscription.php" class="dropdown-item">INSCRIPTION</a>
                            <a href="authentification.php" class="dropdown-item">SE CONNECTER</a>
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
                    <a href="detail.php" class="h5 text-white">VOTRE AVIS</a>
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


    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-8">
                    <!-- Blog Detail Start -->
                    <div class="mb-5">
                        <img class="img-fluid w-100 rounded mb-5" src="../assets/images/blog-1.jpg" alt="">
                        <h1 class="mb-4">Tournoi de dÃ©bat universitaire : une compÃ©tition passionnante pour les esprits affutÃ©s</h1>
                        <p>. Les clubs universitaires sont souvent crÃ©atifs et organisent toutes sortes d'Ã©vÃ©nements pour les Ã©tudiants. Un Ã©vÃ©nement courant est un tournoi de dÃ©bat organisÃ© par un club de dÃ©bat universitaire. Ces tournois permettent aux Ã©tudiants de montrer leurs compÃ©tences en dÃ©bat et d'affronter des Ã©quipes d'autres universitÃ©s. Le tournoi commence par une prÃ©sentation de l'Ã©quipe organisatrice, suivie d'un discours de bienvenue du doyen de la facultÃ©. Ensuite, les Ã©quipes s'affrontent dans plusieurs tours, chacun avec un sujet diffÃ©rent et un temps limitÃ© pour prÃ©senter leurs arguments. Les juges notent la prÃ©sentation de chaque Ã©quipe et dÃ©terminent qui avance au tour suivant. Les dÃ©bats sont souvent animÃ©s, passionnÃ©s et trÃ¨s intÃ©ressants. Ã€ la fin de la journÃ©e, les finalistes sont annoncÃ©s et les deux meilleures Ã©quipes se battent pour la victoire. Le gagnant remporte un trophÃ©e, des mÃ©dailles et des fÃ©licitations de la part de la facultÃ© et des autres Ã©tudiants. C'est un excellent moyen pour les Ã©tudiants de montrer leurs compÃ©tences en communication et de rencontrer des gens partageant les mÃªmes intÃ©rÃªts.</p>
                        
                    </div>
                    <!-- Blog Detail End -->
    
                    <!-- Comment List Start -->
                    <div class="mb-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">3 Comments</h3>
                        </div>
                        <div class="d-flex mb-4">
                            <img src="../assets/images/user.jpg" class="img-fluid rounded" style="width: 45px; height: 45px;">
                            <div class="ps-3">
                                <h6><a href="">Mr Abidi</a> <small><i>01 avril 2023</i></small></h6>
                                <p>bonne continuation < 3 .. </p>
                                <button class="btn btn-sm btn-light">Reply</button>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <img src="../assets/images/user.jpg" class="img-fluid rounded" style="width: 45px; height: 45px;">
                            <div class="ps-3">
                                <h6><a href="">Mr Abidi</a> <small><i>08 Avril 2023</i></small></h6>
                                <p>Merci pour votre commentaire</p>
                                <button class="btn btn-sm btn-light">Reply</button>
                            </div>
                        </div>
                        <div class="d-flex ms-5 mb-4">
                            <img src="../assets/images/user.jpg" class="img-fluid rounded" style="width: 45px; height: 45px;">
                            <div class="ps-3">
                                <h6><a href="">Mr Abidi</a> <small><i>10 Avril 2023</i></small></h6>
                                <p>bienvenue !</p>
                                <button class="btn btn-sm btn-light">Reply</button>
                            </div>
                        </div>
                    </div>
                    <!-- Comment List End -->
    
                    <!-- Comment Form Start -->
                    <div class="bg-light rounded p-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Leave A Comment</h3>
                        </div>
                        <form action="contact.php" name="connexion" method="post" onsubmit="return test()">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <input type="text" class="form-control bg-white border-0"   name="nom" placeholder="Your Name" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="email" class="form-control bg-white border-0" name="mail"  placeholder="Your Email" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <input type="int" class="form-control bg-white border-0"  name="telephone" placeholder="TELEPHONE" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <textarea class="form-control bg-white border-0" name="comment" rows="5" placeholder="Comment"></textarea>
                                </div>
                                <div class="col-12">
                                    <input type="submit" name="submit" value="Leave Your Comment" class="btn btn-primary w-100 py-3" >
                            </div>
                        </form>

                    </div>
                    
                    <!-- Comment Form End -->
                </div>
                </div>
                <script>
                    function test() {
                        var nom = connexion.nom.value;
                        var comment= connexion.comment.value;
                        var mail = connexion.mail.value;
                        var telephone = connexion.telephone.value;
            
                        var a = "@";
                        
                         if (nom.length === 0 || comment.length === 0 ||  mail.length === 0  ||  telephone.length === 0 ) {
                            alert("VÃ©rifier votre Champs est obligatoire * ");
                            return false;
                        }
                        else {
                            if (telephone.length < 8 || telephone.length > 8) {
                                alert("Votre numÃ©ro du tÃ©lephone doit avoir une longueur Ã©gale Ã  8 caractÃ¨res");
                                return false;
                            }
            
                            if (mail.substring(mail.indexOf(a)) != '@isiKef.u-jandouba.tn') {
                                alert("Votre E-Mail doit avoir une adresse .@isiKef.u-jandouba.tn");
                                return false;
                            } 
                        }
                    }
                </script>
    
                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Search Form Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="input-group">
                            <input type="text" class="form-control p-3" placeholder="Keyword">
                            <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    <!-- Search Form End -->
    
                   <!-- Category Start -->
                   <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Categories</h3>
                        </div>
                        <div class="link-animated d-flex flex-column justify-content-start">
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Web Design</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Development</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>ENTREPRENAURIAT</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>ETUDIANT-ENTEPRENEUR</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Marketing</a>
                        </div>
                    </div>
                    <!-- Category End -->
    
                    <!-- Recent Post Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Recent Post</h3>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-1.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">Session d'information
                            </a>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-2.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">AEROBIC PARTY
                            </a>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-3.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">GDC RENDOTEK
                            </a>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-4.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">ENACTUS Tunisia
                            </a>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-5.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">Pole de l'Etudiant Entrepreneur PEEJ
                            </a>
                        </div>
                        <div class="d-flex rounded overflow-hidden mb-3">
                            <img class="img-fluid" src="../assets/images/blog-6.jpg" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                            <a href="" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">PEDSTART TUNISIA
                            </a>
                        </div>
                    </div>
                    <!-- Recent Post End -->
                    
    
                   <!-- Image Start -->
                   <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <img src="../assets/images/blog-1.jpg" alt="" class="img-fluid rounded">
                    </div>
                    <!-- Image End -->
    
                    <!-- Tags Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Tag Cloud</h3>
                        </div>
                        <div class="d-flex flex-wrap m-n1">
                            <a href="" class="btn btn-light m-1">Design</a>
                            <a href="" class="btn btn-light m-1">Development</a>
                            <a href="" class="btn btn-light m-1">Marketing</a>
                            <a href="" class="btn btn-light m-1">SEO</a>
                            <a href="" class="btn btn-light m-1">Writing</a>
                            <a href="" class="btn btn-light m-1">Consulting</a>
                            <a href="" class="btn btn-light m-1">Design</a>
                            <a href="" class="btn btn-light m-1">Development</a>
                            <a href="" class="btn btn-light m-1">Marketing</a>
                            <a href="" class="btn btn-light m-1">SEO</a>
                            <a href="" class="btn btn-light m-1">Writing</a>
                            <a href="" class="btn btn-light m-1">Consulting</a>
                        </div>
                    </div>
                    <!-- Tags End -->
    
                   <!-- Plain Text Start -->
                   <div class="wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">EVENEMENT UNIVERSITAIRE</h3>
                        </div>
                        <div class="bg-light text-center" style="padding: 30px;">
                            <p>Participer Ã  des Ã©vÃ©nements Ã©tudiants peut aider Ã  dÃ©velopper des compÃ©tences interpersonnelles, Ã  renforcer la confiance en soi, Ã  dÃ©couvrir de nouveaux centres d'intÃ©rÃªt, Ã  Ã©largir les rÃ©seaux sociaux et Ã  crÃ©er des souvenirs durables. De plus, ces Ã©vÃ©nements permettent aux Ã©tudiants de s'impliquer activement dans la vie de leur campus, de promouvoir l'esprit d'Ã©quipe et de contribuer positivement Ã  leur communautÃ© Ã©tudiante.</p>
                            <a href="" class="btn btn-primary py-2 px-4">Read More</a>
                        </div>
                    </div>
                    <!-- Plain Text End -->>
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Blog End -->


    <!-- Vendor Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 mb-5">
            <div class="bg-white">
                <div class="owl-carousel vendor-carousel">
                    <img src="../assets/images/vendor-1.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-2.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-3.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-4.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-5.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-6.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-7.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-8.jpg" alt="" height="100px">
                    <img src="../assets/images/vendor-9.jpg" alt="" height="100px">
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->
    

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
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

