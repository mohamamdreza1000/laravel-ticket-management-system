@php
    use App\Helpers\I18n;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4
                    class="title is-4"
                    >{{ __('user') }}: {{ $user->full_name }} {!!
                        $user->email_verified_at === null ?
                        '<span title="' . __('not_verified') . '" class="has-text-danger">X</span>' :
                        ''
                    !!}
                </h4>
            </header>
            <div class="box">
                <p><b>{{ __('email_address') }}:</b> {{ $user->email }}</p>
                <p><b>{{ __('status') }}:</b> {{
                    boolval($user->is_admin) === true ? __('administrator') : __('user')
                }}</p>
                <p><b>{{ __('registered_date') }}:</b> {{ I18n::formatPersianDate($user->created_at) }}</p>
                <p><b>{{ __('tickets_count') }}:</b> {{ I18n::formatPersianNumber($user->tickets()->count()) }}</p>
                @if (
                    auth()->guard()->id() === $user->id ||
                    auth()->user()->canAny(['viewTickets', 'update', 'delete',], $user)
                )
                    <footer class="pt-4">
                        <div class="buttons">
                            @if (auth()->guard()->id() === $user->id)
                                <a
                                    class="button is-small is-info"
                                    href="{{ route('change-password.show') }}"
                                >{{ __('change_password') }}</a>
                            @endif
                            @can('viewTickets', $user)
                                <a
                                    class="button is-small is-success"
                                    href="{{ route('users.tickets.index', $user) }}"
                                >{{ __('users_tickets') }}</a>
                            @endcan
                            @can('update', $user)
                                <a
                                    class="button is-small is-warning"
                                    href="{{ route('users.edit', $user) }}"
                                >{{ __('edit_user') }}</a>
                            @endcan
                            @can('delete', $user)
                                <x-delete-button
                                    route="{{ route('users.destroy', $user) }}"
                                    text="{{ __('delete_user') }}"
                                    :isSmall="true"
                                />
                            @endcan
                        </div>
                    </footer>
                @endif
            </div>
        </div>
    </section>
@endsection