<section class="relative z-0 overflow-hidden" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="grid grid-cols-1 md:grid-cols-9 gap-10 items-center">
        <picture class="md:col-span-4 relative z-0">
            <source srcset="/assets/images/nosotros-2.webp" type="image/webp">
            <img class="rounded-full w-full transform scale-150 -translate-x-36 relative z-30" src="/assets/images/nosotros-2.jpg" alt="{{ $page->title }}">
            <div class="absolute bg-blue-800 h-full w-full -translate-x-32 top-0 z-20 rounded-full transform scale-150"></div>
            <div class="absolute bg-blue-500 h-full w-full -translate-x-28 top-0 z-10 rounded-full transform scale-150"></div>
        </picture>
        <div class="flex items-center justify-center md:col-span-5">
            <div class="md:w-3/4 px-5 mx-auto space-y-5 mt-24 pb-5 md:pb-8">
                <x-h2>¡Transformamos vidas!</x-h2>
                <x-text>En nuestro compromiso por transformar vidas, ofrecemos cirugías avanzadas que no solo mejoran la salud, sino que también devuelven confianza y bienestar. Cada procedimiento es realizado con la más alta calidad, atención personalizada y el objetivo de marcar una diferencia significativa en la vida de nuestros pacientes.</x-text>
                <div>
                    <x-span>Devolviendo salud, confianza y calidad de vida a cada paciente que confía en nosotros.</x-span>
                </div>
                <div>
                    <a href="{{ $page->baseUrl }}/servicios">
                        <x-button>Ver servicios</x-button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>