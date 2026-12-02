<!DOCTYPE html>
<html lang="en">

<head>
    <?php require 'public/includes/header.inc.php' ?>

</head>

<body class="tt-smooth-scroll">
      <!-- Preloader Start -->
  <div id="preloader">
    <svg class="truck" viewBox="0 0 48 24" width="48px" height="24px" stroke="#072D26">
      <g fill="none" stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
        transform="translate(0,2)">
        <g class="truck__body">
          <g stroke-dasharray="105 105">
            <polyline class="truck__outside1" points="2 17,1 17,1 11,5 9,7 1,39 1,39 6" />
            <polyline class="truck__outside2" points="39 12,39 17,31.5 17" />
            <polyline class="truck__outside3" points="22.5 17,11 17" />
            <polyline class="truck__window1" points="6.5 4,8 4,8 9,5 9" />
            <polygon class="truck__window2" points="10 4,10 9,14 9,14 4" />
          </g>
          <polyline class="truck__line" points="43 8,31 8" stroke-dasharray="10 2 10 2 10 2 10 2 10 2 10 26" />
          <polyline class="truck__line" points="47 10,31 10" stroke-dasharray="14 2 14 2 14 2 14 2 14 18" />
        </g>
        <g stroke-dasharray="15.71 15.71">
          <g class="truck__wheel">
            <circle class="truck__wheel-spin" r="2.5" cx="6.5" cy="17" />
          </g>
          <g class="truck__wheel">
            <circle class="truck__wheel-spin" r="2.5" cx="27" cy="17" />
          </g>
        </g>
      </g>
    </svg>
  </div>
  <!-- Preloader End -->

    <!-- Main Wrapper Start -->
    <div id="scroll-container">

        <!-- HEADER MENU START -->
        <?php require 'public/includes/navbar.inc.php' ?>
        <!-- HEADER MENU END -->

        <!-- HERO BANNER START -->
        <section class="title-banner">
            <div class="title-content">
                <h1 class="white">View Job Openings</h1>
            </div>
        </section>
        <!-- HERO BANNER END -->


        <!-- .services Section Start -->
        <div class="services-sec py-80">
            <div class="container-fluid">
                 
                 
                 
                <div class="service-block-1 mb-48">
                    <div class="img-block">
                        <img src="assets/media/images/service-img-4.jpg" alt="">
                    </div>
                    <div class="service-content">
                        <a href="service-detail.html" class="h3 hover-content mb-24">Railway Freight</a>
                        <p class="mb-48">Air freight is an ideal choice for businesses needing fast, reliable, and secure transportation of<br> goods internationally. With delivery times often ranging from 1 to 7 days depending on the service</p>
                        <a href="service-detail.html" class="cus-btn-4">
                            <span class="link-icon h4 white">
                              +
                            </span>
                            <span class="text black">
                              Apply Now
                            </span>
                          </a>
                    </div>
                </div>


               
            </div>
        </div>
        <!-- .services Section End -->

        <?php require 'public/includes/footer.inc.php' ?>

</body>

</html>