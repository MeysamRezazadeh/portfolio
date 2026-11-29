@if(!empty($quotes))
<section class="section quotes" aria-label="What people I worked with say">
    <div class="quote-grid">
        @foreach($quotes as $q)
            <figure class="quote">
                <blockquote>{{ $q['text'] }}</blockquote>
                <figcaption><b>{{ $q['name'] }}</b><span>{{ $q['title'] }}</span></figcaption>
            </figure>
        @endforeach
    </div>
    <p class="quote-src">From recommendation letters, February 2026.</p>
</section>
@endif
