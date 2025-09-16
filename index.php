<?php
include "config.php";

if (!isset($_SESSION["ra_app_rental"])) {
  $_SESSION["loginMsg"] = "you have to login first";
  header("Location: login.php");
} else {
  $user = $_SESSION["ra_app_rental"];
  $query = "SELECT * FROM rentals WHERE id=$user";
  $dbFetch = mysqli_query($dbConn, $query);
  $userData = mysqli_fetch_assoc($dbFetch);

  $userName = $userData["username"];
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/bs-5/bootstrap-5.3.7-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bs-icons/bootstrap-icons-1.13.1/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="custom.css">
</head>

<body>
    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light px-4 rounded-top-2  sticky-top bg-dark py-5">
            <div class="container ">
                <!-- Logo -->
                <a class="navbar-brand f-1" href="#">
                    <img src="https://th.bing.com/th/id/OIP.LE96UejtxIeDhRUbfaPKIAHaGP?w=214&h=180&c=7&r=0&o=7&pid=1.7&rm=3" alt="logo" width="30" class="rounded-circle">
                    <span class="text-black fw-bolder">
                        <span class="text-warning">T</span>rade
                    </span>
                </a>

                <!-- Toggle button -->
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Offcanvas Menu -->
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav ms-auto flex-wrap ">
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Home</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">About Us</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Services</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Shopping</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Contact Us</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Services</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Shopping</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="#">Contact Us</a></li>
                            <li class="nav-item"><a class="nav-link f-1 text-white" href="logout.php">Logout</a></li>
                            <li class="nav-item">
                                <a href="#" class="nav-link text-white f-2" id="themeToggleNav">
                                    <i class="bi bi-moon-fill me-2" id="themeIconNav"></i>
                                    <span id="themeTextNav">Dark Mode</span>
                                </a>
                            </li>
                            <!-- Navbar link that opens the modal -->
                            <li class="nav-item">
                                <a href="" class="btn btn-dark nav-link f-2 text-white-50" data-bs-toggle="modal" data-bs-target="#translateModal"><i class="bi bi-globe me-2"></i>Choose Language</a>
                            </li>
                            <!-- Hidden container for Google Translate -->

                            <!-- Modal -->
                            <div class="modal fade" id="translateModal" tabindex="-1" aria-labelledby="translateModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="translateModalLabel">Select Language</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="list-group">
                                                <button type="button" class="list-group-item list-group-item-action" data-lang="en">
                                                    <i class="bi bi-flag-fill text-primary"></i> English
                                                </button>
                                                <button type="button" class="list-group-item list-group-item-action" data-lang="fr">
                                                    <i class="bi bi-flag-fill text-secondary"></i> French
                                                </button>
                                                <button type="button" class="list-group-item list-group-item-action" data-lang="es">
                                                    <i class="bi bi-flag-fill text-success"></i> Spanish
                                                </button>
                                                <button type="button" class="list-group-item list-group-item-action" data-lang="de">
                                                    <i class="bi bi-flag-fill text-warning"></i> German
                                                </button>
                                                <button type="button" class="list-group-item list-group-item-action" data-lang="it">
                                                    <i class="bi bi-flag-fill text-danger"></i> Italian
                                                </button>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-danger" id="resetTranslation">Reset to English</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <header class="bg-white">
            <div class="down-header py-3">
                <div class="container text-white">
                    <ul class="nav gap-3 flex-wrap px-4 justify-content-center justify-content-md-start">
                        <li class="nav-item"><a href="" class="text-decoration-none text-black f-1 ">Home</a></li>
                        <li class="nav-item ms-auto  text-black f-1">Home</li>
                        <li class="nav-item text-black f-1 ">Home</li>
                        <li class="nav-item text-black f-1">Home</li>
                        <li class="nav-item text-black f-1">Home</li>
                    </ul>
                </div>
            </div>

            <div class="down-header pb-3">
                <div class="container text-black">
                    <ul class="nav gap-3 flex-wrap px-4 justify-content-center justify-content-md-start">
                        <li class="nav-item"><a href="" class="text-decoration-none text-black f-1">Home</a></li>
                        <li class="nav-item ms-auto  f-1">Home</li>
                        <li class="nav-item f-1">Home</li>
                        <li class="nav-item f-1">Home</li>
                        <li class="nav-item f-1">Home</li>
                    </ul>
                </div>
            </div>
            <span class="d-flex justify-content-center fw-bolder text-dark display-6 pb-3"> Welcome <span class="ms-2 text-warning fw-bolder"><?= strtoupper(
          $userName
        ) ?></span></span>

        </header>
        <main class="bg-light">
            <section>
                <div class="container-fluid px-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="row g-0">
                        <div class="col-md-4 " data-aos="zoom-in" data-aos-delay="2500">
                            <div class="bg-dark  h-100">
                                <div class="container p-4">
                                    <p class="text-white text-uppercase fw-bolder mt-5">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus eos, et officia, sint vero provident laboriosam reiciendis nam ipsa autem tempore nisi minus quaerat inventore.</p>
                                    <p class="lead text-white fs-6"><small>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Delectus, corporis?</small></p>
                                    <a href="" class="btn btn-sm btn-warning px-3  text-white">Go</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8 " data-aos="zoom-in" data-aos-delay="2500">
                            <img src="images/houses.jpg" alt="" class="img-fluid  w-100 h-100">
                        </div>
                    </div>
                </div>
            </section>
            <section class="mt-5">
                <div class="container p-3" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="row g-5 justify-content-center">
                        <div class="col-md-8">
                            <div class="row g-3">
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div class="card card-img border-0 shadow  p-2">
                                        <img src="images/huss.jpg" alt="" class="img-fluid" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-4 ">
                                    <div class="card card-img2 border-0 shadow  p-2">
                                        <img src="images/huss.jpg" alt="" class="img-fluid" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-4 ">
                                    <div class="card card-img border-0 shadow  p-2">
                                        <img src="images/huss.jpg" alt="" class="img-fluid" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                    </div>
                                </div>
                                <div class="col-md-4  col-sm-4 col-4">
                                    <div class="flex-wrap">
                                        <p class="fw-bold fs-6 ">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fuga, accusantium!</p>
                                        <div class="">
                                            <a href="" class="btn btn-sm btn-dark text-white">Go</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8 col-sm-8 col-8">
                                    <div class="card card-img1 border-0 shadow p-2">
                                        <img src="images/huss.jpg" alt="" class="img-fluid w-100" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-4">
                            <p class="fw-bold text-black">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Cum, voluptatem eum dolore blanditiis incidunt voluptatum.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="mt-3">
                <div class="container-fluid px-0" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="row g-0">
                        <div class="col-md-5  bg-dark p-5">
                            <div class="container">
                                <div class="row g-3">
                                    <div class="col-md-4 ">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <img src="images/huss.jpg" alt="" class="img-fluid w-100" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 ">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <img src="images/huss.jpg" alt="" class="img-fluid  w-100" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 ">
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <img src="images/huss.jpg" alt="" class="img-fluid w-100" style="max-width: 100%; max-height: 100%; object-fit: cover; height: 180px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7   p-5 d-flex align-items-end">
                            <div class="container">
                                <div class="row align-items-end">
                                    <div class="col-md-5 col-sm-5 col-5">
                                        <div class="card border-black">
                                            <div class="card-body p-0 ">
                                                <img src="images/laptop.jpg" alt="" class="w-100 ">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-7 col-7 text-end ">
                                        <div>
                                            <a href="" class="btn btn-sm btn-warning text-white px-5 rounded-pill">Select</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section>
                <div class="container py-5" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                    <div class="row g-4 align-items-center">

                        <!-- Left Column -->
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h2 class="fw-bold">VANITYFAIRE</h2>
                                    <p class="text-muted">Some description text goes here about design, inspiration, or lifestyle.</p>

                                    <!-- Small badge -->
                                    <span class="badge bg-danger rounded-pill">G20</span>

                                    <p class="mt-3 text-muted">Additional supporting text can go here. This can explain more details about the service or product.</p>

                                    <!-- Call-to-action button -->
                                    <button class="btn btn-warning text-white">Learn More</button>
                                </div>
                            </div>
                        </div>

                        <!-- Middle Column (Image) -->
                        <div class="col-md-4 text-center">
                            <img src="images/housh.jpg" class="img-fluid rounded shadow card-img" alt="Chair Image">
                        </div>

                        <!-- Right Column (Card) -->
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h4 class="fw-bold">Florals</h4>
                                    <p class="text-muted">Modern and stylish interior designs.</p>

                                    <!-- Icons -->
                                    <div class="mb-3">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-heart-fill text-danger"></i>
                                    </div>

                                    <!-- Supporting text -->
                                    <p class="text-muted small">This card contains additional text or description about the product, design, or inspiration shown here.</p>

                                    <!-- Button -->
                                    <button class="btn btn-dark">Explore More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="bg-light" data-aos="fade-right" data-aos-duration="1000" data-aos-delay="200">

                <div class="container py-5">
                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

                        <!-- Indicators -->
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#propertyCarousel" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#propertyCarousel" data-bs-slide-to="1"></button>
                        </div>

                        <div class="carousel-inner">
                            <!-- First Slide -->
                            <div class="carousel-item active">
                                <div class="row justify-content-center g-3">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=1" class="card-img-top" alt="Ocean Breeze Villa">
                                            <div class="card-body">
                                                <h5 class="card-title">Ocean Breeze Villa</h5>
                                                <p class="card-text">€9,000,000</p>
                                                <small class="text-muted">📍 Miami Beach, 5 Beds, 2 Baths</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=2" class="card-img-top" alt="Jakson House">
                                            <div class="card-body">
                                                <h5 class="card-title">Jakson House</h5>
                                                <p class="card-text">€7,500,000</p>
                                                <small class="text-muted">📍 Beverly Hills, 4 Beds, 2 Baths</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=3" class="card-img-top" alt="Lakeside Cottage">
                                            <div class="card-body">
                                                <h5 class="card-title">Lakeside Cottage</h5>
                                                <p class="card-text">€5,400,000</p>
                                                <small class="text-muted">📍 Los Angeles, 3 Beds, 2 Baths</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Second Slide -->
                            <div class="carousel-item">
                                <div class="row justify-content-center g-3">
                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=4" class="card-img-top" alt="Villa Sunset">
                                            <div class="card-body">
                                                <h5 class="card-title">Villa Sunset</h5>
                                                <p class="card-text">€4,800,000</p>
                                                <small class="text-muted">📍 Malibu, 4 Beds, 3 Baths</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=5" class="card-img-top" alt="Mountain Retreat">
                                            <div class="card-body">
                                                <h5 class="card-title">Mountain Retreat</h5>
                                                <p class="card-text">€6,200,000</p>
                                                <small class="text-muted">📍 Aspen, 5 Beds, 4 Baths</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4">
                                        <div class="card property-card">
                                            <img src="https://picsum.photos/400/250?random=6" class="card-img-top" alt="Urban Loft">
                                            <div class="card-body">
                                                <h5 class="card-title">Urban Loft</h5>
                                                <p class="card-text">€3,900,000</p>
                                                <small class="text-muted">📍 New York, 2 Beds, 2 Baths</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>

                    </div>
                </div>

            </section>

        </main>
    </div>
    <footer class="bg-white">
        <div class="py-5"></div>
    </footer>

    <!-- Hidden Google Translate Container -->
    <div id="google_translate_element" style="display:none;"></div>
    <!-- Preloader -->
    <div id="preloader"></div>


    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="assets/bs-5/bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="main.js"></script>


    <script>
        AOS.init();

    </script>

    <script>
        const preloader = document.querySelector('#preloader');
        if (preloader) {
            window.addEventListener('load', () => {
                preloader.remove();
            });
        }

    </script>
    <script>
        const scrollTop = document.querySelector('#scroll-top');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                scrollTop.classList.add('active');
            } else {
                scrollTop.classList.remove('active');
            }
        });

        scrollTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
