<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style6.css')}}">
    <link rel="stylesheet" href="{{asset('css/style7.css')}}">
    <link rel="stylesheet" href="{{asset('css/style8.css')}}">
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
            <h1>Contact US</h1>
            <div class="underline"></div>
        </div>
    </div>
    <hr class="line">


    <div class="contact-section">
        <h1>KEEP IN TOUCH!</h1>
        @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif


        <div class="contact-container">
        <form class="contact-form" action="{{ route('contact.send') }}" method="POST">
  @csrf
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Your Name" required>

            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" placeholder="Your Email" required>

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" placeholder="Phone">

            <label for="branch">Select Branch</label>
            <select id="branch" name="branch" required>
              <option value="">Select Branch</option>
              <option value="Rawalpindi">Rawalpindi</option>
            </select>

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Message" rows="5"></textarea>



            <button type="submit">SUBMIT</button>
          </form>

          <div class="contact-info">
            <img src="./Image/location.png" alt="" srcset="">
            <p class="address">69 A lalkurti<br>Rawalpindi, Pakistan</p>
            <h3>Our Branches</h3>
            <ul>
                <img src="./Image/phone.png" alt="" srcset="">
              <li class="lii">Rawalpindi 0300 0000000</li>
            </ul>
            <img src="./Image/email.png" alt="" srcset="">
            <p class="email">info@MCG.com.pk</p>
          </div>
        </div>
      </div>

      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3323.7328366769557!2d73.05539967613726!3d33.58628527333602!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38df9386d2613c87%3A0xed75760072633d04!2sMuscle%20Core%20Gym!5e0!3m2!1sen!2s!4v1739956323646!5m2!1sen!2s" width="1350" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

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
