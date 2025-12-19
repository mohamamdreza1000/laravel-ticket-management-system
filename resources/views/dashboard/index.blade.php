@php
    use App\Models\Ticket;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('dashboard') }}</h4>
            </header>
            <div class="box">
                @auth
                    @php
                        $userMenu = [
                            [
                                'can_title'     =>  'create',
                                'can_params'    =>  Ticket::class,
                                'route'         =>  route('tickets.create'),
                                'title'         =>  __('create_a_new_ticket'),
                            ],
                            [
                                'can_title'     =>  'view',
                                'can_params'    =>  auth()->guard()->user(),
                                'route'         =>  route('users.show', auth()->guard()->user()),
                                'title'         =>  __('my_profile'),
                            ],
                        ];
                        $adminMenu = [
                            [
                                'route'         =>  route('tickets.index'),
                                'title'         =>  __('list_of_tickets'),
                            ],
                            [
                                'route'         =>  route('categories.manage'),
                                'title'         =>  __('manage_categories'),
                            ],
                            [
                                'route'         =>  route('users.index'),
                                'title'         =>  __('list_of_users'),
                            ],
                        ];
                    @endphp
                    <aside class="menu">
                        <p class="menu-label">{{ __('general') }}</p>
                        <ul class="menu-list">
                            @foreach ($userMenu as $item)
                                @can($item['can_title'], $item['can_params'])
                                    <li>
                                        <a class="has-text-right" href="{{ $item['route'] }}">{{ $item['title'] }}</a>
                                    </li>
                                @endcan
                            @endforeach
                        </ul>
                        @if (boolval(auth()->guard()->user()?->is_admin) === true)
                            <p class="menu-label">{{ __('administration') }}</p>
                            <ul class="menu-list">
                                @foreach ($adminMenu as $item)
                                    <li>
                                        <a class="has-text-right" href="{{ $item['route'] }}">{{ $item['title'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </aside>
                @else
                    <a href="{{ route('login.show') }}">{{ __('please_login') }}</a>
                @endauth
            </div>
            @auth
                <section class="box">
                    <header>
                        <h5 class="title is-5">{{ __('users_tickets') }}</h5>
                    </header>
                    @php
                        $tickets = auth()->guard()
                            ->user()
                            ->tickets()
                            ->orderBy('created_at', 'desc')
                            ->orderBy('id', 'desc')
                            ->paginate(10);
                    @endphp
                    @include('tickets._table', ['isMinimal' => true,])
                </section>
            @endauth
        </div>
    </section>
@endsection
