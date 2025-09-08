<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style6.css') }}">
    <link rel="stylesheet" href="{{asset('css/style9.css')}}">
    <title>Document</title>
</head>
<body>
<nav class="nav">
        <div class="navbar-container">
            <div class="navl">
            <img class="logo" src="{{ asset('images/mcg.jpg') }}" alt="Image">
                <ul class="menu">
                    <li><a href="/">Home</a></li>
                               @auth
    @if(Auth::user()->role === 'customer')
        <li><a href="{{ route('account.dashboard') }}">Dashboard</a></li>
    @endif
@endauth  
                              @auth
    @if(Auth::user()->role === 'trainer')
        <li><a href="{{ route('trainer.dashboard') }}">Dashboard</a></li>
    @endif
@endauth  
                    <li><a href="/services">Services</a></li>
                    <li><a href="/whyus">Why us</a></li>
                    <li><a href="/contact">Contact</a></li>
                    
                </ul>
            </div>

            <div class="navr">
    <ul class="menu">
        @guest
            <li><a href="{{ route('account.login') }}">Login</a></li>
            <li><a href="{{ route('account.register') }}" class="signup">Signup</a></li>
        @endguest
    </ul>
    <div class="toggle" id="mobile-menu">

                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="menu-text">Menu</span>
            </div>
        </div>
    </nav>
 

        

        <div class="grid-container">
    <div class="text-block">
      <h1>STRENGTH WORKOUT</h1>
      <p>Strength training, often known as strength workout, is the practice of performing physical exercises that are intended to increase strength and endurance. It is frequently related with weight lifting.</p>
    </div>
    <div class="image-block">
      <img src="{{ asset('images/gym2.jpg') }}" alt="Strength Workout">
    </div>
    <div class="image-block">
      <img src="{{ asset('images/gym3.jpg') }}" alt="Yoga Classes">
    </div>
    <div class="text-block">
      <h1>YOGA CLASSES</h1>
      <p>Yoga is a practice that involves both the mind and the body. Yoga approaches vary in how they mix physical postures, breathing techniques, meditation, and relaxation. Movement, meditation, and breathing practices are used to promote mental and physical well-being.</p>
    </div>
    <div class="text-block">
      <h1>CROSS FIT</h1>
      <p>Cross Fit is a strength and conditioning workout that consists of functional movement performed at a high intensity level. It is a type of high intensity interval training. These are acts that you do in your daily life, such as crouching, tugging, pushing, and so on.</p>
    </div>
    <div class="image-block">
      <img src="{{ asset('images/gym2.jpg') }}" alt="Strength Workout">
    </div>
    <div class="image-block">
      <img src="{{ asset('images/gym3.jpg') }}" alt="Yoga Classes">
    </div>
    <div class="text-block">
      <h1>CARDIO</h1>
      <p>Cardio is any sort of exercise that raises your heart rate and maintains it for an extended amount of time. As you begin to breathe faster and more deeply, your respiratory system will begin to work harder. Jumping rope, running stairs, walking, rowing, bicycling, and endurance training are all great cardio workouts for losing weight.

</p>
    </div>

  </div>
  <br>


  <div class="container">
        <div class="info-section">
            <h2>Muscle Core Gym</h2>
            <p>Muscle Core Gym is the best gym for ladies & gents located in Rawalpindi, Pakistan. A top-notch health fitness club with experienced trainers & latest gym equipment.</p>
            <h3>Follow Us</h3>

            <div class="social-icons">
                <a href="#"><img  src="{{ asset('images/facebook.png') }}" alt="" srcset=""></i></a>
                <a href="#"><img src="{{ asset('images/youtube.png') }}" alt="" srcset=""></i></a>
                <a href="#"><img src="{{ asset('images/insta.png') }}" alt="" srcset=""></i></a>
                <a href="#"><img src="{{ asset('images/linkedin.png') }}" alt="" srcset=""></i></a>
            </div>
        </div>

        <div class="links-section">
            <h2>Useful Links</h2>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">Classes</a></li>
                <li><a href="#">Trainers</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact Us</a></li>

            </ul>
        </div>

        <div class="hours-section">
            <h2>Opening Hours</h2>
            <div class="branches">
                <span>Rawalpindi</span>

            </div>
            <ul class="timing">
                <li>Monday 06:00 AM - 11:00 PM</li>
                <li>Tuesday 06:00 AM - 11:00 PM</li>
                <li>Wednesday 06:00 AM - 11:00 PM</li>
                <li>Thursday 06:00 AM - 11:00 PM</li>
                <li>Friday 06:00 AM - 11:00 PM</li>
                <li>Saturday 09:00 AM - 10:00 PM</li>
            </ul>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
         document.querySelectorAll('.faq-question').forEach(item => {
    item.addEventListener('click', () => {
      const parent = item.parentElement;
      parent.classList.toggle('active');
    });
  });
    </script>
</body>
</html>

