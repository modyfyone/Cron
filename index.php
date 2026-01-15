<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Title</title>
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.6.0/css/all.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<section class="banner">
  <nav class="menu">
    <a href="#">Кейсы</a>
    <a href="#">Компания</a>
    <a href="#">Услуги</a>
    <a href="#">Контакты</a>
  </nav>
  <div class="dots" id="dots">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <img class="vector" src="vector.png" alt="vector">
  <div class="main-detail-text">
    <h1>IT CRON</h1>
    <p class="anons">Проектно-продуктовый подход <br> к оказанию IT-услуг</p>
  </div>
  <div class="falling-elements">
    <div class="falling-item"><span class="square"></span></div>
    <div class="falling-item"><span class="square_2"></span></div>
    <div class="falling-item"><span class="square_3"></span></div>
  </div>
  <!-- mobile -->
  <div class="hamburger" id="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <nav class="mobile-menu" id="mobileMenu">
    <a href="#">Кейсы</a>
    <a href="#">Компания</a>
    <a href="#">Услуги</a>
    <a href="#">Контакты</a>
  </nav>
  <div class="social-links">
    <a href="#" class="social-icon"><i class="fa-brands fa-facebook"></i></a>
    <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
    <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
    <a href="#" class="social-icon"><i class="fab fa-telegram"></i></a>
  </div>
</section>

