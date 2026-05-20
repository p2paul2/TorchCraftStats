<div class="fixed z-50 bottom-6 right-6"
     x-data="{show_backToTop: false}"
     x-cloak
     x-show="show_backToTop"
     x-transition:enter="transform transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-4 scale-75"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     x-transition:leave="transform transition ease-in duration-300"
     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
     x-transition:leave-end="opacity-0 translate-y-4 scale-75"
     @scroll.window="show_backToTop = window.scrollY > 30">
    <x-mary-button title="Scroll to top" aria-label="Scroll to top"
                   @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                   class="btn-error btn-circle">
        <i class="fas fa-arrow-up"></i>
    </x-mary-button>
</div>
