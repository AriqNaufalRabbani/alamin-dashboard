@php
    $children = $allMenus->where('parent_id', $menu->id);
@endphp

@if($children->count() > 0)

    <div class="nav-item" data-acc="menu-{{ $menu->id }}">
        <i class="fa-solid {{ $menu->icon }} ic"></i>
        <span class="lbl">{{ $menu->name }}</span>
        <i class="fa-solid fa-chevron-right arr"></i>
    </div>

    <div class="acc-body" id="menu-{{ $menu->id }}">
        <div class="sub-list">

            @foreach($children as $child)
                @include('layouts.partials.sidebar-item', ['menu' => $child, 'allMenus' => $allMenus])
            @endforeach

        </div>
    </div>

@else

    <a class="{{ $menu->level == 1 ? 'nav-item' : ($menu->level == 2 ? 'sub-item' : 'sub2-item') }} {{ request()->is(ltrim($menu->url,'/').'*') ? 'active' : '' }}"
       href="{{ $menu->url ? url($menu->url) : '#' }}">

        <i class="fa-solid {{ $menu->icon ?? 'fa-circle' }} ic"></i>
        <span class="lbl">{{ $menu->name }}</span>
    </a>

@endif