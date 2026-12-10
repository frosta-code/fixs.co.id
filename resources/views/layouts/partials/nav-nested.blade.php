@if($item->children && $item->children->count() > 0)
    <li class="dropdown-item-has-children">
        <a href="{{ $item->url }}" target="{{ $item->target }}" class="dropdown-item d-flex justify-content-between align-items-center">
            <span>{{ $item->title }}</span>
            <i class="fas fa-chevron-right" style="font-size: 11px; margin-left: 10px;"></i>
        </a>
        <ul class="dropdown-menu">
            @foreach($item->children as $child)
                @include('layouts.partials.nav-nested', ['item' => $child])
            @endforeach
        </ul>
    </li>
@else
    <li>
        <a href="{{ $item->url }}" target="{{ $item->target }}" class="dropdown-item">
            {{ $item->title }}
        </a>
    </li>
@endif

