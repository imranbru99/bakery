@extends('layouts.app')
@section('title', 'Contact Ovenlane')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (615) 555-0338, WhatsApp, or send a note — Nashville, TN crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (615) 555-0338</p>
                <p><strong>Email:</strong> hello@ovenlanebakery.example</p>
                <p><strong>Address:</strong> 1200 12th Avenue South, Nashville, TN 37203</p>
                <p><strong>Hours:</strong> Tue–Fri 7am–4pm · Sat 8am–3pm · Sun 8am–1pm · Closed Mon</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
