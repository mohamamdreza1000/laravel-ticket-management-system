@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet is-half-desktop">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('change_password') }}</h4>
            </header>
            <form action="{{ route('change-password.perform') }}" id="change-password-form" method="post">
                @csrf
                <div class="field">
                    <label class="label" for="current-password-input">{{ __('current_password') }}:</label>
                    <div class="control">
                        <input
                            class="input"
                            type="password"
                            {!! Guard::writeHtmlAttributes($rules, 'current_password') !!}
                        >
                    </div>
                </div>
                <div class="field">
                    <label class="label" for="password-input">{{ __('new_password') }}:</label>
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
                    <label class="label" for="password-confirmation-input">{{ __('new_confirm_password') }}:</label>
                    <div class="control">
                        <input
                            class="input"
                            type="password"
                            {!! Guard::writeHtmlAttributes($rules, 'password_confirmation') !!}
                        >
                    </div>
                </div>
                <div class="buttons is-centered">
                    <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
