@extends('layout')

@section('title', 'Help & Feedback')
@section('page-title', 'Help & Feedback')

@section('content')
<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.intro-text {
    text-align: center;
    margin: 30px 0;
    font-size: 16px;
    color: #555;
}
/* Inputs */
input[type="text"], input[type="email"], textarea {
    width: 100%;
    padding: 15px 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
    box-sizing: border-box;
}
textarea { resize: vertical; min-height: 150px; }

/* File Upload */
.file-upload {
    border: 2px dashed #2ca58d;
    border-radius: 10px;
    padding: 35px;
    text-align: center;
    color: #2ca58d;
    font-size: 16px;
    cursor: pointer;
    margin-bottom: 25px;
    background: #e8f9f8;
}
.file-upload i { font-size: 28px; margin-bottom: 10px; }

/* Button */
.send-btn {
    width: 100%;
    background: #2ca58d;
    color: #fff;
    border: none;
    padding: 18px;
    font-size: 18px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
}
.send-btn:hover { background: #28a183; }

/* Responsive adjustments */
@media(max-width: 768px) {
    .container { max-width: 90%; padding: 20px; }
}
@media(max-width: 480px) {
    .file-upload { padding: 20px; font-size: 14px; }
}
</style>

<div class="container">
    <p class="intro-text">
      But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system
    </p>

    <input type="text" placeholder="Full Name">
    <input type="email" placeholder="Email">
    <input type="text" placeholder="Subject">
    <textarea placeholder="Details"></textarea>

    <div class="file-upload">
      <i class="fa-solid fa-image"></i>
      <p>Upload The Offer Images/Video upto 5 files</p>
    </div>

    <button class="send-btn">Send</button>
</div>
@endsection
