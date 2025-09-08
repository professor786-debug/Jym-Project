<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muscle Core Gym</title>
    <link rel="stylesheet" href="{{ asset('css/style6.css') }}">

    <style>
        @keyframes change {
            0% { background-image: url('{{ asset('images/GYM.jpg') }}'); }
            50% { background-image: url('{{ asset('images/gym2.jpg') }}'); }
            100% { background-image: url('{{ asset('images/gym3.jpg') }}'); }
        }

        .middle {
            height: 860px;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            animation: change 10s infinite ease-in-out;
        }
    </style>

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
</div>
<div class="toggle" id="mobile-menu">

                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="menu-text">Menu</span>
            </div>
        </div>
    </nav>

    <div class="middle" style="background-image: url('{{ asset('images/GYM.jpg') }}');">
        <div class="typing-container">
            <div class="typing-text"></div>
        </div>
        </div>
    </div>
    <hr class="line">
    <div class="lmid">
    <h2 >Our Process</h2>
        <div class="process-container">
            <div class="pbox">
                <div class="icon">
                    <img class="image" src="{{ asset('images/analysis.png') }}" alt="" srcset="">
                </div>
                <p>ANALYZE YOUR GOAL</p>
            </div>
            <div class="pbox">
                <div class="icon">
                    <img class="image" src="{{ asset('images/workhard.png') }}" alt="" srcset="">
                </div>
                <p>WORK HARD ON IT</p>
            </div>
            <div class="pbox">
                <div class="icon">
                    <img class="image" src="{{ asset('images/improve.png') }}" alt="" srcset="">
                </i></div>
                <p>IMPROVE YOU</p>
            </div>
            <div class="pbox">
                <div class="icon">
                    <img class="image" src="{{ asset('images/goals.png') }}" alt="" srcset="">
                </i></div>
                <p>ACHIEVE GOALS</p>
            </div>
        </div>
        </div>
        <div class="stats-container">
            <div class="sbox">
                <img class="img1" src="{{ asset('images/branches.png') }}" alt="" srcset="">
                <h2>1</h2>
                <p>Branches</p>
            </div>
            <div class="sbox">
                <img class="img1" src="{{ asset('images/machines.png') }}" alt="" srcset="">
                <h2>50+</h2>
                <p>Machines</p>
            </div>
            <div class="sbox">
                <img class="img1" src="{{ asset('images/trainer.png') }}" alt="" srcset="">
                <h2>4</h2>
                <p>Trainers</p>
            </div>
            <div class="sbox">
                <img class="img1" src="{{ asset('images/clients.png') }}" alt="" srcset="">
                <h2>1200+</h2>
                <p>Clients</p>
            </div>
        </div>

        <section class="ready-section">
  <h2>
    <span class="typewriter">🔽 READY TO GET STARTED? 🔽</span>
  </h2>
</section>

        <hr class="line">

        <div class="ainfo">

            <div class="binfo">
                <div class="text">
                    <h2>Equipment</h2>
                    <p>At Structure Health & Fitness, we are dedicated to transforming your fitness aspirations into reality. Our range of fitness equipment is meticulously designed to cater to all your exercise needs, whether you’re a beginner or a seasoned athlete...</p>
                </div>
                <div class="im">
                    <img   src="{{ asset('images/GYM.jpg') }}" alt="Gym Equipment"  >


                </div>
            </div>

            <div class="finfo" id="comm">
                <div class="im" >
                    <img  id="#im3" src="{{ asset('./images/gym3.jpg') }}" alt="Gym Community"  >

                </div>
                <div class="text" id="community">
                    <h2>Community Cares</h2>
                    <p>Welcome to our vibrant gym community, where support is the foundation of our fitness journey. Join us to experience a welcoming atmosphere filled with like-minded individuals...</p>
                </div>
            </div>

            <div class="binfo">
                <div class="text">
                    <h2>Live the Fit Life</h2>
                    <p>Discover a lifestyle that goes beyond workouts—where health, confidence, and personal growth are part of every rep. Our gym community inspires lifelong habits through shared commitment and lasting encouragement</p>
                </div>
                <div class="im">

                    <img src="{{ asset('./images/GYM.jpg')}}" alt="Gym Equipment">
                </div>
            </div>

          <div class="finfo" id="comm">
    <div class="im">
        <img id="#im4" src="{{asset('./images/gym4.jpg')}}" alt="Gym Motivation">
    </div>
    <div class="text" id="community">
        <h2>Stronger Together</h2>
        <p>Step into an environment where motivation is contagious and progress is celebrated. Our gym community thrives on shared goals, uplifting energy, and powerful connections that push you beyond limits...</p>
    </div>
</div>
</div>



       <div class="ann">
      <section id="faq" style="padding: 60px 20px; background-color: transparent; color: #fff; margin-top : 20px; margin-bottom: 10px;">
  <h2 style="text-align: center; margin-bottom: 50px; font-size: 2em; font-weight: bold; padding: 10px;">
    Customer Support – FAQs
  </h2>
  <div class="faq-container">
    <div class="faq-item">
      <div class="faq-question">
        What are the gym timings?
        <span class="faq-toggle">+</span>
      </div>
      <div class="faq-answer">
      Monday 06:00 AM - 11:00 PM <br>
Tuesday 06:00 AM - 11:00 PM <br>
Wednesday 06:00 AM - 11:00 PM <br>
Thursday 06:00 AM - 11:00 PM <br>
Friday 06:00 AM - 11:00 PM <br>
Saturday 09:00 AM - 10:00 PM <br>
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        Do you offer personal training?
        <span class="faq-toggle">+</span>
      </div>
      <div class="faq-answer">
        Yes, we offer personal training sessions with our certified trainers.
      </div>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        Are there separate facilities for ladies?
        <span class="faq-toggle">+</span>
      </div>
      <div class="faq-answer">
        Absolutely! We have a dedicated ladies-only section to ensure privacy and comfort.
      </div>
    </div>
  </div>

<br>

<hr class="line" style="width : 1245px">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.7328366769557!2d73.05539967613726!3d33.58628527333602!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38df9386d2613c87%3A0xed75760072633d04!2sMuscle%20Core%20Gym!5e0!3m2!1sen!2s!4v1739956323646!5m2!1sen!2s" width="1245" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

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
