<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-9 gap-10 items-center text-white bg-blue-900 rounded-2xl shadow-xl shadow-blue-100">
        <div class="space-y-5 md:col-span-4 p-10">
            <x-h2light>La mejor atención</x-h2light>
            <x-textbaselight>Con años de práctica en cirugía laparoscopica avanzada y cientos de pacientes satisfechos, el Dr. Francisco se ha consolidado como un experto en procedimientos de pérdida de peso. Su compromiso con la excelencia médica y su enfoque personalizado garantizan que cada paciente reciba la mejor atención y resultados que cambian vidas. Tu salud está en manos de un especialista reconocido y dedicado a tu bienestar.</x-textbaselight>
            <div>
                <a href="{{ $page->baseUrl }}/nosotros">
                    <x-buttonwhite>Conocenos</x-buttonwhite>
                </a>
            </div>
        </div>
        <picture class="md:col-span-5">
            <source srcset="/assets/images/cirugia.webp" type="image/webp">
            <img class="rounded-2xl w-full" src="/assets/images/cirugia.jpg" alt="{{ $page->title }}">
        </picture>
    </div>
</section>