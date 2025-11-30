<!-- Navbar -->
@php
$menuItems = [
    [
        'title' => 'Home',
        'slug' => ''
    ],
    [
        'title' => 'About us',
        'slug' => 'about-us'
    ],
    [
        'title' => 'Services',
        'slug' => 'services'
    ],
    [
        'title' => 'Rent a car',
        'slug' => 'car-rent'
    ],
    [
        'title' => 'Contact us',
        'slug' => 'contact-us'
    ]
];
$menuItemClass = 'hover:text-blue-400';
$menuActiveItemClass = 'text-blue-400';
@endphp
<header class="bg-gray-950/80 fixed w-full z-50 backdrop-blur">
    <nav class="flex justify-between items-center px-8 py-4">
        <div class="flex items-center gap-3">
            <img src="{{ asset('assets/Logo.png') }}" class="h-12 logo">
            <h1 class="text-2xl font-bold tracking-wide">LOCKSTONE INTELLIGENCE</h1>
        </div>

        <ul class="hidden md:flex space-x-8 text-sm uppercase font-semibold">
            @foreach($menuItems as $menu)
                <li><a href="{{ route('page', ['slug' => $menu['slug']]) }}" class="@if(request()->path() == '') {{ $menuActiveItemClass }} @else {{ $menuItemClass }} @endif">{{$menu['title']}}</a></li>
            @endforeach
        </ul>
    </nav>
</header>