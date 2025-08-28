<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PURE for IT Solutions</title>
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

  footer {
    background:#2ca58d;
    color:#fff;
    padding:40px 30px;
    margin-top:50px;
  }

  footer h3, footer p { margin: 5px 0; }
  footer a { color: #fff; text-decoration:none;}
</style>
</head>
<body>

@yield('content')

</body>
</html>
