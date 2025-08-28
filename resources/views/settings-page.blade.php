@extends('layout')

@section('title', 'Settings')

@section('content')
<style>
  /* CSS مخصص لصفحة الإعدادات */
  .container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
  }

  /* Header */
  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
  }

  .header h2 {
    margin: 0;
    color: #ffffff;
    font-size: 24px;
  }

  .header .notification {
    position: relative;
    font-size: 24px;
    color: #ffffff;
    cursor: pointer;
  }

  .header .notification span {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #f1c40f;
    color: #fff;
    font-size: 12px;
    width: 18px;
    height: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
  }

  /* Settings list */
  .settings-list {
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .settings-list a {
    text-decoration: none;
    color: inherit;
  }

  .setting-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f5f6fa;
    padding: 15px 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
  }

  .setting-item:hover {
    background: #e0f2ef;
    transform: translateY(-2px);
  }

  .setting-left {
    display: flex;
    align-items: center;
  }

  .setting-left i {
    font-size: 22px;
    color: #2ca58d;
    margin-right: 15px;
  }

  .setting-left span {
    font-size: 18px;
  }

  .setting-right i {
    font-size: 18px;
    color: #ccc;
  }
</style>

<div class="container">
  <div class="header">
    <h2>Settings</h2>
    <div class="notification">
      <i class="fa fa-bell"></i>
      <span>2</span>
    </div>
  </div>

  <div class="settings-list">
    <a href="{{ route('settings.job') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-flag"></i>
        <span>Job Preference Country</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>

    <a href="{{ route('settings.faqs') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-question-circle"></i>
        <span>FAQs</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>

    <a href="{{ route('settings.help') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-headphones"></i>
        <span>Help & Feedback</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>

    <a href="{{ route('settings.privacy') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-file-alt"></i>
        <span>Privacy Policy</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>

    <a href="{{ route('settings.language') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-globe"></i>
        <span>Language Preference</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>

    <a href="{{ route('settings.notifications') }}" class="setting-item">
      <div class="setting-left">
        <i class="fa fa-bell"></i>
        <span>Notification Settings</span>
      </div>
      <div class="setting-right"><i class="fa fa-chevron-right"></i></div>
    </a>
  </div>
</div>
@endsection
