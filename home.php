<?php
require 'system/php_func/func.class.php';
require 'inc/optionrank.php';
?>
  <?php $pageTitle = $open_DB_Class->servername . ' | A Free Online Game'; ?>
  <?php require 'system/header.php'; ?>

  <section class="hero">
    <video class="bg-video" autoplay muted loop playsinline poster="images/logo/bg-chaos.png">
      <source src="images/logo/header_vid.webm" type="video/webm">
    </video>
    <div class="content">
      <img src="images/logo/logo.png" alt="<?php echo $open_DB_Class->servername; ?>" style="height:72px; width:auto; margin-bottom:12px; filter: drop-shadow(0 4px 24px rgba(0,0,0,0.6));">
      <h1>server &Easy & Conquer[3D]</h1>
      <p>Relive the old-school Conquer experience with modern events, quests, and quality-of-life features. Hundreds of players online!</p>
      <div class="actions">
        <a class="btn btn-primary-modern" href="join">Create Account</a>
        <a class="btn btn-ghost" href="download">Download Client</a>
        <a class="btn btn-ghost" href="ranking">View Rankings</a>
    </div>
  </div>
  </section>
<div class="main-content-wrapper">
  <main id="main-content">
    <div class="content-center">
      <div class="news">
          <h1>Top Game</h1>
      </div>
        <?php
          $open_class->rank_func();
        ?>
    </div>

    <!-- End Conquer Points Rank -->

</div>

    <div class="section-spacer"></div>
  </div>
