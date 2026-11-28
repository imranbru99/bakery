@extends('layouts.app')

@section('title', 'Ovenlane Bakery')
@section('meta_description', 'Nashville laminated mornings, celebration cakes, and cafe trays with proofing schedules and wholesale drops in one ops stack — not a chalk board that lies by noon.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ovenlane<br>Bakery</h1>
        <p>Nashville laminated mornings, celebration cakes, and cafe trays with proofing schedules and wholesale drops in one ops stack — not a chalk board that lies by noon.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order a celebration cake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse bakery menus</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ovenlane offers laminated pastries, sourdough loaves, celebration cakes, cookie boxes, wholesale cafe trays, and custom dessert bars across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['laminated-pastries','Laminated Pastries','Morning croissants with bake slots.','https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cakes','Celebration Cakes','Deposits before buttercream.','https://images.unsplash.com/photo-1517433670267-08bbd4be890f?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-trays','Wholesale Cafe Trays','Manifests and delivery windows.','https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Nashville bakes with Ovenlane</h2>
        <p class="lede">A 12South bakery that treats laminate timing and cake deposits as scheduled work — so pickups land when promised.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Bake schedule honesty</h3>
                <p>Proofing and oven slots sit on a calendar managers can defend.</p>
            </div>
            <div class="panel">
                <h3>Cake deposits</h3>
                <p>Celebration orders clear deposits before buttercream starts.</p>
            </div>
            <div class="panel">
                <h3>ERP-run wholesale</h3>
                <p>Cafe trays, invoices, and inventory share one Filament record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ovenlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>240</strong> Pastries today</div>
                    <div class="metric"><strong>$71k</strong> Cake pipeline</div>
                    <div class="metric"><strong>14</strong> Wholesale trays</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
