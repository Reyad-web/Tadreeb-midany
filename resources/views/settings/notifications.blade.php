@extends('layout')

@section('title', 'Notification Settings')
@section('page-title', 'Notification Settings')

@section('content')
<style>
.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.intro-text {
    text-align: center;
    margin-bottom: 30px;
    font-size: 16px;
    color: #555;
}
.notification-option {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #ddd;
}
.notification-option:last-child { border-bottom: none; }

/* Toggle Switch */
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 26px;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: #ccc;
    transition: 0.4s;
    border-radius: 26px;
}
.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
    border-radius: 50%;
}
.switch input:checked + .slider { background-color: #2ca58d; }
.switch input:checked + .slider:before { transform: translateX(24px); }

.save-btn {
    width: 100%;
    background: #2ca58d;
    color: #fff;
    border: none;
    padding: 18px;
    font-size: 18px;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 25px;
    transition: 0.3s;
}
.save-btn:hover { background: #28a183; }

@media(max-width: 768px) {
    .container { max-width: 90%; padding: 20px; }
}
@media(max-width: 480px) {
    .notification-option { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>

<div class="container">
    <p class="intro-text">
      Manage your notification preferences below.
    </p>

    <form>
      <div class="notification-option">
        <span>Email Notifications</span>
        <label class="switch">
          <input type="checkbox" checked>
          <span class="slider"></span>
        </label>
      </div>

      <div class="notification-option">
        <span>SMS Notifications</span>
        <label class="switch">
          <input type="checkbox">
          <span class="slider"></span>
        </label>
      </div>

      <div class="notification-option">
        <span>Push Notifications</span>
        <label class="switch">
          <input type="checkbox" checked>
          <span class="slider"></span>
        </label>
      </div>

      <button type="submit" class="save-btn">Save Settings</button>
    </form>
</div>
@endsection
