<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 text-center max-w-6xl mx-auto relative z-20">
        <x-span>Nuestros Servicios de Salud</x-span>
        <x-h2>Transformamos Vidas con Procedimientos de Vanguardia</x-h2>
    </div>
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 relative z-20 text-center">
        @foreach ($services->take(3) as $service)
            <x-card>
                <img class="h-16 mx-auto" src="/assets/images/icons/{{ $service->icon }}" alt="Icono {{ $service->title }}">
                <h4 class="text-xl libre-baskerville-bold text-blue-900">{{ $service->title }}</h4>
                <div class="tracking-wide prose prose-gray">{!! $service->getContent() !!}</div>
            </x-card>
        @endforeach
    </div>
    <div class="flex justify-center">
        <a href="{{ $page->baseUrl }}/servicios">
            <x-button>Ver más procedimientos</x-button>
        </a>
    </div>
    <div class="bg-blue-50 h-1/2 absolute -top-10 left-0 w-full z-0"></div>
</section>