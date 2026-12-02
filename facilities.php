<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RADHEY HOTEL-Facilities</title>
    <?php require('inc/links.php') ?>
    <style>
        .pop:hover{
            border-top-color: var(--teal) !important;
            transform: scale(1.03);
            transition: all 0.3s;
        }
    </style>
</head>
<body class="bg-light">

   <?php require('inc/header.php'); ?>

   <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
    <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
        At RADHEY HOTEL, we pride ourselves on providing an exceptional experience for our guests with a range of facilities designed for comfort, relaxation, and convenience. <br>
        Whether you’re here for business, leisure, or a special event, our amenities cater to all your needs
        </p>
   </div>

   <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/wifi.jpg" width="40px">
                        <h5 class="m-0 ms-3">Wifi</h5>
                    </div>
                    <p>
                        Free or paid internet access in rooms and public areas.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/help.jpg" width="40px">
                        <h5 class="m-0 ms-3">24/7 help desk</h5>
                    </div>
                    <p>
                        Assistance with check-in, check-out, or any requests at any time.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/park.jpg" width="40px">
                        <h5 class="m-0 ms-3">Parking</h5>
                    </div>
                    <p>
                        Valet or self-parking options
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/hall.jpg" width="40px">
                        <h5 class="m-0 ms-3">Banquet Hall</h5>
                    </div>
                    <p>
                        For weddings, parties, or large gatherings
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/pet (1).jpg" width="40px">
                        <h5 class="m-0 ms-3">Pet-Friendly Policies</h5>
                    </div>
                    <p>
                        Accommodations for guests traveling with pets.
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
                    <div class="d-flex align-items-center mb-2">
                        <img src="photos/swim.jpg" width="40px">
                        <h5 class="m-0 ms-3">Swimming Pool</h5>
                    </div>
                    <p>
                        Indoor or outdoor pools for relaxation or exercise.
                    </p>
                </div>
            </div>
        </div>
   </div>

    <?php require('inc/footer.php') ?>

</body>
</html>