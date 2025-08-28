@extends('layout')

@section('title', 'FAQs')
@section('page-title', 'FAQs')

@section('content')
<style>
.faq-container {
  max-width: 900px;
  margin: 20px auto;
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
}

.faq-item {
  background: #d9d9d9;
  padding: 25px 30px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
  transition: 0.2s;
}

.faq-item:hover {
  background: #e7e5e5;
}

.faq-item span {
  font-size: 16px;
}

.faq-item i {
  color: #2ca58d;
  font-size: 16px;
}

@media(max-width: 768px) {
  .faq-container {
    grid-template-columns: 1fr;
    margin: 10px;
  }
  .faq-item {
    font-size: 16px;
    padding: 20px;
  }
}
</style>

<div class="faq-container">
    <div class="faq-item">
      <span>What is Fursa</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>What is Benefit</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>How do post on Fursa platform by using business account</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>What is Fursa</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>What is Benefit</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>How do post on Fursa platform by using business account</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>What is Fursa</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>What is Benefit</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
    <div class="faq-item">
      <span>How do post on Fursa platform by using business account</span>
      <i class="fa-solid fa-chevron-right"></i>
    </div>
</div>
@endsection
