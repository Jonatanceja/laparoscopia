<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <picture>
            <source srcset="/assets/images/transformamos.webp" type="image/webp">
            <img class="rounded-2xl" src="/assets/images/transformamos.jpeg" alt="{{ $page->title }}">
        </picture>
        <div class="space-y-5">
            <x-h2>¡Transformamos vidas!</x-h2>
            <x-text>En nuestro compromiso por transformar vidas, ofrecemos cirugías avanzadas que no solo mejoran la salud, sino que también devuelven confianza y bienestar. Cada procedimiento es realizado con la más alta calidad, atención personalizada y el objetivo de marcar una diferencia significativa en la vida de nuestros pacientes.</x-text>
            <div>
                <x-span>Devolviendo salud, confianza y calidad de vida a cada paciente que confía en nosotros.</x-span>
            </div>
            <div>
                <a href="{{ $page->baseUrl }}/nosotros">
                    <x-button>Conocenos</x-button>
                </a>
            </div>
        </div>
    </div>
</section>