</div>

    <section class="section">
      <div class="container-modern">
        <h2 class="section-title">Actively Developed</h2>
        <div class="feature-cards">
          <div class="feature-card">
            <h3>Custom Client</h3>
            <p>Bug fixes, QoL upgrades, unlocked FPS, anti-aliasing, custom resolutions and much more.</p>
          </div>
          <div class="feature-card">
            <h3>Events & Quests</h3>
            <p>New events and quests added regularly. Join our community and suggest ideas.</p>
          </div>
          <div class="feature-card">
            <h3>Vibrant Community</h3>
            <p>Join hundreds of players online and engage on Discord.</p>
          </div>
          <div class="feature-card">
            <h3>Custom Rankings</h3>
            <p>See how you stack up with live rankings and statistics.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- About Conquer Online Section -->
    <section class="section">
      <div class="container-modern">
        <div class="about-conquer">
          <div class="about-content">
            <h2 class="section-title">What is Conquer Online?</h2>
            <p>Conquer Online is a legendary 2.5D MMORPG that takes you back to ancient China. Experience epic martial arts combat, master powerful skills, and forge your path as a warrior, ninja, archer, or monk. Our private server brings you the classic Conquer experience with modern enhancements and an active community.</p>
            <div class="stats-grid">
              <div class="stat-item">
                <i class="fas fa-users"></i>
                <h3>1000+</h3>
                <p>Active Players</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-calendar-alt"></i>
                <h3>24/7</h3>
                <p>Server Uptime</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-shield-alt"></i>
                <h3>100%</h3>
                <p>Free to Play</p>
              </div>
              <div class="stat-item">
                <i class="fas fa-trophy"></i>
                <h3>Weekly</h3>
                <p>Events</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Character Classes Section removed -->

    <!-- Server Features Section -->
    <section class="section">
      <div class="container-modern">
        <h2 class="section-title">Why Choose Our Server?</h2>
        <div class="features-detailed">
          <div class="feature-detailed">
            <div class="feature-icon">
              <i class="fas fa-rocket"></i>
            </div>
            <div class="feature-content">
              <h3>Enhanced Performance</h3>
              <p>Enjoy smooth gameplay with our optimized server infrastructure, supporting hundreds of concurrent players with minimal lag and maximum stability.</p>
            </div>
          </div>
          <div class="feature-detailed">
            <div class="feature-icon">
              <i class="fas fa-gem"></i>
            </div>
            <div class="feature-content">
              <h3>Unique Content</h3>
              <p>Experience exclusive events, custom quests, and enhanced drop rates. We regularly add new content to keep the game fresh and exciting.</p>
            </div>
          </div>
          <div class="feature-detailed">
            <div class="feature-icon">
              <i class="fas fa-users-cog"></i>
            </div>
            <div class="feature-content">
              <h3>Active Management</h3>
              <p>Our dedicated team ensures fair play, quick bug fixes, and responsive support. Join our Discord for direct communication with staff.</p>
            </div>
          </div>
          <div class="feature-detailed">
            <div class="feature-icon">
              <i class="fas fa-balance-scale"></i>
            </div>
            <div class="feature-content">
              <h3>Balanced Gameplay</h3>
              <p>Carefully tuned rates and mechanics provide challenging yet rewarding progression. All classes are viable and well-balanced for PvP and PvE.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Game Events Section -->
    <section class="section">
      <div class="container-modern">
        <h2 class="section-title">Weekly Events & Activities</h2>
        <div class="events-preview">
          <div class="event-card">
            <div class="event-time">
              <i class="fas fa-clock"></i>
              <span>Friday 21:00</span>
            </div>
            <h3>Guild War</h3>
            <p>Epic guild battles for territory control and massive CP rewards. Form alliances and dominate the battlefield!</p>
            <div class="event-reward">
              <i class="fas fa-trophy"></i>
              <span>300M CP + Special Title</span>
            </div>
          </div>
          <div class="event-card">
            <div class="event-time">
              <i class="fas fa-clock"></i>
              <span>Daily</span>
            </div>
            <h3>Boss Hunts</h3>
            <p>Challenge powerful world bosses for rare equipment and valuable runes. Team up for better rewards!</p>
            <div class="event-reward">
              <i class="fas fa-gem"></i>
              <span>Rare Equipment & Runes</span>
            </div>
          </div>
          <div class="event-card">
            <div class="event-time">
              <i class="fas fa-clock"></i>
              <span>Weekend</span>
            </div>
            <h3>Double EXP</h3>
            <p>Level up faster during our weekend experience boost events. Perfect time for new players to catch up!</p>
            <div class="event-reward">
              <i class="fas fa-arrow-up"></i>
              <span>2x Experience Points</span>
            </div>
          </div>
        </div>
        <div style="text-align: center; margin-top: 32px;">
          <a href="events" class="btn btn-primary-modern">View All Events</a>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container-modern">
        <h2 class="section-title">Screenshots</h2>
        <div id="homepageCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="5000">
          <ol class="carousel-indicators">
            <li data-target="#homepageCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#homepageCarousel" data-slide-to="1"></li>
            <li data-target="#homepageCarousel" data-slide-to="2"></li>
            <li data-target="#homepageCarousel" data-slide-to="3"></li>
            <li data-target="#homepageCarousel" data-slide-to="4"></li>
            <li data-target="#homepageCarousel" data-slide-to="5"></li>
            <li data-target="#homepageCarousel" data-slide-to="6"></li>
            <li data-target="#homepageCarousel" data-slide-to="7"></li>
            <li data-target="#homepageCarousel" data-slide-to="8"></li>
            <li data-target="#homepageCarousel" data-slide-to="9"></li>
            <li data-target="#homepageCarousel" data-slide-to="10"></li>
            <li data-target="#homepageCarousel" data-slide-to="11"></li>
            <li data-target="#homepageCarousel" data-slide-to="12"></li>
            <li data-target="#homepageCarousel" data-slide-to="13"></li>
            <li data-target="#homepageCarousel" data-slide-to="14"></li>
            <li data-target="#homepageCarousel" data-slide-to="15"></li>
          </ol>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img class="d-block w-100" src="images/slider/1.jpeg" alt="Slide 1">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/2.jpg" alt="Slide 2">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/3.jpg" alt="Slide 3">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/4.jpg" alt="Slide 4">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/5.jpg" alt="Slide 5">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/6.jpg" alt="Slide 6">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/7.jpg" alt="Slide 7">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/8.jpg" alt="Slide 8">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/9.jpg" alt="Slide 9">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/10.jpg" alt="Slide 10">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/11.jpg" alt="Slide 11">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/12.jpg" alt="Slide 12">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/13.jpg" alt="Slide 13">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/14.jpg" alt="Slide 14">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/15.jpg" alt="Slide 15">
            </div>
            <div class="carousel-item">
              <img class="d-block w-100" src="images/slider/16.jpg" alt="Slide 16">
            </div>
          </div>
          <a class="carousel-control-prev" href="#homepageCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
          </a>
          <a class="carousel-control-next" href="#homepageCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
      </div>
    </section>
<!-- Start Js File By Ali Radwan !-->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery-3.3.1.js"></script>
<script src="js/js.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
  $(function(){
    $('#homepageCarousel').carousel({ interval: 5000, ride: 'carousel', pause: false, wrap: true });
  });
</script>
<!-- End Js File By Ali Radwan  !-->

<!-- Fixed Sidebar Navigation removed -->
<script>
  function showall()
  {
  	document.getElementById('showalldata').innerHTML="<br><center><h5>For You</h5></center> <div class='line'><hr></div><br><p>Game Version is [ ONLINE ]</p><a href='https://www.facebook.com/ali.radwan.khalifa?locale=ar_AR'> <button type='button' class='btn btn-danger'>Download [ Patch ] </a> </button><br><br><a href='https://www.facebook.com/ali.radwan.khalifa?locale=ar_AR'> <button type='button' class='btn btn-danger'>Download [ Client ] </a> </button> <br> <br> <a href='https://www.facebook.com/ali.radwan.khalifa?locale=ar_AR>Program For Solve Problrm Game</a> <br><br> <center> <h5><?php echo $open_DB_Class->servername;?> | A Free Online Game </h5></center>";
  }
  
  
  function status()
  {
  	document.getElementById('showalldata').innerHTML="<br><center><h5> <?php echo $open_DB_Class->servername; ?> | Server Information </h5> <div class='line'><hr></div></center> <p> Server : Online</p> <?php echo '<p>Server online 24 hours</p>';  echo '<p> Like Game</p> '; ?> <br><br> <center> <h5><?php echo $open_DB_Class->servername;?> | Drop[50]Cps </h5></center> ";
  }
  

  
  
