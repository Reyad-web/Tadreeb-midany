{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fursati Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    {!! file_get_contents(resource_path('css/dashboard.css')) !!}
    a.job-link {
      text-decoration: none;
      color: inherit;
      display: block;
    }
    a.job-link:hover .job-card {
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <h1>Fursati</h1>
  </div>

  <div class="header-right">
    <div class="lang-dropdown">
      <div class="lang-btn">
        <img src="https://flagcdn.com/us.svg" alt="English">
      </div>
      <div class="lang-content">
        <a href="#"><img src="https://flagcdn.com/sa.svg" alt="Arabic"> Arabic</a>
      </div>
    </div>
    <div class="notification">
      <i class="fa-solid fa-bell"></i>
      <span>3</span>
    </div>
    <i class="fa-solid fa-magnifying-glass"></i>
    <i class="fa-solid fa-filter"></i>
    <a href="{{ route('profile.show') }}">
        <i class="fa fa-user"></i>
    </a>
  </div>
</div>

<div class="dashboard">
  <div class="sidebar">
    <a href="{{ route('jobs.index') }}"><i class="fa-solid fa-briefcase"></i><span>Jobs</span></a>
    <a href="{{ route('bookmark.page') }}"><i class="fa-solid fa-flag"></i><span>Bookmark</span></a>
    <a href="{{ route('settings.page')}}"><i class="fa-solid fa-circle-question"></i><span>Settings</span></a>
  </div>

  <div class="main">
    {{-- Content الخاص بالصفحات الفرعية سيتم إدراجه هنا --}}
    @yield('content')

    {{-- إذا أردت عرض الكروت مباشرة في الصفحة الرئيسية --}}
    <div class="cards">

      {{-- Job Card 1 --}}
      <a href="{{ route('jobs.show', ['id' => 1]) }}" class="job-link">
        <section class="main-section">
          <div class="job-card">
            <div class="time"><i class="fa-solid fa-globe"></i> 30 min</div>
            <h4>Web and Mobile Development</h4>
            <p><img src="{{ asset('images/111111111.jpg') }}" alt="Logo"> PURE for IT Solutions (1012416) | 21K</p>
            <div class="job-tags">
              <div><i class="fa-solid fa-briefcase"></i> Engineering</div>
              <div><i class="fa-solid fa-dollar-sign"></i> 100$ - 250$</div>
              <div><i class="fa-solid fa-calendar"></i> 3 Years</div>
              <div><i class="fa-solid fa-clock"></i> 3 days rem.</div>
            </div>
            <div class="job-actions">
              <button><i class="fa-solid fa-share-nodes"></i></button>
              <button><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>
          <div class="description">
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quis placeat voluptatem rem! ...</p>
          </div>
          <div class="small-boxes">
            <div class="small-box">Java</div>
            <div class="small-box">JavaScript</div>
            <div class="small-box">Bootstrap</div>
          </div>
          <h3 style="margin-top: 10px; text-align: center;">Expire in : 14 days</h3>
        </section>
      </a>

      {{-- Job Card 2 --}}
      <a href="{{ route('jobs.show', ['id' => 1]) }}" class="job-link">
        <section class="main-section">
          <div class="job-card">
            <div class="time"><i class="fa-solid fa-globe"></i> 30 min</div>
            <h4>Web and Mobile Development</h4>
            <p><img src="{{ asset('images/111111111.jpg') }}" alt="Logo"> PURE for IT Solutions (1012416) | 21K</p>
            <div class="job-tags">
              <div><i class="fa-solid fa-briefcase"></i> Engineering</div>
              <div><i class="fa-solid fa-dollar-sign"></i> 100$ - 250$</div>
              <div><i class="fa-solid fa-calendar"></i> 3 Years</div>
              <div><i class="fa-solid fa-clock"></i> 3 days rem.</div>
            </div>
            <div class="job-actions">
              <button><i class="fa-solid fa-share-nodes"></i></button>
              <button><i class="fa-solid fa-bookmark"></i></button>
            </div>
          </div>
          <div class="description">
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quis placeat voluptatem rem! ...</p>
          </div>
          <div class="small-boxes">
            <div class="small-box">Java</div>
            <div class="small-box">JavaScript</div>
            <div class="small-box">Bootstrap</div>
          </div>
          <h3 style="margin-top: 10px; text-align: center;">Expire in : 14 days</h3>
        </section>
      </a>

    </div> {{-- end cards --}}
  </div> {{-- end main --}}
</div> {{-- end dashboard --}}

</body>
</html>
