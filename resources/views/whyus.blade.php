<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style6.css')}}">
    <link rel="stylesheet" href="{{asset('css/style7.css')}}">
    <title>Muscle Core Gym</title>
</head>
<body>
    <nav class="nav">
        <div class="navbar-container">
            <div class="navl">
            <img class="logo"src="{{asset('./images/mcg.jpg')}}" alt="" srcset="">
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
</div>
@auth
    <div class="navr">
        <ul class="menu">
            <li><a href="{{ route('account.logout') }}">Logout</a></li>
        </ul>
    </div>
@endauth


            <div class="toggle" id="mobile-menu">
               
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="menu-text">Menu</span>
            </div>
        </div>
    </nav>
    <div class="banner">
        <div class="overlay1"></div>
        <div class="banner-content">
            <h1>WHY Muscle Core Gym</h1>
            <div class="underline"></div>
        </div>
    </div>
    <hr class="line">
  <details>
    <summary>Our Model At Muscle Core Gym</summary>
    <p class="pp">Our model at Muscle Core Gym is anchored around two fundamental concepts.

        First, that a customized fitness program delivers better results for every individual.
        Second, that there is power in community. When athletes train together, in small groups, encouragement and camaraderie builds consistency.
        Our “Muscle Core Gym” concept is centered around member happiness and results. We are proud that we have become Pakistan’s fastest-growing personalized training and sports performance gym. We have pioneered a way to provide top-notch professional fitness training and a customized and personal approach to meeting fitness goals for a wide-array of clients, ranging from youth to retirees and fitness novices to professional athletes.
        
        Muscle Core Gym was founded on the success of a few clients and built on the successes of countless others. We hope you’ll become a part of our community of fitness enthusiasts and athletes and begin your own journey towards feeling “even better” by experiencing the Muscle Core Gym difference.
        
        </p>
  </details>
  <details>
    <summary>More Personalized Attention. Better Professional Expertise.</summary>
    <p class="pp">If you are ready to take the plunge right away, upon starting your membership, you will have a one-on-one initial training session to assess your movement competency in order to determine your initial training level.

        Then we design an effective bespoke fitness program just for you, a series of progressive workouts, which meet your specific goals around strength, balance, mobility, endurance, etc. Even if you have an old injury or chronic condition, not to worry. About a quarter of our members are typically in this situation and we’re experts at coaching you on your journey back to health. We also have a longstanding practice working with athletes, from high school to professionals, to improve their competitive fitness levels and up their game.
        
        Learn more about our training coaches.</p>
  </details>
  <details>
    <summary>We Believe In People Power. Yours & Ours</summary>
    <p class="pp">We are not just a gym. We are not a club. We are a welcoming community – in the heart, and with the heart of Pakistan.

        That means everyone at Muscle Core Gym knows everyone else on a first name basis (and we worry about you if you miss your training session). We truly care. You are not a number. You are a valued member of our family. Whether you are a fitness newbie, a play-hard, work-hard busy professional or a high school athlete, we treat everyone with respect. We are non-judgmental and highly inclusive.
        
        From our trainers to our members, we cultivate a positive and supportive culture. Our members tell us that we are organized, focused, efficient, high-quality and committed.  And energized, motivating, encouraging, flexible and supportive. But we’re particularly proud that they also say we’re caring, passionate, fun and friendly.</p>
  </details>

  <div class="container">
    <div class="info-section">
        <h2>Muscle Core Gym</h2>
        <p>Muscle Core Gym is the best gym for ladies & gents located in Rawalpindi, Pakistan. A top-notch health fitness club with experienced trainers & latest gym equipment.</p>
        <h3>Follow Us</h3>

        <div class="social-icons">
            <a href="#"><img  src="{{ asset('./images/facebook.png') }}" alt="" srcset=""></i></a>
            <a href="#"><img src="{{ asset('./images/youtube.png') }}" alt="" srcset=""></i></a>
            <a href="#"><img src="{{ asset('./images/insta.png') }}" alt="" srcset=""></i></a>
            <a href="#"><img src="{{ asset('./images/linkedin.png') }}" alt="" srcset=""></i></a>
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
</body>
</html>