</script>

<!-- Class Selection Section removed -->

<?php include 'system/footer.php'; ?>
<script>
  function class1()
  {
  	document.getElementById('class1information').innerHTML="<div class='class1information'>Ninja<br><span>Character OF Conquer Ninja - Skills!</span><hr><p>Twofold Blades<img src='images/skills/n1.jpg' alt='Twofold Blades skill icon'></p>     <p>Toxic Fog<img src='images/skills/n2.jpg' alt='Toxic Fog skill icon'></p>   <p>Poison Star<img src='images/skills/n3.jpg' alt='Poison Star skill icon'></p>   <p>Archer Bane<img src='images/skills/n4.jpg' alt='Archer Bane skill icon'></p> <p>Fatal Strike<img src='images/skills/n5.jpg' alt='Fatal Strike skill icon'></p>    <p>Shuriken Vortex<img src='images/skills/n6.jpg' alt='Shuriken Vortex skill icon'></p>   </div>";
  }
  function class2()
  {
  	document.getElementById('class1information').innerHTML="<div class='class1information'>Warrior<br><span>Character OF Conquer Warrior - Skills!</span><hr>  <p>Accuracy<img src='images/skills/w1.jpg' alt='Accuracy skill icon'></p>   <p>Shield<img src='images/skills/w2.jpg' alt='Shield skill icon'></p>  <p>Superman<img src='images/skills/w3.jpg' alt='Superman skill icon'></p>   <p>Roar<img src='images/skills/w4.jpg' alt='Roar skill icon'></p>   <p>Flying Moon<img src='images/skills/w5.jpg' alt='Flying Moon skill icon'></p>  <p>Shield Block<img src='images/skills/w6.jpg' alt='Shield Block skill icon'></p> </div>";
  }
  function class3()
  {
  	document.getElementById('class1information').innerHTML="<div class='class1information'>Monk<br><span>Character OF Conquer Monk - Skills!</span><hr>   <p>Triple Attack<img src='images/skills/m1.jpg' alt='Triple Attack skill icon'></p>  <p>Oblivion<img src='images/skills/m2.jpg' alt='Oblivion skill icon'></p>   <p>Whirlwind Kick<img src='images/skills/m3.jpg' alt='Whirlwind Kick skill icon'></p>   <p>Radiant Palm	<img src='images/skills/m4.jpg' alt='Radiant Palm skill icon'></p>   <p>Soul Shackle<img src='images/skills/m5.jpg' alt='Soul Shackle skill icon'></p>   <p>Serenity<img src='images/skills/m6.jpg' alt='Serenity skill icon'></p> </div>";
  }
  function class4()
  {
  	document.getElementById('class1information').innerHTML="<div class='class1information'>Archer<br><span>Character OF Conquer Archer - Skills!</span><hr>  <p>Scatter<img src='images/skills/a1.jpg' alt='Scatter skill icon'></p>  <p>Rapid Fire<img src='images/skills/a2.jpg' alt='Rapid Fire skill icon'></p> <p>Elementary Fly<img src='images/skills/a5.jpg' alt='Elementary Fly skill icon'></p> <p>Intensify<img src='images/skills/a3.jpg' alt='Intensify skill icon'></p>  <p>Senior Fly<img src='images/skills/a4.jpg' alt='Senior Fly skill icon'></p>    <p>Arrow Rain<img src='images/skills/a6.jpg' alt='Arrow Rain skill icon'></p></div>";
  }
  
</script>
<audio controls autoplay style="display: none;">
  <source src="/images/icon/Song/song.mp3" type="audio/mpeg">
</audio>
  </main>

<!-- Discord Widget -->
<div class="discord-widget-container" id="discordWidget">
  <button class="discord-toggle" onclick="toggleDiscord()" id="discordToggle">−</button>
  <iframe 
    src="https://discord.com/widget?id=1276286616373039105&theme=dark" 
    width="100%" 
    height="100%" 
    allowtransparency="true" 
    frameborder="0" 
    sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"
    title="Discord Server Widget">
  </iframe>
  <a href="https://discord.gg/uYaCsM78" target="_blank" 
     style="position: absolute; bottom: 10px; right: 10px; text-decoration: none; z-index: 10;">
    <button style="background-color: #5865F2; color: white; border: none; padding: 8px 12px; font-size: 12px; border-radius: 4px; cursor: pointer;">
      👋 Join Discord
    </button>
  </a>
</div>

<script>
function toggleDiscord() {
  const widget = document.getElementById('discordWidget');
  const toggle = document.getElementById('discordToggle');
  
  if (widget.classList.contains('minimized')) {
    widget.classList.remove('minimized');
    toggle.textContent = '−';
  } else {
    widget.classList.add('minimized');
    toggle.textContent = '+';
  }
}
</script>

</body>
</html>