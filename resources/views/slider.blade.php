<section class="slider {{ $class ?? '' }}" data-slider data-interval="{{ $interval ?? 5000 }}" aria-roledescription="carousel" aria-label="{{ $label }}">
    <div class="slider-track">
        @foreach ($slides as $i => $slide)
            <div class="slide" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ count($slides) }}">
                <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" width="1200" height="{{ $height ?? 500 }}" @if ($i > 0) loading="lazy" @endif decoding="async">
                <div class="slide-caption">
                    <h3>{{ $slide['title'] }}</h3>
                    <p>{{ $slide['text'] }}</p>
                    <a class="button shop-now" href="#products">Shop now</a>
                </div>
            </div>
        @endforeach
    </div>
    <button type="button" class="slider-arrow prev" data-prev aria-label="Previous slide">‹</button>
    <button type="button" class="slider-arrow next" data-next aria-label="Next slide">›</button>
    <div class="slider-dots" role="group" aria-label="Choose slide">
        @foreach ($slides as $i => $slide)
            <button type="button" class="dot" data-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
        @endforeach
    </div>
</section>
