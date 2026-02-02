<footer class="bg-blue-950">
    <div class="max-w-6xl mx-auto px-5 py-10 md:py-16 block md:flex md:flex-row gap-10">
        <div class="space-y-3 md:basis-1/2">
            <img class="max-w-72" src="/assets/images/logo.svg" alt="Logo {{ $page->title }}">
            <p class="text-white">{{ $page->address }}</p>
            <p class="text-white">{{ $page->schedule }}</p>
        </div>
        <div class="md:basis-1/4">
            <h5 class="text-white poppins-bold font-lg">Navegación</h5>
            <ul class="space-y-3 poppins-light text-sm pt-5">
                <li class=""><a href="/" class="w-full font-medium text-white focus:underline " aria-current="page" aria-label="inicio">Inicio</a></li>
                <li class=""><a href="{{ $page->baseUrl }}/nosotros" class="w-full font-medium text-white focus:underline " aria-label="nosotros">Nosotros</a></li>
                <li class=""><a href="{{ $page->baseUrl }}/servicios" class="w-full font-medium text-white focus:underline " aria-label="servicios">Servicios</a></li>
                <li class=""><a href="{{ $page->baseUrl }}/contacto" class="w-full font-medium text-white focus:underline " aria-label="contacto">Contacto</a></li>
            </ul>
        </div>
        <div class="md:basis-1/4">
            <h5 class="text-white poppins-bold font-lg">Síguenos en Redes</h5>
            <ul class="pt-5 flex gap-5 text-4xl">
                <li><a class="text-white hover:text-blue-200" href="{{ $page->facebook }}"><i class="lni lni-facebook-square"></i></a></li>
                <li><a class="text-white hover:text-blue-200" href="{{ $page->instagram }}"><i class="lni lni-instagram"></i></a></li>
            </ul>
        </div>
    </div>
</footer>