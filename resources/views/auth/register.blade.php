@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet is-half-desktop">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('register') }}</h4>
            </header>
            <form action="{{ route('register.perform') }}" id="register-form" method="post">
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
                    <label class="label" for="full-name-input">{{ __('full_name') }}:</label>
                    <div class="control">
                        <input
                            class="input"
                            type="text"
                            value="{{ old('full_name') ?? '' }}"
                            {!! Guard::writeHtmlAttributes($rules, 'full_name') !!}
                        >
                    </div>
                    <p class="help">{{ __('unchangeable') }}</p>
                </div>
                <div class="field">
                    <label class="label" for="password-input">{{ __('password') }}:</label>
                    <div class="control">
                        <input class="input" type="password"{!! Guard::writeHtmlAttributes($rules, 'password') !!}>
                    </div>
                    <p class="help">{{
                        __(
                            'at_least_8_characters_including_uppercase_and_lowercase_letters_numbers_and_special_char' .
                            'acters'
                        )
                    }}</p>
                </div>
                <div class="field">
                    <label class="label" for="password-confirmation-input">{{ __('confirm_password') }}:</label>
                    <div class="control">
                        <input
                            class="input"
                            type="password"
                            {!! Guard::writeHtmlAttributes($rules, 'password_confirmation') !!}
                        >
                    </div>
                </div>
                <div class="field">
                    <a href="{{ route('login.show') }}">{{ __('already_registered') }}</a>
                </div>
                <div class="buttons is-centered">
                    <button class="button is-success" type="submit">{{ __('register') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
