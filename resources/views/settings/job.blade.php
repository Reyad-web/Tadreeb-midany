@extends('layout')

@section('title', 'Job Preference Country')
@section('page-title', 'Job Preference Country')

@section('content')
<style>
/* هنا تحط كل CSS الخاص بالصفحة */
.container {
    max-width: 900px;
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
.countries {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}
.countries label {
    flex: 1 1 200px;
    background: #e8f9f8;
    border: 1px solid #2ca58d;
    border-radius: 8px;
    padding: 12px 15px;
    cursor: pointer;
    text-align: center;
    transition: 0.3s;
}
.countries input[type="checkbox"] { display: none; }
.countries input[type="checkbox"]:checked + span {
    background: #2ca58d;
    color: #fff;
    border-color: #28a183;
}
.countries span { display: block; border-radius: 8px; padding: 8px 0; }
.save-btn {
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
.save-btn:hover { background: #28a183; }
</style>

<div class="container">
    <p class="intro-text">
      Please select your preferred countries for work.
    </p>

    <form>
      <div class="countries">
        <label>
          <input type="checkbox" name="country[]" value="USA">
          <span>USA</span>
        </label>
        <label>
          <input type="checkbox" name="country[]" value="Germany">
          <span>Germany</span>
        </label>
        <label>
          <input type="checkbox" name="country[]" value="Canada">
          <span>Canada</span>
        </label>
        <label>
          <input type="checkbox" name="country[]" value="UK">
          <span>UK</span>
        </label>
        <label>
          <input type="checkbox" name="country[]" value="Australia">
          <span>Australia</span>
        </label>
      </div>

      <button type="submit" class="save-btn">Save Preferences</button>
    </form>
</div>
@endsection
