<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RADHEY HOTEL-About</title>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
    <?php require('inc/links.php') ?>
    <style>
        .box:hover{
            border-top-color: var(--teal) !important;
        }
    </style>
</head>
<body class="bg-light">

   <?php require('inc/header.php'); ?>

   <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
            <p class="text-center mt-3">
            At RADHEY HOTEL, we believe in offering more than just a place to stay; we offer an experience. <br>
            Nestled in the heart of Prayagraj, our hotel combines ,creating the perfect getaway for business travelers, vacationers, and everyone in between.
            </p>
        </div>
   </div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
                <h3 class="mb-3">Our Story</h3>
                <p>
                Founded in 1999, RADHEY HOTEL has been serving guests with warmth, hospitality, and a commitment to making every stay memorable. What started as a small, family-owned property has grown into one of the most trusted hotels in Prayagraj , all while staying true to our core values of comfort, convenience, and personalized service.
                Whether you're here for a quick getaway, a business trip, or a special event, we ensure each guest feels right at home. From the moment you walk through our doors, you’ll experience our dedication to making your time with us as enjoyable and relaxing as possible.
                </p>
            </div>
            <div class="col-lg-5 col-md-5  order-lg-2 order-md-2 order-1">
                <img src="photos/about.jpg" class="w-100">
            </div>
        </div>
    </div>

   <div class="container mt-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="photos/build2.webp" width="70px">
                    <h4 class="mt-3">100+ ROOMS</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="photos/cs.jpg" width="70px">
                    <h4 class="mt-3">200+CUSTOMERS</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="photos/rating2.jpg" width="70px">
                    <h4 class="mt-3">150+ REVIEWS</h4>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="photos/staff.avif" width="70px">
                    <h4 class="mt-3">200+ STAFFS</h4>
                </div>
            </div>
        </div>
   </div>

    <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>

   <div class="container px-4">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper mb-5">
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
                <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                    <img src="photos/person.avif" class="w-100">
                    <h5 class="mt-2">Random Name</h5>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
   </div>

   
    <?php require('inc/footer.php') ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

      <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 40,
        pagination: {
            el: ".swiper-pagination",
        },
        breakpoints: {
            320: {
                slidesPerView: 1,
            },
            640: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 3,
            },
            1024: {
                slidesPerView: 3,
            },
        }
        });
    </script>

</body>
</html>