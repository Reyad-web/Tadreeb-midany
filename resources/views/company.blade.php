@extends('layout')

@section('title', 'Company Profile')

@section('content')
<div class="container">
  <div class="cover-photo">
    <img class="cover" src="21.jpg" alt="Cover Photo">
    <img class="logo" src="111111111.jpg" alt="Company Logo">
  </div>

  <div class="company-info">
    <h2>PURE for IT Solutions</h2>
    <p>(1012416)</p>
  </div>

  <h3>Details</h3>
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

  <h3>BIO</h3>
  <div class="bio">
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit... <br><br><a href="#">Read More</a></p>
  </div>
</div>
@endsection
