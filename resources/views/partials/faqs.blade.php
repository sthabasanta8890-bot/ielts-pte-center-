<div class="space-y-3">
    @foreach ($faqs as $faq)
        <details class="group rounded-xl border border-slate-200 bg-white px-5">
            <summary class="flex list-none items-center justify-between gap-3 py-4 font-bold text-navy">{{ $faq->question }}<x-ui-icon name="chevron" class="transition group-open:rotate-180" /></summary>
            <p class="pb-4">{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
