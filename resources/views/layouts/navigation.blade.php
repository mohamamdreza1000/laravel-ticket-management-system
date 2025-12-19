<nav class="navbar" id="navbar">
    <div class="container px-3">
        <a class="navbar-burger" data-target="navbar-basic">
            <svg class="burger-icon" width="52" height="52" viewBox="0 0 54 54" stroke="currentColor" fill="none">
                <line class="line line1" x1="4" y1="17" x2="50" y2="17" stroke-width="4" />
                <line class="line line2" x1="4" y1="27" x2="50" y2="27" stroke-width="4" />
                <line class="line line3" x1="4" y1="37" x2="50" y2="37" stroke-width="4" />
            </svg>
        </a>
        <div id="navbar-basic" class="navbar-menu p-0">
            @php
                $menu = [
                    [
                        'label' =>  __('dashboard'),
                        'route' =>  'home',
                        'auth'  =>  'all',
                    ],
                    [
                        'label' =>  __('login'),
                        'route' =>  'login.show',
                        'auth'  =>  'guest',
                    ],
                    [
                        'label' =>  __('register'),
                        'route' =>  'register.show',
                        'auth'  =>  'guest',
                    ],
                ];
            @endphp
            @foreach ($menu as $item)
                @if (
                    $item['auth'] === 'all' ||
                    (
                        ($item['auth'] === 'guest' && auth()->check() === false) ||
                        ($item['auth'] === 'auth' && auth()->check() === true)
                    )
                )
                    <a
                        class="navbar-item{{
                            request()->routeIs($item['route']) === true ? ' is-active' : ''
                        }}"
                        href="{{ route($item['route']) }}"
                    >{{ $item['label'] }}</a>
                @endif
            @endforeach
            @auth
                <form action="{{ route('logout.perform') }}" id="logout-form" method="post">
                    @csrf
                    <button class="navbar-item is-laca-100height" type="submit">{{ __('logout') }}</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
