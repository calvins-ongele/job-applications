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
    <section class="hero-banner">
      <div class="container-fluid">
        <div class="row align-items-center row-gap-4">
          <div class="col-lg-6 order-lg-0 order-2">

            <h1 class="white mb-24">Fast and secure
              courier for all your <strong class="text-uppercase color-primary">packages</strong></h1>
            <p class="lightest-gray mb-48">We provide fast and secure courier services for all your shipping needs. </p>
            <div class="d-flex align-items-center gap-24 mb-48">
              <a href="/booking" class="cus-btn-2">
                <svg class="arr-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                  fill="none">
                  <g clip-path="url(#clip0_11617_1383)">
                    <path
                      d="M19.8284 0.171647C19.6626 0.00586635 19.414 -0.0451101 19.1965 0.041921L0.36834 7.57308C0.152911 7.65925 0.00865304 7.86441 0.00037181 8.09632C-0.00787036 8.32819 0.121504 8.54308 0.330254 8.64433L7.75477 12.2451L11.3556 19.6697C11.4538 19.8722 11.6589 19.9999 11.8827 19.9999C11.8896 19.9999 11.8966 19.9998 11.9036 19.9995C12.1355 19.9913 12.3407 19.847 12.4268 19.6316L19.9581 0.803599C20.0451 0.585943 19.9941 0.337389 19.8284 0.171647ZM2.0349 8.16862L16.9812 2.19016L8.07383 11.0974L2.0349 8.16862ZM11.8313 17.9651L8.90246 11.926L17.8099 3.01875L11.8313 17.9651Z"
                      fill="#FAFAFA" />
                  </g>
                  <defs>
                    <clipPath>
                      <rect width="20" height="20" fill="white" />
                    </clipPath>
                  </defs>
                </svg>
                <span class="text">Get a Quote</span>
                <span class="circle"></span>
                <svg class="arr-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                  fill="none">
                  <g clip-path="url(#clip0_11617_1383)">
                    <path
                      d="M19.8284 0.171647C19.6626 0.00586635 19.414 -0.0451101 19.1965 0.041921L0.36834 7.57308C0.152911 7.65925 0.00865304 7.86441 0.00037181 8.09632C-0.00787036 8.32819 0.121504 8.54308 0.330254 8.64433L7.75477 12.2451L11.3556 19.6697C11.4538 19.8722 11.6589 19.9999 11.8827 19.9999C11.8896 19.9999 11.8966 19.9998 11.9036 19.9995C12.1355 19.9913 12.3407 19.847 12.4268 19.6316L19.9581 0.803599C20.0451 0.585943 19.9941 0.337389 19.8284 0.171647ZM2.0349 8.16862L16.9812 2.19016L8.07383 11.0974L2.0349 8.16862ZM11.8313 17.9651L8.90246 11.926L17.8099 3.01875L11.8313 17.9651Z"
                      fill="#FAFAFA" />
                  </g>
                  <defs>
                    <clipPath>
                      <rect width="20" height="20" fill="white" />
                    </clipPath>
                  </defs>
                </svg>
              </a>
              <a href="/careers" class="cus-btn">
                <span class="text">We're Hiring</span>
                <span class="circle"></span>
              </a>
            </div>
            <div class="timing-wrapper ">
              <div class="timing-block-1">
                <p class="fw-500 white mb-4p">Nairobi</p>
                <h5 class="color-primary mb-4p">05:30</h5>
                <p class="fw-500 white mb-4p">PM/Mon</p>
              </div>
              <div class="timing-block-1">
                <p class="fw-500 white mb-4p">Leicester</p>
                <h5 class="color-primary mb-4p">02:00</h5>
                <p class="fw-500 white mb-4p">PM/Mon</p>
              </div>
              <div class="timing-block-1">
                <p class="fw-500 white mb-4p">Lincoln</p>
                <h5 class="color-primary mb-4p">01:30</h5>
                <p class="fw-500 white mb-4p">PM/Mon</p>
              </div>
              <div class="timing-block-1">
                <p class="fw-500 white mb-4p">Tokyo</p>
                <h5 class="color-primary mb-4p">03:30</h5>
                <p class="fw-500 white mb-4p">PM/Mon</p>
              </div>
            </div>
          </div>
          <div class="col-lg-6 order-lg-1 order-1">
            <div class="hero-img-block">
              <img class="hook-img" src="/public/assets/uploads/hook.png" alt="">
              <img class="container-img" src="/public/assets/uploads/container-and-rope.png" alt="">
            </div>
            <div class="d-lg-none d-block">
              <img src="/public/assets/uploads/hero-img-mobile.png" alt="">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- HERO BANNER END -->

    <!-- Why Choose Us Section Start -->
    <section class="why-choose py-160">
      <div class="container-fluid">
        <div>
          <div class="text-center">
            <h2 class="mb-64"> <span class="color-primary">One-stop logistics </span> provider, ensuring timely and
              <span class="color-primary">damage-free </span> deliveries to your exact destination.
            </h2>
          </div>
          <div class="why-choose-block">
            <div>
              <h3 class="mb-8"><span class="count" data-count="6">0</span>K+</h3>
              <p class="light-black">New Partners Every Year</p>
            </div>
            <div>
              <h3 class="mb-8"><span class="count" data-count="25">0</span>+</h3>
              <p class="light-black">Years of Field Experience</p>
            </div>
            <div>
              <h3 class="mb-8"><span class="count" data-count="9">0</span>K+</h3>
              <p class="light-black">Well Trained Staffs Worldwide</p>
            </div>
            <div>
              <h3 class="mb-8"><span class="count" data-count="100">0</span>K+</h3>
              <p class="light-black">Consignments Delivered</p>
            </div>
            <div>
              <h3 class="mb-8"><span class="count" data-count="5">0</span>M+</h3>
              <p class="light-black">Tones of Packages Delivered</p>
            </div>
            <div>
              <h3 class="mb-8"><span class="count" data-count="2">0</span>M+</h3>
              <p class="light-black">Countless Packages Shipped</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Why Choose Us Section End -->

    <!-- Our Benefit Section Start -->
    <section class="our-benefit-sec ">
      <div class="row row-gap-4 g-0">
        <div class="col-lg-3 col-md-4 col-6">
          <div class="our-benefit-text">
            <div class="title-text">
              <h3 class="white">01</h3>
            </div>
            <div class="hover-text">
              <h4 class="white mb-8">Efficient</h4>
              <p class="white">Felis ultrices diam tellus pellentesque ultrices. Augue magna egestas sed proin tortor
                mattis eget consequat varius. </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-6">
          <div class="our-benefit-text">
            <div class="title-text">
              <h3 class="white">02</h3>
            </div>
            <div class="hover-text">
              <h4 class="white mb-8">Scalable</h4>
              <p class="white">Felis ultrices diam tellus pellentesque ultrices. Augue magna egestas sed proin tortor
                mattis eget consequat varius. </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 d-md-block d-none">
          <div class="our-benefit-text">
            <div class="title-text">
              <h3 class="white">03</h3>
            </div>
            <div class="hover-text">
              <h4 class="white mb-8">Fast</h4>
              <p class="white">Felis ultrices diam tellus pellentesque ultrices. Augue magna egestas sed proin tortor
                mattis eget consequat varius. </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 d-lg-block d-none">
          <div class="our-benefit-text">
            <div class="title-text">
              <h3 class="white">04</h3>
            </div>
            <div class="hover-text">
              <h4 class="white mb-8">Reliable</h4>
              <p class="white">Felis ultrices diam tellus pellentesque ultrices. Augue magna egestas sed proin tortor
                mattis eget consequat varius. </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Our Benefit Section End -->

  <section class="our-service-sec mb-2 mt-2" style="background:#072D26;height:100px">

  </section>
  
 

    <!-- Booking Section Start -->
    <section class="booking-sec mb-0 ">
      <div class="container-fluid">
        <div class="row align-items-end justify-content-end">
          <div class="col-lg-5 offset-lg-1">
            <div class="booking-wrapper">
              <p class="white mb-32">Contact Us</p>
              <h3 class="white mb-48">Have questions?<br>Get in touch!</h3>
              <form action="#">
                <div class="row row-gap-4 align-items-center mb-48">
                  <div class="col-lg-6">
                    <input type="text" name="name" id="fname" class="form-control" required placeholder="First Name">
                  </div>
                  <div class="col-lg-6">
                    <input type="text" name="name" id="lname" class="form-control" required placeholder="Second Name">
                  </div>
                  <div class="col-lg-6">
                    <input type="email" name="email" id="email" class="form-control" required placeholder="Email">
                  </div>
                  <div class="col-lg-6">
                    <input type="tel" name="phone" id="phone" class="form-control" required placeholder="Phone">
                  </div>
                  <div class="col-lg-12">
                    <div class="">
                      <textarea class="form-control" name="message" id="message"
                        placeholder="Tell me what you want to ask..."></textarea>
                    </div>
                  </div>
                </div>
                <div class="cus-checkBox mb-48">
                  <input type="checkbox" id="remember">
                  <label for="remember">I agree with the site's privacy policy.</label>
                </div>
                <button type="submit" class="cus-btn-2">
                  <svg class="arr-2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                    fill="none">
                    <g clip-path="url(#clip0_11617_1383)">
                      <path
                        d="M19.8284 0.171647C19.6626 0.00586635 19.414 -0.0451101 19.1965 0.041921L0.36834 7.57308C0.152911 7.65925 0.00865304 7.86441 0.00037181 8.09632C-0.00787036 8.32819 0.121504 8.54308 0.330254 8.64433L7.75477 12.2451L11.3556 19.6697C11.4538 19.8722 11.6589 19.9999 11.8827 19.9999C11.8896 19.9999 11.8966 19.9998 11.9036 19.9995C12.1355 19.9913 12.3407 19.847 12.4268 19.6316L19.9581 0.803599C20.0451 0.585943 19.9941 0.337389 19.8284 0.171647ZM2.0349 8.16862L16.9812 2.19016L8.07383 11.0974L2.0349 8.16862ZM11.8313 17.9651L8.90246 11.926L17.8099 3.01875L11.8313 17.9651Z"
                        fill="#FAFAFA" />
                    </g>
                    <defs>
                      <clipPath>
                        <rect width="20" height="20" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                  <span class="text">Get a Quote</span>
                  <span class="circle"></span>
                  <svg class="arr-1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                    fill="none">
                    <g clip-path="url(#clip0_11617_1383)">
                      <path
                        d="M19.8284 0.171647C19.6626 0.00586635 19.414 -0.0451101 19.1965 0.041921L0.36834 7.57308C0.152911 7.65925 0.00865304 7.86441 0.00037181 8.09632C-0.00787036 8.32819 0.121504 8.54308 0.330254 8.64433L7.75477 12.2451L11.3556 19.6697C11.4538 19.8722 11.6589 19.9999 11.8827 19.9999C11.8896 19.9999 11.8966 19.9998 11.9036 19.9995C12.1355 19.9913 12.3407 19.847 12.4268 19.6316L19.9581 0.803599C20.0451 0.585943 19.9941 0.337389 19.8284 0.171647ZM2.0349 8.16862L16.9812 2.19016L8.07383 11.0974L2.0349 8.16862ZM11.8313 17.9651L8.90246 11.926L17.8099 3.01875L11.8313 17.9651Z"
                        fill="#FAFAFA" />
                    </g>
                    <defs>
                      <clipPath>
                        <rect width="20" height="20" fill="white" />
                      </clipPath>
                    </defs>
                  </svg>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Booking Section End -->

    <!-- FOOTER START -->
   <?php require 'public/includes/footer.inc.php' ?>
    <!-- FOOTER END -->


</body>

</html>