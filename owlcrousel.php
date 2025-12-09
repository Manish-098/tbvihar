<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Owl Crousel</title>
  
  <style>
    .owl-carousel img {
      width: 100%;
      border-radius: 10px;
    }

    .owl-nav {
      display: flex;
      justify-content: center;
      margin-top: 15px;
    }

    .owl-nav button.owl-prev,
    .owl-nav button.owl-next {
      background: #000;
      color: #fff !important;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 10px;
      cursor: pointer;
    }
  </style>

</head>

<body>
  <div class="owl-carousel">
    <div><img src="./assets/img/Activities/hunger20251.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20252.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20253.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20254.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20255.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20256.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20257.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20258.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger20259.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger202510.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger202511.jpeg" alt=""></div>
    <div><img src="./assets/img/Activities/hunger202512.jpeg" alt=""></div>
  </div>

  <script>
    $(document).ready(function() {
      $(".owl-carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        autoplay: true,
        autoplayTimeout: 2000,
        navText: ['&#10094;', '&#10095;'],
        responsive: {
          0: {
            items: 1
          },
          600: {
            items: 2
          },
          1000: {
            items: 3
          }
        }
      });
    });
  </script>

</body>

</html>