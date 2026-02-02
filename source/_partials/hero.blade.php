<section class="bg-gradient-to-t from-blue-800 to-blue-500 relative overflow-hidden pt-20 md:pt-0">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 px-5 items-center h-full relative z-20 pt-5 md:pt-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
        <div class="text-white flex items-center">
            <div class="space-y-5">
                <span class="text-xl libre-baskerville-bold">Confia tu vida en nuestro equipo</span>
                <x-h1light>Cirugía laparoscopica avanzada</x-h1light>
                <x-textbaselight>
                 Con años de experiencia y un enfoque en técnicas mínimamente invasivas, yo y mi equipo estamos comprometido a ofrecer soluciones quirúrgicas precisas, seguras y con una rápida recuperación. Aquí encontrarás información sobre sus servicios, experiencia y cómo puede ayudarte a mejorar tu calidad de vida.
                 </x-textbaselight>
                 <div>
                     <a href="{{ $page->baseUrl }}/servicios">
                         <x-buttonwhite>
                             Ver procedimientos
                         </x-buttonwhite>
                     </a>
                 </div>
            </div>
        </div>
       <picture class="flex items-end">
           <source srcset="/assets/images/hero.webp" type="image/webp">
            <img class="transform translate-y-12" src="/assets/images/hero.png" alt="{{ $page->title }}">
       </picture>
    </div>
    <div class="absolute bottom-0 w-full left-0 transform rotate-180 scale-x-[-1] z-10">
        <svg class="h-56" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="#FFFFFF"><path d="M500 80.7C358 68 0 4 0 4V0h1000v84.7c-216 23.3-358 8.6-500-4Z" opacity=".3"></path><path d="M500 65.7C358 53 0 4 0 4V0h1000v62.7c-216 23.3-358 15.6-500 3Z" opacity=".5"></path><path d="M500 50.7C358 38 0 4 0 4V0h1000v40.7C784 64 642 63.3 500 50.7Z"></path></svg>
    </div>
    <div class="absolute bottom-0 right-20 z-0 transform scale-150">
        <img src="/assets/images/iso.svg" alt="Fondo">
    </div>
</section>