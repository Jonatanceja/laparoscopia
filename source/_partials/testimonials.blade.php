<section class="px-5 py-10 md:py-16 space-y-10 relative z-0 bg-blue-50" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 text-center max-w-6xl mx-auto relative z-20">
        <x-span>Testimonios de nuestros clientes</x-span>
        <x-h2>Sumate a gente que como tu dio un paso para mejorar su vida</x-h2>
    </div>
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 relative z-20">
        @foreach ($page->testimonials as $item)
            <x-card>
                <div class="bg-teal-200 h-12 w-12 flex justify-center items-center rounded-full poppins-bold text-blue-900 text-lg">{{ substr($item->title, 0, 1) }}</div>
                <div class="text-xl text-amber-400">
                    @for ($i = 0; $i < 5; $i++)
                        <i class="lni lni-star-fat"></i>
                    @endfor
                </div>
                <div class="tracking-wide prose prose-gray poppins-light-italic">"{{ $item->text }}"</div>
                <h5 class="text-base libre-baskerville-bold text-blue-900">{{ $item->title }}</h5>
            </x-card>
        @endforeach
    </div>
    <div class="flex justify-center">
        <a href="https://www.doctoralia.com.mx/francisco-javier-gil-cervantes-2/cirujano-general-medico-general/zapopan" target="_blank">
            <x-button>Ver más Testimonios</x-button>
        </a>
    </div>
</section>