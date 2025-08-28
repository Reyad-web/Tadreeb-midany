@extends('layout')

@section('title', 'Language Preference')
@section('page-title', 'Language Preference')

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
    margin-bottom: 25px;
    font-size: 16px;
    color: #555;
}
.languages {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}
.languages label {
    flex: 1 1 150px;
    background: #e8f9f8;
    border: 1px solid #2ca58d;
    border-radius: 8px;
    padding: 12px 15px;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 10px;
}
.languages input[type="checkbox"] { display: none; }
.languages input[type="checkbox"]:checked + span {
    background: #2ca58d;
    color: #fff;
    border-color: #28a183;
}
.languages span {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 8px 0;
}
.languages img { width: 24px; height: 16px; object-fit: cover; border-radius: 2px; }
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
      Please select your preferred languages.
    </p>

    <form>
      <div class="languages">
        <label>
          <input type="checkbox" name="language[]" value="English">
          <span><img src="https://flagcdn.com/us.svg" alt="USA Flag"> English</span>
        </label>
        <label>
          <input type="checkbox" name="language[]" value="Arabic">
          <span><img src="https://flagcdn.com/sa.svg" alt="Saudi Arabia Flag"> Arabic</span>
        </label>
        <label>
          <input type="checkbox" name="language[]" value="French">
          <span><img src="https://flagcdn.com/fr.svg" alt="France Flag"> French</span>
        </label>
        <label>
          <input type="checkbox" name="language[]" value="Spanish">
          <span><img src="https://flagcdn.com/es.svg" alt="Spain Flag"> Spanish</span>
        </label>
        <label>
          <input type="checkbox" name="language[]" value="German">
          <span><img src="https://flagcdn.com/de.svg" alt="Germany Flag"> German</span>
        </label>
      </div>

      <button type="submit" class="save-btn">Save Preferences</button>
    </form>
</div>
@endsection
