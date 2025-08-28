<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Details</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    .container {
      max-width: 900px;
      margin: 30px auto;
      padding: 20px;
    }

    .header {
      display: flex;
      align-items: center;
      gap: 10px;
      color: white;
      padding: 12px 20px;
      background: linear-gradient(to right, #009688, #16a085);
      border-radius: 10px;
    }

    .header span {
      font-size: 18px;
      font-weight: 500;
    }

    .job-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 20px;
      margin-top: 20px;
    }

    .job-card .top {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .job-info {
      display: flex;
      gap: 15px;
      align-items: center;
    }

    .job-info img {
      width: 60px;
      border-radius: 8px;
    }

    .job-title {
      font-size: 18px;
      font-weight: 600;
    }

    .job-company {
      font-size: 14px;
      color: gray;
    }

    h3 {
      margin-top: 30px;
      margin-bottom: 15px;
      font-size: 18px;
      font-weight: 600;
      color: #333;
    }

    .details-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px; /* زودت المسافة بين الحقول */
    }

    .detail-item {
      display: flex;
      flex-direction: column;
    }

    .detail-label {
      font-size: 16px; /* كبرت الخط */
      color: #00796b; /* لون أزرق فاتح */
      margin-bottom: 8px;
      font-weight: 600;
    }

    .detail-input {
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      background-color: #e0e0e0;
      font-size: 15px;
      width: 100%;
    }

    .skills {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .skill {
      background: #e9f5f5;
      padding: 8px 15px;
      border-radius: 8px;
      font-size: 14px;
      color: #00796b;
      font-weight: 500;
    }

    .job-description {
      background: #f5fafa;
      padding: 15px;
      border-radius: 12px;
      line-height: 1.6;
      font-size: 14px;
      color: #444;
    }

    .read-more {
      display: inline-block;
      margin-top: 10px;
      color: #009688;
      font-weight: 500;
      cursor: pointer;
    }

    .apply-btn {
      display: block;
      width: 100%;
      padding: 14px;
      margin-top: 30px;
      background: linear-gradient(to right, #009688, #16a085);
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: 0.3s;
    }

    .apply-btn:hover {
      opacity: 0.9;
    }

  </style>
</head>
<body>

  <div class="container">
    <div class="header">
      <span>&larr; Back</span>
    </div>

    <div class="job-card">
      <div class="top">
        <div class="job-info">
<img src="{{ asset('images/logo.jpg') }}" alt="Company Logo">
          <div>
            <div class="job-title">Web and Mobile Development</div>
            <div class="job-company">PURE for IT Solutions</div>
          </div>
        </div>
        <span>30 min</span>
      </div>
    </div>

    <!-- Details as Inputs -->
    <h3>Details</h3>
    <div class="details-list">
      <div class="detail-item">
        <div class="detail-label">Job Type</div>
        <input type="text" class="detail-input" value="100$ - 250$">
      </div>
      <div class="detail-item">
        <div class="detail-label">Work Field</div>
        <input type="text" class="detail-input" value="Information Technology">
      </div>
      <div class="detail-item">
        <div class="detail-label">Country of Employment</div>
        <input type="text" class="detail-input" value="🇰🇼 Kuwait">
      </div>
      <div class="detail-item">
        <div class="detail-label">Salary / Wage</div>
        <input type="text" class="detail-input" value="2.5K - 5K KWD / Month">
      </div>
      <div class="detail-item">
        <div class="detail-label">Required Experience</div>
        <input type="text" class="detail-input" value="2 - 5 Years">
      </div>
    </div>

    <h3>Skills</h3>
    <div class="skills">
      <div class="skill">Java</div>
      <div class="skill">JavaScript</div>
      <div class="skill">Bootstrap</div>
      <div class="skill">PHP Development</div>
    </div>

    <h3>Job Description</h3>
    <div class="job-description">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipisicing elit. Ab, voluptatibus. Nobis tempora dolor placeat, qui, voluptate sed fugit eaque quod, itaque quam voluptatem quasi quaerat facere at iusto fuga! Atque! Sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat.
      <div class="read-more">Read More</div>
    </div>

    <h3>Candidate Requirements</h3>
    <div class="details-list">
      <div class="detail-item">
        <div class="detail-label">Nationality</div>
        <div class="detail-value">Kuwaiti, Palestinian, Indian</div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Country Residence</div>
        <div class="detail-value">Egypt, Jordan, India</div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Gender</div>
        <div class="detail-value">All</div>
      </div>
    </div>

    <button class="apply-btn">Apply</button>

  </div>
</body>
</html>
