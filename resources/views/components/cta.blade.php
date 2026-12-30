<section class="wrap py-10">
    <div class="flex flex-col items-start gap-5 rounded-2xl bg-gradient-to-r from-navy to-navy-700 px-6 py-8 text-white sm:px-10 md:flex-row md:items-center">
        <x-ui-icon name="plane" class="hidden size-12 md:block" />
        <div class="flex-1">
            <h2 class="text-2xl text-white">Ready to Start Your Journey?</h2>
            <p class="mt-1 text-blue-100">Book a free consultation today and take the first step towards your global dream.</p>
        </div>
        <a href="{{ route('book') }}" class="btn-light">Book Now <x-ui-icon name="arrow" class="size-4" /></a>
    </div>
</section>
