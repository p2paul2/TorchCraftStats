@props(['start', 'middle', 'end'])
<div class="flex gap-2 mb-2 md:mb-0">
    <div class="w-full overflow-x-scroll rounded-lg lg:overflow-visible">
        <div class="flex divide-x divide-gray-800 row place-items-start">
            <button
                type="button"
                {{ $start->attributes }}
                {{ $start->attributes->class('align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none first:rounded-l-lg -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600') }}>
                {{ $start }}
            </button>
            <button
                type="button"
                {{ $middle->attributes }}
                {{ $middle->attributes->class('align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none -mr-px data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600') }}>
                {{ $middle }}
            </button>
            <button
                type="button"
                {{ $end->attributes }}
                {{ $end->attributes->class('align-middle select-none font-sans font-bold text-center uppercase transition-[box-shadow,opacity,background-color,color] text-xs py-3 px-6 shadow-md shadow-black/10 hover:shadow-lg hover:shadow-black/20 focus:opacity-85 focus:shadow-none active:opacity-85 active:shadow-none last:rounded-r-lg data-[state=active]:dark:bg-amber-800 data-[state=active]:bg-amber-600') }}>
                {{ $end }}
            </button>
        </div>
    </div>
</div>
