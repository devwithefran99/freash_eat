<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,100..900;1,100..900&family=Public+Sans:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Zen+Dots&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- slick js -->
      <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Fresheat</title>
    <link rel="website icon" type="png" href="{{ asset('img/titleIcon.svg') }}">
  </head>
  <body>
        <header>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="header-contact d-flex align-items-center">
                            <span><i class="fas fa-phone-volume    "></i></span>
                            <a href="#">+8801585742643</a>
                        </div>
                    </div>
                    <div class="col-lg-6"></div>
                    <div class="col-lg-3">
                        <div class="header-social">
                          <ul class="d-flex">
                          <li>Follow Us</li>
                          <li><a href="#"><i class="fab fa-facebook-f "></i></a></li>
                          <li><a href="#"><i class="fab fa-instagram "></i></a></li>
                          <li><a href="#"><i class="fab fa-linkedin-in    "></i></a></li>
                          <li><a href="#"><i class="fab fa-youtube "></i></a></li>
                          </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light ">
          <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.svg') }}" alt=""></a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

              <ul class="navbar-nav mx-auto primary-menu">
                <li><a class="active" href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('menu') }}">Menu</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('book') }}">Reservation</a></li>
              </ul>

              <div class="nav-info d-flex">
                <div class="nav-icon"><a href="#"><span><i class="fas fa-shopping-cart    "></i></span></a></div>
                <a class="btn btn-primary" href="{{ route('book') }}">Reservation <span><i class="fas fa-arrow-right"></i></span></a>
              </div>

            </div>
          </div>
        </nav>

         <!-- ✅ Subscription Modal -->

         <section>
             <div class="modal fade popup" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content p-3">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="subscribeLabel">Subscribe to Our Newsletter</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Get weekly updates, offers directly to your inbox!</p>

          <form id="subscribeForm">
            <div class="mb-3">
              <input type="email" class="form-control" id="subEmail" placeholder="Enter your email" required>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" id="dontShowAgain">
              <label class="form-check-label" for="dontShowAgain">Don't show this popup again</label>
            </div>
            <button class="btn btn-primary w-100" type="submit">Subscribe</button>
          </form>
        </div>
      </div>
    </div>
  </div>
 </section>

<!-- ✅ Subscription Modal end ================ -->


    
    @yield('main')
    <!-- Optional   JavaScript -->
    <!-- Popper.js first, then Bootstrap JS -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script>
        const Toast = Swal.mixin({
          toast: true,
          position: "top-end",
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
          }
        });
     </script>
     @if (session()->has('msg'))
       <script>
         Toast.fire({
          icon: `{{ session('msg')['icon'] ?? 'success' }}`,
          title: `{{ session('msg')['res'] ?? 'Your order has been placed successfully' }}`
        });
     </script>
     @endif
     






    <!-- jQuery -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
      <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Slick JS -->
      <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
     
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js" integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
     <script src="{{ asset('js/main.js') }}"></script>

    
<footer class="footer-section">
  <div class="container">
      <div class="row">

          <div class="col-lg-3">
              <div class="footer-content">
                  <img class="mb-4" src="{{ asset('img/logoWhite.svg') }}" alt="">
                  <p>Phasellus ultricies aliquam volutpat ullamcorper laoreet neque, a lacinia curabitur lacinia mollis</p>
                  <div class="footer-social">
                      <ul class="d-flex">
                          <li><a href="#"><i class="fab fa-facebook-f "></i></a></li>
                          <li><a href="#"><i class="fab fa-instagram "></i></a></li>
                          <li><a href="#"><i class="fab fa-linkedin-in    "></i></a></li>
                          <li><a href="#"><i class="fab fa-youtube "></i></a></li>
                      </ul>
                  </div>
              </div>
          </div>

          <div class="col-lg-3">
              <div class="quick-links">
                  <h4>Quick Links</h4>
                  <ul>
                      <li><a href="#"> About Us</a></li>
                      <li><a href="#"> Our Gallery</a></li>
                      <li><a href="#"> Our Blogs</a></li>
                      <li><a href="#"> FAQ’S</a></li>
                      <li><a href="#"> Contact Us</a></li>
                  </ul>
              </div>
          </div>

          <div class="col-lg-3">
              <div class="quick-links">
                  <h4>Our Menu</h4>
                  <ul>
                      <li><a href="#"> Burger King</a></li>
                      <li><a href="#"> Pizza king</a></li>
                      <li><a href="#"> Fresh Food</a></li>
                      <li><a href="#"> Vegetable</a></li>
                      <li><a href="#"> Desserts</a></li>
                  </ul>
              </div>
          </div>

          <div class="col-lg-3">
              <div class="footer-contact">
                  <h4>Contact Us</h4>
                  <ul>
                      <li>Monday – Friday: <span>8am – 4pm</span></li>
                      <li>Saturday: <span>8am – 12pm</span></li>
                  </ul>
              </div>
          </div>

      </div>
  </div>
</footer>
<section class="footer-bottom">
    <div class="container">
        <div class="row">
            <div class="col footer-dev">
               <p>© 2026 | All Rights Reserved.Powered by<a href="#"><span><i class="fa-solid fa-code"></i> devwithefran</span></a> </p>
            </div>
        </div>
    </div>
</section>
    

  </body>
</html>