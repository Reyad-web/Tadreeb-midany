@extends('layout')

@section('title', 'Bookmark Page')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Profile</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f5f6fa;
    margin: 0;
    padding: 0;
  }

  /* Container ممتد للويب */
  .container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .header {
    background: #2ca58d;
    color: #fff;
    padding: 20px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .header button {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 18px;
    cursor: pointer;
  }

  .cover-photo {
    position: relative;
  }

  .cover-photo img.cover {
    width: 100%;
    height: 400px;
    object-fit: cover;
    transition: all 0.3s ease;
  }

  .cover-photo img.cover:hover {
    transform: scale(1.05);
  }

  .logo {
    position: absolute;
    bottom: -60px;
    left: 50%;
    transform: translateX(-50%);
    background: #fff;
    border-radius: 50%;
    padding: 15px;
    width: 120px;
    height: 120px;
    transition: all 0.3s ease;
  }

  .logo:hover {
    transform: translateX(-50%) scale(1.1);
  }

  .company-info {
    text-align: center;
    padding: 80px 20px 20px;
  }

  .company-info h2 {
    margin: 0;
    font-size: 32px;
  }

  .company-info p {
    margin: 5px 0;
    font-size: 18px;
    color: #555;
  }

  .details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    padding: 30px;
  }

  .details div {
    background: #f0f0f0;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
  }

  .details div span:first-child {
    display: block;
    font-weight: bold;
    color: #2ca58d;
    margin-bottom: 8px;
    font-size: 16px;
  }

  .details img.flag {
    width: 25px;
    margin-left: 5px;
    vertical-align: middle;
  }

  .bio {
    padding: 30px;
    background: #f0f4f8;
    border-radius: 10px;
    margin: 20px 30px;
    font-size: 18px;
    line-height: 1.6;
  }

  .bio a {
    color: #2ca58d;
    text-decoration: none;
  }

  .recent-jobs {
    padding: 30px;
  }

  .recent-jobs h3 {
    margin-bottom: 20px;
    font-size: 28px;
  }

  .job-card {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    position: relative;
    transition: all 0.3s ease;
  }

  .job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
  }

  .job-card .time {
    font-size: 20px;
    color: #2ca58d;
    margin-bottom: 10px;
  }

  .job-card h4 {
    margin: 5px 0 10px 0;
    font-size: 24px;
  }

  .job-card p {
    margin: 5px 0;
    color: #555;
    font-size: 18px;
  }

  .job-card p img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 50%;
    margin-right: 10px;
    vertical-align: middle;
  }

  .job-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
  }

  .job-tags div {
    display: inline-flex;
    align-items: center;
    background: #fff;
    color: #2ca58d;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 14px;
    height: 30px;
    line-height: 30px;
  }

  .job-tags div i {
    margin-right: 6px;
    font-size: 14px;
  }

  .job-actions {
    position: absolute;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
  }

  .job-actions button {
    border: none;
    background: #f0f4f8;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .job-actions button:hover {
    background: #2ca58d;
    color: #fff;
  }
</style>
</head>
<body>

<div class="container">
  <div class="header">
<p><strong><h1>Bookmark page</h1></strong></p>
  </div>

  <div class="cover-photo">
    <img class="cover" src="images/21.jpg" alt="Cover Photo">
    <img class="logo" src="images/111111111.jpg" alt="Company Logo">
  </div>

  <div class="company-info">
    <h2>PURE for IT Solutions</h2>
    <p>(1012416)</p>
  </div>

  <h3 style="padding-left:30px;">Details</h3>
  <div class="details">
    <div>
      <span>Type of Business</span>
      <span>Web Development</span>
    </div>
    <div>
      <span>No. of Employees</span>
      <span>1500+</span>
    </div>
    <div>
      <span>Country</span>
      <span>Kuwait <img class="flag" src="https://flagcdn.com/w20/kw.png" alt="Kuwait"></span>
    </div>
  </div>

  <h3 style="padding-left:30px;">BIO</h3>
  <div class="bio">
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Reprehenderit in dolorem veritatis beatae maxime maiores nisi illo libero voluptate ipsam numquam, rem a deleniti quibusdam doloremque dolorum est. Cumque, possimus....<br><br><a href="#">Read More</a></p>
  </div>

  <div class="recent-jobs">
    <h3>Recent Jobs</h3>

    <div class="job-card">
      <div class="time"><i class="fa fa-globe"></i> 30 min</div>
      <h4>Web and Mobile Development</h4>
      <p><img src="images/111111111.jpg" alt="Logo"> PURE for IT Solutions (1012416) | 21K</p>
      <div class="job-tags">
        <div><i class="fa fa-briefcase"></i> Engineering</div>
        <div><i class="fa fa-dollar-sign"></i> 100$ - 250$</div>
        <div><i class="fa fa-calendar"></i> 3 Years</div>
        <div><i class="fa fa-clock"></i> 3 days rem.</div>
      </div>
      <div class="job-actions">
        <button><i class="fa fa-share-alt"></i></button>
        <button><i class="fa fa-bookmark"></i></button>
      </div>
    </div>

    <div class="job-card">
      <div class="time"><i class="fa fa-globe"></i> 30 min</div>
      <h4>Web and Mobile Development</h4>
      <p><img src="images/111111111.jpg" alt="Logo"> PURE for IT Solutions (1012416) | 21K</p>
      <div class="job-tags">
        <div><i class="fa fa-briefcase"></i> Engineering</div>
        <div><i class="fa fa-dollar-sign"></i> 100$ - 250$</div>
        <div><i class="fa fa-calendar"></i> 3 Years</div>
        <div><i class="fa fa-clock"></i> 3 days rem.</div>
      </div>
      <div class="job-actions">
        <button><i class="fa fa-share-alt"></i></button>
        <button><i class="fa fa-bookmark"></i></button>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<footer style="background:#2ca58d; color:#fff; padding:40px 30px; margin-top:50px;">
  <div style="max-width:1200px; margin:0 auto; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">

    <!-- Contact Info -->
    <div style="flex:1; min-width:250px; margin-bottom:20px;">
      <h3>اتصل بنا</h3>
      <p>عنوان الشركة: الكويت، مدينة الكويت</p>
      <p>البريد الإلكتروني: info@company.com</p>
    </div>

    <!-- Contact Methods -->
    <div style="flex:1; min-width:250px; text-align:right; margin-bottom:20px;">
      <h3>طرق التواصل</h3>
      <div style="display:flex; justify-content:flex-end; gap:15px; font-size:28px;">
        <a href="https://wa.me/1234567890" target="_blank" style="color:#25D366;"><i class="fab fa-whatsapp"></i></a>
        <a href="tel:+1234567890" style="color:#0B3D91;"><i class="fas fa-phone-alt"></i></a>
        <a href="sms:+1234567890" style="color:#FFD700;"><i class="fas fa-sms"></i></a>
      </div>
    </div>

  </div>

  <div style="text-align:center; margin-top:20px; font-size:14px;">
    &copy; 2025 PURE for IT Solutions. All Rights Reserved.
  </div>
</footer>

</body>
</html>


@endsection