<!--
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get toggle elements
    const themeToggleNav = document.getElementById('themeToggleNav');
    const themeIconNav = document.getElementById('themeIconNav');
    const themeTextNav = document.getElementById('themeTextNav');

    // Load saved theme or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeDisplay(currentTheme);

    // Toggle theme function
    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const newTheme = current === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme); // Save user choice
        updateThemeDisplay(newTheme);
    }

    // Update icon/text
    function updateThemeDisplay(theme) {
        if (theme === 'dark') {
            if (themeIconNav) themeIconNav.className = 'bi bi-sun-fill me-2';
            if (themeTextNav) themeTextNav.textContent = 'Light Mode';
        } else {
            if (themeIconNav) themeIconNav.className = 'bi bi-moon-fill me-2';
            if (themeTextNav) themeTextNav.textContent = 'Dark Mode';
        }
    }

    // Add click listener
    if (themeToggleNav) {
        themeToggleNav.addEventListener('click', function(e) {
            e.preventDefault();
            toggleTheme();
        });
    }
});
</script>
-->

    <script>
        var myCarousel = document.getElementById('propertyCarousel');
        var carousel = new bootstrap.Carousel(myCarousel, {
            interval: 5000,
            ride: 'carousel',
            pause: 'hover',
            wrap: true
        });

        myCarousel.addEventListener('slide.bs.carousel', function(e) {
            const imgs = e.relatedTarget.querySelectorAll('img');
            imgs.forEach(img => {
                img.style.transform = 'scale(1.05)'; // slightly bigger during slide
                setTimeout(() => {
                    img.style.transform = 'scale(1)'; // back to normal
                }, 1000); // match transition duration
            });
        });

    </script>


    <!-- Google Translate Script -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'en,fr,es,de,it'
                },
                'google_translate_element'
            );

            // Apply saved user language if available
            const savedLang = localStorage.getItem('userLang');
            if (savedLang && savedLang !== 'en') {
                const interval = setInterval(() => {
                    const select = document.querySelector('#google_translate_element select');
                    if (select) {
                        select.value = savedLang;
                        select.dispatchEvent(new Event('change'));
                        clearInterval(interval);
                    }
                }, 100);
            }
        }

    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <!-- Modal Language Selection Script -->
    <script>
        function changeLanguage(lang) {
            const interval = setInterval(() => {
                const select = document.querySelector('#google_translate_element select');
                if (select) {
                    select.value = lang;
                    select.dispatchEvent(new Event('change'));
                    clearInterval(interval);

                    // Save user selection to localStorage
                    if (lang !== 'en') {
                        localStorage.setItem('userLang', lang);
                    } else {
                        localStorage.removeItem('userLang');
                    }

                    // Close the modal manually
                    const modalEl = document.getElementById('translateModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                }
            }, 100);
        }

        // Add click listeners to modal buttons
        document.querySelectorAll('#translateModal .list-group-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const lang = btn.getAttribute('data-lang');
                changeLanguage(lang);
            });
        });

        // Reset translation to English
        document.getElementById('resetTranslation').addEventListener('click', () => {
            changeLanguage('en'); // reset to English
        });

    </script>

   <script>
    // Ensure scroll works after Google Translate applies styles
    setInterval(() => {
        if (document.body.style.overflow === 'hidden') {
            document.body.style.overflow = 'auto';
        }
    }, 500);
</script>
</body>

</html>
