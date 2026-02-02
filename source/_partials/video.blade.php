<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 text-center max-w-6xl mx-auto relative z-20">
        <x-span>Nuestro Trabajo</x-span>
        <x-h2>Conoce un poco de nuestra trabajo y de nuestros pacientes</x-h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-10 pt-5">
            @foreach ($page->videos as $videos)
            <div class="rounded-2xl overflow-hidden">
                <a href="assets/images/videos/{{ $videos->video }}" data-fancybox data-caption="Video">
                    <img class="transform transition hover:scale-110 duration-300" src="assets/images/videos/{{ $videos->portada }}"/>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>