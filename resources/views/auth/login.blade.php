@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet is-one-third-desktop">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('login') }}</h4>
            </header>
            <form action="{{ route('login.perform') }}" id="login-form" method="post">
                @csrf
                <div class="field">
                    <label class="label" for="email-input">{{ __('email_address') }}:</label>
                    <div class="control">
                        <input
                            autofocus
                            class="input"
                            type="email"
                            value="{{ old('email') ?? '' }}"
                            {!! Guard::writeHtmlAttributes($rules, 'email') !!}
                        >
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="password-input">{{ __('password') }}:</label>
                    <div class="control">
                        <input class="input" type="password"{!! Guard::writeHtmlAttributes($rules, 'password') !!}>
                    </div>
                </div>
                <div class="field">
                    <div class="control">
                        <label class="checkbox">
                            <input id="remember-me-input" name="remember" type="checkbox"> {{ __('remember_me') }}
                        </label>
                    </div>
                </div>
                <div class="field">
                    <a href="{{ route('forgot-password.show') }}">{{ __('forgot_password') }}</a>
                </div>
                <div class="buttons is-centered">
                    <button class="button is-primary" type="submit">{{ __('login') }}</button>
                    <a href="{{ route('register.show') }}" class="button is-secondary">{{ __('register') }}</a>
                </div>
            </form>
        </div>
    </section>
@endsection
