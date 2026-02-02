<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 text-center max-w-6xl mx-auto relative z-20">
        <x-span>Nuestros Valores</x-span>
        <x-h2>Compromiso, ética y bienestar en cada paso del proceso</x-h2>
    </div>
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 relative z-20">
        @foreach ($page->values as $item)
            <div>
                <h4 class="text-xl libre-baskerville-bold text-blue-900">{{ $item->title }}</h4>
                <div class="tracking-wide prose prose-gray">{!! $item->text !!}</div>
            </div>
        @endforeach
    </div>
</section>