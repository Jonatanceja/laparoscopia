<section class="px-5 py-10 md:py-16 space-y-10 relative z-0" data-aos="fade-up" data-aos-easing="ease-in-out" data-aos-duration="1000">
    <div class="space-y-5 max-w-6xl mx-auto relative z-20">
        <x-h2>Preguntas Frecuentes</x-h2>
        <div class="w-full divide-y divide-neutral-300 overflow-hidden rounded-md text-neutral-600">
            @foreach ($page->faq as $item)
            <div x-data="{ isExpanded: false }" class="divide-y divide-neutral-300 ">
                <button id="controlsAccordionItemOne" type="button" class="flex w-full items-center justify-between gap-4 p-4 text-left underline-offset-2 hover:bg-neutral-50/75 focus-visible:bg-neutral-50/75 focus-visible:underline focus-visible:outline-none libre-baskerville-bold text-blue-900" aria-controls="accordionItemOne" @click="isExpanded = ! isExpanded" :class="isExpanded ? 'text-onSurfaceStrong dark:text-onSurfaceDarkStrong font-bold'  : 'text-onSurface dark:text-onSurfaceDark font-medium'" :aria-expanded="isExpanded ? 'true' : 'false'">
                    {{ $item->question }}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true" :class="isExpanded  ?  'rotate-180'  :  ''">
                       <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>
                <div x-cloak x-show="isExpanded" id="accordionItemOne" role="region" aria-labelledby="controlsAccordionItemOne" x-collapse>
                    <div class="p-4 text-sm sm:text-base prose min-w-full">
                        {!! $item->content !!}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
</section>