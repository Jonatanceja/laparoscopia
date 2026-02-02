@extends('_layouts.pages')

@section('body')
<div class="h-12 md:h-0"></div>
<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 max-w-6xl mx-auto relative z-20 mt-12 md:mt-24 grid grid-cols-1 md:grid-cols-2 gap-10">
        <div class="space-y-5">
            <x-h2>Contáctanos</x-h2>
            <x-text>¡Estamos listos para ayudarte! Agenda tu cita hoy mismo y da el primer paso hacia una vida más saludable. Completa el formulario o contáctanos directamente para reservar tu consulta. ¡Te esperamos!</x-text>
            <div class="flex gap-2 items-center">
                <span class="text-blue-500"><i class="lni lni-map-marker-5"></i></span>
                <p>{{ $page->address }}</p>
            </div>
            <div class="flex gap-2 items-center">
                <span class="text-blue-500"><i class="lni lni-phone"></i></span>
                <p><a class="hover:underline hover:text-blue-500" href="tel:{{ $page->phone }}">{{ $page->phone }}</a></p>
            </div>
            <div class="flex gap-2 items-center">
                <span class="text-blue-500"><i class="lni lni-whatsapp"></i></span>
                <p><a class="hover:underline hover:text-blue-500" href="">{{ $page->whatsapp }}</a></p>
            </div>
            <div class="flex gap-2 items-center">
                <span class="text-blue-500"><i class="lni lni-envelope-1"></i></span>
                <p><a class="hover:underline hover:text-blue-500" href="mailto:{{ $page->email }}">{{ $page->email }}</a></p>
            </div>
        </div>
        <div>
            <form action="process-form.php" method="POST">
                <!-- Nombre -->
                <div class="flex w-full flex-col gap-1 text-neutral-600">
                    <label for="nameInput" class="w-fit pl-0.5 text-sm poppins-regular">Nombre</label>
                    <input id="nameInput" type="text" class="w-full rounded-md border border-neutral-300 bg-neutral-50 px-2 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-not-allowed disabled:opacity-75" name="name" placeholder="Ingresa tu nombre" autocomplete="name" />
                </div>
            
                <!-- Teléfono -->
                <div class="flex w-full flex-col gap-1 text-neutral-600 mt-4">
                    <label for="phoneInput" class="w-fit pl-0.5 text-sm poppins-regular">Teléfono</label>
                    <input id="phoneInput" type="tel" class="w-full rounded-md border border-neutral-300 bg-neutral-50 px-2 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-not-allowed disabled:opacity-75" name="phone" placeholder="Ingresa tu teléfono" autocomplete="tel" />
                </div>
            
                <!-- Correo -->
                <div class="flex w-full flex-col gap-1 text-neutral-600 mt-4">
                    <label for="emailInput" class="w-fit pl-0.5 text-sm poppins-regular">Correo</label>
                    <input id="emailInput" type="email" class="w-full rounded-md border border-neutral-300 bg-neutral-50 px-2 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-not-allowed disabled:opacity-75" name="email" placeholder="Ingresa tu correo" autocomplete="email" />
                </div>
            
                <!-- Select -->
                <div class="flex w-full flex-col gap-1 text-neutral-600 mt-4">
                    <label for="selectInput" class="w-fit pl-0.5 text-sm poppins-regular">Tipo de consulta</label>
                    <select id="selectInput" class="w-full rounded-md border border-neutral-300 bg-neutral-50 px-2 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-not-allowed disabled:opacity-75" name="options">
                        <option value="" disabled selected>Cirugía</option>
                        <option value="option1">Primera consulta</option>
                        <option value="option2">Seguimiento</option>
                        <option value="option3">Otros</option>
                    </select>
                </div>
            
                <!-- Fecha -->
                <div class="flex w-full flex-col gap-1 text-neutral-600 mt-4">
                    <label for="dateInput" class="w-fit pl-0.5 text-sm poppins-regular">Fecha</label>
                    <input id="dateInput" type="date" class="w-full rounded-md border border-neutral-300 bg-neutral-50 px-2 py-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 disabled:cursor-not-allowed disabled:opacity-75" name="date" />
                </div>
            
                <!-- Botón de envío -->
                <div class="mt-6">
                    <button type="submit" class="bg-blue-700 text-white py-3 px-5 rounded-xl poppins-semibold transition transform focus:scale-95 focus:ring-2 ring-blue-300 hover:-translate-y-1 duration-300 hover:shadow-2xl shadow-blue-100">Enviar</button>
                </div>
            </form>
            
        </div>
    </div>
</section>
<section>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3733.1864325195993!2d-103.39265052495413!3d20.661992880897124!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8428add883f64113%3A0x237915a299dacc79!2sAv.%20Chapalita%201005%2C%20Chapalita%2C%2044500%20Guadalajara%2C%20Jal.!5e0!3m2!1ses-419!2smx!4v1734656919252!5m2!1ses-419!2smx" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

@endsection