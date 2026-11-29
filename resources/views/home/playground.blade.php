<section id="playground" class="section" data-section="playground">
    <header class="section-head">
        <p class="section-index">05 <span class="sep">/</span> playground</p>
        <h2 class="section-title">Things I make for fun.</h2>
        <p class="section-lede">I learned Three.js by building small scenes. Four of them run live here. Pick one and play with it.</p>
    </header>

    <div class="play-grid">
        <figure class="galaxy" data-galaxy>
            <div class="play-tabs" role="tablist" aria-label="Scene">
                <button type="button" role="tab" aria-selected="true" data-scene="galaxy">galaxy</button>
                <button type="button" role="tab" aria-selected="false" data-scene="physics">physics</button>
                <button type="button" role="tab" aria-selected="false" data-scene="aim">aim trainer</button>
                <button type="button" role="tab" aria-selected="false" data-scene="particles">particles</button>
            </div>
            <div class="galaxy-stage" data-galaxy-stage aria-label="A live Three.js scene you can play with" role="img"></div>
            <figcaption>
                <span><span data-play-hint>Drag to spin it.</span> <span class="muted" data-galaxy-info>three.js</span></span>
                <button type="button" class="map-pause" data-galaxy-new>new galaxy</button>
            </figcaption>
        </figure>

        <ul class="play-list">
            <li><b>Three.js experiments</b><span>The four on the left, plus a haunted house, 3D text and a scroll-driven site.</span></li>
            <li><b>Bots</b><span>Discord and Telegram bots for friends and communities, since 2022.</span></li>
            <li><b>Workout planner</b><span>A small Laravel app to plan training days and exercises.</span></li>
            <li><b>Publisher bot</b><span>One command to publish a post to several platforms.</span></li>
            <li><b>Hardware</b><span>My own Arduino Uno boards, designed and soldered by hand, and the egg incubators I built and sold.</span></li>
            <li><b>Go-kart</b><span>Designed and welded it myself, with a motorcycle engine, from 2017 to 2018.</span>
                <span class="kart-thumbs">
                    @foreach([['kart-1-frame', 'Oct 2017: the bare frame, cut and welded from steel tube'], ['kart-2-build', 'Nov 2017: wheels, steering and the fuel tank go on'], ['kart-3-done', 'Feb 2018: finished, running on a motorcycle engine']] as [$f, $cap])
                        <button type="button" data-lightbox="{{ asset('media/kart/'.$f.'.jpg') }}" data-caption="Go-kart, {{ $cap }}"><img src="{{ asset('media/kart/'.$f.'.jpg') }}" alt="Go-kart, {{ $cap }}" loading="lazy" width="96" height="72"></button>
                    @endforeach
                </span>
            </li>
            <li><b>3D modeling</b><span>Learning Blender, one small model at a time.</span></li>
            <li><b>Languages</b><span>English is my working language, and I learned some Spanish just for fun. I watch a lot of language content, so I can follow bits of many more.</span></li>
        </ul>
    </div>
</section>
