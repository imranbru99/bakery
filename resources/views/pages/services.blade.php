@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ovenlane offers laminated pastries, sourdough loaves, celebration cakes, cookie boxes, wholesale cafe trays, and custom dessert bars across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['laminated-pastries','Laminated Pastries','https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80'],
                ['sourdough-loaves','Sourdough Loaves','https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cakes','Celebration Cakes','https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=1600&q=80'],
                ['cookie-boxes','Cookie Boxes','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-trays','Wholesale Cafe Trays','https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80'],
                ['dessert-bars','Custom Dessert Bars','https://images.unsplash.com/photo-1464349095439-e68fc7a2d4a0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
