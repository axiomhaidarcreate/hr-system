@props(['title', 'value', 'subValue' => null, 'trend' => null, 'trendType' => 'up', 'bgColor' => 'bg-white', 'textColor' => 'text-slate-800', 'iconBg' => 'bg-primary-light', 'iconColor' => 'text-primary'])

<div class="{{ $bgColor }} rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-between h-full hover:shadow-md transition-shadow">
    <div class="flex justify-between items-start mb-4">
        <div>
            @if($trend)
                <div class="inline-flex flex-row-reverse items-center gap-1 text-xs font-semibold px-2 py-1 rounded-md mb-2 {{ $trendType === 'up' ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3 h-3">
                        @if($trendType === 'up')
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5l15 15m0 0V8.25m0 11.25H8.25" />
                        @endif
                    </svg>
                    <span dir="ltr">{{ $trend }}</span>
                </div>
            @endif
        </div>
        
        <div class="w-12 h-12 rounded-xl flex items-center justify-center {{$iconBg}} {{$iconColor}}">
            {{ $slot }}
        </div>
    </div>
    
    <div>
        <h3 class="text-sm font-medium {{ $bgColor === 'bg-white' ? 'text-slate-500' : 'text-white/80' }} mb-1">{{ $title }}</h3>
        <div class="flex items-baseline gap-2">
            <span class="text-2xl font-bold {{ $textColor }}">{{ $value }}</span>
            @if($subValue)
                <span class="text-sm font-medium {{ $bgColor === 'bg-white' ? 'text-slate-400' : 'text-white/60' }}">{{ $subValue }}</span>
            @endif
        </div>
    </div>
</div>
