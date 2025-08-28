@extends('layout')

@section('title', 'Privacy Policy')
@section('page-title', 'Privacy Policy')

@section('content')
<style>
.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Headings */
h1, h2 {
    color: #2ca58d;
    margin-bottom: 15px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
}

h2 {
    font-size: 22px;
    margin-top: 25px;
}

/* Paragraphs */
p {
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 15px;
    color: #555;
}

/* Responsive */
@media(max-width: 768px) {
    .container { max-width: 90%; padding: 20px; }
    h1 { font-size: 28px; }
    h2 { font-size: 20px; }
}
</style>

<div class="container">
    <h1>Privacy Policy</h1>

    <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium, eos accusamus? Dolorem omnis rem cumque labore repellat! Accusamus distinctio velit reprehenderit voluptatem. Quasi adipisci suscipit impedit recusandae iste, similique vitae!
    </p>

    <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Libero aperiam perspiciatis beatae necessitatibus repudiandae recusandae repellendus eveniet tempora debitis animi amet, itaque labore id porro dolor ipsum harum! Harum, delectus?
    </p>

    <p>
        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptatem, ducimus! Mollitia aperiam soluta neque sunt quibusdam quod aut quam, necessitatibus modi labore, voluptatem odit fuga quis sit eaque adipisci vel.
    </p>

    <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur asperiores, repellendus velit doloribus nihil excepturi beatae minima vel accusamus eum! Blanditiis officia eaque aspernatur nulla odit! Molestias alias reprehenderit ea?
    </p>

    <p>
        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Iure accusantium, tenetur pariatur perspiciatis possimus dicta corporis veniam debitis nisi quaerat delectus facere omnis ad at non aspernatur placeat distinctio praesentium.
    </p>

    <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur asperiores atque id modi? Suscipit odio soluta porro. Perspiciatis, cupiditate. Sit quas excepturi exercitationem veritatis officia reiciendis nam amet voluptatibus vitae.
    </p>
</div>
@endsection
