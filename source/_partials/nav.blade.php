<nav 
    x-data="{ mobileMenuIsOpen: false, scrolled: false }" 
    @click.away="mobileMenuIsOpen = false" 
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })" 
    :class="scrolled ? 'bg-blue-900' : 'bg-transparent'" 
    class="flex items-center justify-between fixed w-full top-0 z-50 px-6 py-4 transition-colors duration-300"
    aria-label="Menu {{ $page->title }}"
>
    <!-- Brand Logo -->
    <a href="/" class="text-2xl font-bold text-neutral-900 dark:text-white">
        <img class="max-w-72" src="/assets/images/logo.svg" alt="Logo {{ $page->title }}">
    </a>
    
    <!-- Desktop Menu -->
    <ul class="hidden items-center gap-4 md:flex">
        <li class="py-4"><a href="/" class="w-full text-lg font-medium text-white focus:underline " aria-current="page" aria-label="inicio">Inicio</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/nosotros" class="w-full text-lg font-medium text-white focus:underline " aria-label="nosotros">Nosotros</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/servicios" class="w-full text-lg font-medium text-white focus:underline " aria-label="servicios">Servicios</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/contacto" class="w-full text-lg font-medium text-white focus:underline " aria-label="contacto">Contacto</a></li>
    </ul>
    
    <!-- Mobile Menu Button -->
    <button 
        @click="mobileMenuIsOpen = !mobileMenuIsOpen" 
        :aria-expanded="mobileMenuIsOpen" 
        :class="mobileMenuIsOpen ? 'fixed top-6 right-6 z-20' : null" 
        type="button" 
        class="flex text-white md:hidden" 
        aria-label="mobile menu" 
        aria-controls="mobileMenu"
    >
        <svg x-cloak x-show="!mobileMenuIsOpen" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <svg x-cloak x-show="mobileMenuIsOpen" xmlns="http://www.w3.org/2000/svg" fill="none" aria-hidden="true" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
    </button>
    
    <!-- Mobile Menu -->
    <ul 
        x-cloak 
        x-show="mobileMenuIsOpen" 
        x-transition:enter="transition motion-reduce:transition-none ease-out duration-300" 
        x-transition:enter-start="-translate-y-full" 
        x-transition:enter-end="translate-y-0" 
        x-transition:leave="transition motion-reduce:transition-none ease-out duration-300" 
        x-transition:leave-start="translate-y-0" 
        x-transition:leave-end="-translate-y-full" 
        id="mobileMenu" 
        class="fixed max-h-svh overflow-y-auto inset-x-0 top-0 z-10 flex flex-col divide-y divide-neutral-300 rounded-b-md border-b border-neutral-300 px-6 pb-6 pt-20 md:hidden text-white bg-blue-600"
    >
        <li class="py-4"><a href="/" class="w-full text-lg font-medium text-white focus:underline " aria-current="page" aria-label="inicio">Inicio</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/nosotros" class="w-full text-lg font-medium text-white focus:underline " aria-label="nosotros">Nosotros</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/servicios" class="w-full text-lg font-medium text-white focus:underline " aria-label="servicios">Servicios</a></li>
        <li class="py-4"><a href="{{ $page->baseUrl }}/contacto" class="w-full text-lg font-medium text-white focus:underline " aria-label="contacto">Contacto</a></li>
    </ul>
</nav>