<style>
  @font-face {
    font-family: 'Geometria';
    src: url('geometria_medium.otf') format('OpenType');
  }

  @font-face {
    font-family: 'Gotham Pro';
    src: url('gothampro_black.ttf') format('truetype');
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .banner {
    position: relative;
    width: 100%;
    max-width: 1920px;
    margin: 0 auto;
    background: url(main.jpg);
    background-repeat: no-repeat;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
  }

  .banner h1 {
    font-family: Gotham Pro;
    font-weight: 900;
    font-size: 200px;
    line-height: 120%;
    vertical-align: middle;

  }

  .menu {
    position: relative;
    width: 50%;
    top: 80px;
    left: 10em;
    display: flex;
    gap: 30px;
    font-size: 24px;
    font-weight: 400;
    font-family: Geometria;
    text-transform: uppercase;
  }

  .menu a {
    color: white;
    text-decoration: none;
    transition: color 0.3s;

  }

  .menu a:hover {
    color: #fb6542;
  }

  .dots {
    position: absolute;
    top: 72px;
    right: 120px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    cursor: default;
    transform: rotate(90deg);
  }

  .dots span {
    width: 10px;
    height: 10px;
    background-color: white;
    border-radius: 50%;
    transition: transform 0.3s ease, background 0.3s ease, scale 0.3s ease;
  }

  .dots:hover span {
    background: #fb6542;
    transform: translateY(-5px);
  }

  .dots:hover {
    transform: rotate(450deg);
    transition: transform 2s ease, background 2s ease;
  }

  .dots span:nth-child(1) {
    transition-delay: 0.1s;
  }

  .dots span:nth-child(2) {
    transition-delay: 0.2s;
  }

  .dots span:nth-child(3) {
    transition-delay: 0.3s;
  }

  .hamburger {
    display: none;
    position: absolute;
    top: 20px;
    right: 20px;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
  }

  .hamburger span {
    width: 30px;
    height: 4px;
    background-color: white;
    border-radius: 2px;
    transition: 0.3s;
  }

  .mobile-menu {
    position: absolute;
    top: 80px;
    right: 20px;
    background-color: rgba(0, 0, 0, 0.8);
    padding: 15px;
    border-radius: 10px;
    flex-direction: column;
    gap: 15px;
    display: none;
    z-index: 100;
  }

  .mobile-menu a {
    color: white;
    text-decoration: none;
    font-size: 1.1em;
  }

  .mobile-menu.active {
    display: flex;
  }

  .social-links {
    position: absolute;
    bottom: 65px;
    right: 100px;
    display: flex;
    gap: 30px;
  }

  .social-icon {
    width: 72px;
    height: 72px;
    background-color: rgba(255, 255, 255, 1);
    color: #000000;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    text-decoration: none;
    font-size: 1.8em;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.3s;
  }

  .social-icon:hover {
    background-color: #fb6542;
    transform: scale(1.2);
    color: white;
  }

  .main-detail-text {
    margin: 24em 0 20em 52em;
  }

  .main-detail-text p {
    font-family: Geometria;
    font-weight: 500;
    font-size: 48px;
    line-height: 140%;
  }

  .vector {
    max-width: 100%;
    position: absolute;
    margin: 16rem 32rem;
  }

  @media (max-width: 820px) {
    .menu {
      display: none;
    }

    .dots {
      display: none;
    }

    .hamburger {
      display: flex;
    }

    .social-links {
      bottom: 15px;
      right: 15px;
      gap: 10px;
    }

    .social-icon {
      width: 36px;
      height: 36px;
      font-size: 0.7em;
    }

    .main-detail-text {
      margin: 13em 0px 10em 1em;
    }

    .banner {
      background-position: top;
    }

    .banner h1 {
      font-size: 110px;
    }

    .main-detail-text p {
      font-size: 28px;
    }

    .vector {
      display: none;
    }
  }

  @media (min-width: 821px) and (max-width: 1199.98px) {
    .menu {
      display: none;
    }

    .dots {
      display: none;
    }

    .hamburger {
      display: flex;
    }

    .social-links {
      bottom: 15px;
      right: 15px;
      gap: 10px;
    }

    .social-icon {
      width: 36px;
      height: 36px;
      font-size: 0.7em;
    }

    .main-detail-text {
      margin: 16em 0px 10em 34em;
    }

    .banner {
      background-position: top;
    }

    .banner h1 {
      font-size: 110px;
    }

    .main-detail-text p {
      font-size: 28px;
    }

    .vector {
      max-width: 100%;
      position: absolute;
      margin: 4rem 28rem;
      height: 50%;
    }
  }



  .falling-elements {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
  }

  .falling-item {
    position: absolute;
    font-size: 32px;
    user-select: none;
    opacity: 0;
    animation: fallAndStop 2.2s ease-out forwards;
  }

  .falling-item:nth-child(1) {
    margin: -7em 7em;
    animation-delay: 0.3s;
  }

  .falling-item:nth-child(2) {
    margin: 12em 30em;
    transform: translateX(-50%);
    animation-delay: 0.6s;
  }

  .falling-item:nth-child(3) {
    margin: -2em 45em;
    animation-delay: 0.9s;

  }

  @keyframes fallAndStop {
    0% {
      transform: translateY(-100vh) rotate(0deg);
      opacity: 0;
    }

    15% {
      opacity: 1;
    }

    100% {
      transform: translateY(calc(50vh - 16px)) rotate(360deg);
      opacity: 1;
    }
  }

  .square {
    border: 5px solid;
    width: 50px;
    height: 50px;
    display: block;
    transform: rotate(8deg);
  }

  .square_2 {
    border: 5px solid;
    width: 50px;
    height: 50px;
    display: block;
    transform: rotate(45deg);
  }

  .square_3 {
    border: 2px solid;
    width: 25px;
    height: 25px;
    display: block;
    transform: rotate(45deg);
  }

  @media (max-width: 1280px) {
    .falling-item:nth-child(1) {
      margin: -11em 5em;
      animation-delay: 0.3s;
    }

    .falling-item:nth-child(2) {
      margin: 8em 1em;
      transform: translateX(-50%);
      animation-delay: 0.6s;
    }

    .falling-item:nth-child(3) {
      margin: -4em 11em;
      animation-delay: 0.9s;
    }
  }
</style>

<script>
  const hamburger = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  hamburger.addEventListener('click', function() {
    mobileMenu.classList.toggle('active');
  });
  document.addEventListener('click', function(e) {
    if (!hamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
      mobileMenu.classList.remove('active');
    }
  });
</script>

</html>