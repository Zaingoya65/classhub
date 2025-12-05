<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Merriweather+Sans:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,300,300italic,400italic,700,700italic" rel="stylesheet" type="text/css" />
    <!-- SimpleLightbox plugin CSS-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/SimpleLightbox/2.1.0/simpleLightbox.min.css" rel="stylesheet" />
    <!-- Custom CSS (only what can't be done with Bootstrap) -->
    <style>
      html {
        height: 100%;
        scroll-padding-top: calc(4.5rem - 1px);
      }

      body {
        width: 100%;
        height: 100%;
        font-family: 'Merriweather', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
      }

      h1,
      h2,
      h3,
      h4 {
        font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
      }

      .page-section {
        padding: 8rem 0;
      }

      .text-white-75 {
        color: rgba(255, 255, 255, 0.75) !important;
      }

      .btn-xl {
        padding: 1.25rem 2.25rem;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        border-radius: 10rem;
      }

      hr.divider {
        height: 0.2rem;
        max-width: 3.25rem;
        margin: 1.5rem auto;
        background-color: #f4623a;
        opacity: 1;
      }

      hr.divider-light {
        background-color: #fff;
      }

      #mainNav {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        background-color: #fff;
        transition: background-color 0.2s ease;
      }

      #mainNav .navbar-brand {
        font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
        font-weight: 700;
        color: #212529;
      }

      #mainNav .navbar-nav .nav-item .nav-link {
        color: #6c757d;
        font-family: 'Merriweather Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.75rem 0;
      }

      #mainNav .navbar-nav .nav-item .nav-link:hover,
      #mainNav .navbar-nav .nav-item .nav-link:active {
        color: #f4623a;
      }

      #mainNav .navbar-nav .nav-item .nav-link.active {
        color: #f4623a !important;
      }

      @media (min-width: 992px) {
        #mainNav {
          box-shadow: none;
          background-color: transparent;
        }

        #mainNav .navbar-brand {
          color: rgba(255, 255, 255, 0.7);
        }

        #mainNav .navbar-brand:hover {
          color: #fff;
        }

        #mainNav .navbar-nav .nav-item .nav-link {
          color: rgba(255, 255, 255, 0.7);
          padding: 0 1rem;
        }

        #mainNav .navbar-nav .nav-item .nav-link:hover {
          color: #fff;
        }

        #mainNav .navbar-nav .nav-item:last-child .nav-link {
          padding-right: 0;
        }

        #mainNav.navbar-shrink {
          box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
          background-color: #fff;
        }

        #mainNav.navbar-shrink .navbar-brand {
          color: #212529;
        }

        #mainNav.navbar-shrink .navbar-brand:hover {
          color: #f4623a;
        }

        #mainNav.navbar-shrink .navbar-nav .nav-item .nav-link {
          color: #212529;
        }

        #mainNav.navbar-shrink .navbar-nav .nav-item .nav-link:hover {
          color: #f4623a;
        }
      }

      header.masthead {
        padding-top: 10rem;
        padding-bottom: calc(10rem - 4.5rem);
        background: linear-gradient(to bottom, rgba(92, 77, 66, 0.8) 0%, rgba(92, 77, 66, 0.8) 100%), url("/images/bg-masthead.jpg");
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: scroll;
        background-size: cover;
      }

      header.masthead h1 {
        font-size: 2.25rem;
      }

      @media (min-width: 992px) {
        header.masthead {
          height: 100vh;
          min-height: 40rem;
          padding-top: 4.5rem;
          padding-bottom: 0;
        }

        header.masthead p {
          font-size: 1.15rem;
        }

        header.masthead h1 {
          font-size: 3rem;
        }
      }

      @media (min-width: 1200px) {
        header.masthead h1 {
          font-size: 3.5rem;
        }
      }
    </style>
  </head>
  <body id="page-top">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav">
      <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="{{url('/')}}">ClassHub</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
          <ul class="navbar-nav ms-auto my-2 my-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="{{route('register')}}">Register</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="{{route('login')}}">Sign In</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- Masthead-->
    <header class="masthead">
      <div class="container px-4 px-lg-5 h-100">
        <div class="row gx-4 gx-lg-5 h-100 align-items-center justify-content-center text-center">
          <div class="col-lg-8 align-self-end">
            <h1 class="text-white fw-bold">Your Favorite Place for Free Class Mates Hub</h1>
            <hr class="divider" />
          </div>
          <div class="col-lg-8 align-self-baseline">
            <p class="text-white-75 mb-5">Start with @ClassHub, help you to build better Futuristic. Just Register youself and start using, no strings attached!, and you can find your class mates and join them.</p>
            <a class="btn btn-primary btn-xl" style="background-color: #f4623a;" href="{{route('register')}}">Register Yourself</a>
          </div>
        </div>
      </div>
    </header>
    <!-- About-->
    <section class="page-section" id="about" style="background-color: #f4623a;">
      <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
          <div class="col-lg-8 text-center">
            <h2 class="text-white mt-0">We've got what you need!</h2>
            <hr class="divider divider-light" />
            <p class="text-white-75 mb-4">Lets Start with ClassHub, it has everything you need to get your class mates and join them in no time!</p>
            <a class="btn btn-light btn-xl" href="{{route('register')}}">Get Started!</a>
          </div>
        </div>
      </div>
    </section>
    <!-- Services-->
    <section class="page-section" id="services">
      <div class="container px-4 px-lg-5">
        <h2 class="text-center mt-0">Why Choose ClassHub?</h2>
        <hr class="divider" />
        <div class="row gx-4 gx-lg-5">
          <div class="col-lg-3 col-md-6 text-center">
            <div class="mt-5">
              <div class="mb-2">
                <i class="bi-gem fs-1 " style="color:  #f4623a"></i>
              </div>
              <h3 class="h4 mb-2">Free and Open Source</h3>
              <p class="text-muted mb-0">ClassHub is free and open source, you can use it for free and modify it as you like!</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 text-center">
            <div class="mt-5">
              <div class="mb-2">
                <i class="bi-laptop fs-1 " style="color:  #f4623a"></i>
              </div>
              <h3 class="h4 mb-2">No Strings Attached</h3>
              <p class="text-muted mb-0">All dependencies are kept current to keep things fresh.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 text-center">
            <div class="mt-5">
              <div class="mb-2">
                <i class="bi-globe fs-1" style="color:  #f4623a"></i>
              </div>
              <h3 class="h4 mb-2">Ready to Publish</h3>
              <p class="text-muted mb-0">You can use this design as is, or you can make changes!</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 text-center">
            <div class="mt-5">
              <div class="mb-2">
                <i class="bi-heart fs-1 " style="color:  #f4623a"></i>
              </div>
              <h3 class="h4 mb-2">Made with Love</h3>
              <p class="text-muted mb-0">Is it really open source if it's not made with love?</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Footer-->
    <footer class="bg-dark text-light pt-2 pb-4">
      <div class="container">
        <hr class="my-4 bg-secondary">
        <div class="row align-items-center text-white" style="font-size: 10px;">
          <div class="col-md-6 text-center text-md-start">
            <p class="mb-0"> &copy; {{ date('Y') }} ClassHub. All rights reserved. </p>
          </div>
          <div class="col-md-6 text-center text-md-end">
            <ul class="list-inline mb-0">
              <li class="list-inline-item">
                <a href="#" class="text-white text-decoration-none">Privacy Policy</a>
              </li>
              <li class="list-inline-item mx-3">|</li>
              <li class="list-inline-item">
                <a href="#" class="text-white text-decoration-none">Terms of Service</a>
              </li>
              <li class="list-inline-item mx-3">|</li>
              <li class="list-inline-item">
                <a href="#" class="text-white text-decoration-none">Cookie Policy</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
    <!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      window.addEventListener('DOMContentLoaded', event => {
        // Navbar shrink function
        var navbarShrink = function() {
          const navbarCollapsible = document.body.querySelector('#mainNav');
          if (!navbarCollapsible) {
            return;
          }
          if (window.scrollY === 0) {
            navbarCollapsible.classList.remove('navbar-shrink')
          } else {
            navbarCollapsible.classList.add('navbar-shrink')
          }
        };
        // Shrink the navbar 
        navbarShrink();
        // Shrink the navbar when page is scrolled
        document.addEventListener('scroll', navbarShrink);
        // Activate Bootstrap scrollspy on the main nav element
        const mainNav = document.body.querySelector('#mainNav');
        if (mainNav) {
          new bootstrap.ScrollSpy(document.body, {
            target: '#mainNav',
            rootMargin: '0px 0px -40%',
          });
        };
        // Collapse responsive navbar when toggler is visible
        const navbarToggler = document.body.querySelector('.navbar-toggler');
        const responsiveNavItems = [].slice.call(document.querySelectorAll('#navbarResponsive .nav-link'));
        responsiveNavItems.map(function(responsiveNavItem) {
          responsiveNavItem.addEventListener('click', () => {
            if (window.getComputedStyle(navbarToggler).display !== 'none') {
              navbarToggler.click();
            }
          });
        });
      });
    </script>
    <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    
  </body>
</html>