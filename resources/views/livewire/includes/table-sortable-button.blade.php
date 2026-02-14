 <button wire:click='setSortBy("{{ $name }}")' class="flex items-center cursor-pointer">
     <span>{{ $displayName }}</span>
     <svg class="fill-transparent w-22px h-22px -mb-1">
         @if ($sortBy !== $name)
             <use xlink:href="#icon-chevron-up-down-mini"></use>
         @elseif ($sortDir === 'ASC')
             <use xlink:href="#icon-chevron-down-mini"></use>
         @else
             <use xlink:href="#icon-chevron-up-mini"></use>
         @endif
     </svg>
 </button>
