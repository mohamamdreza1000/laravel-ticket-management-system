@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet is-half-desktop">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('forgot_password') }}</h4>
            </header>
            <form action="{{ route('forgot-password.send') }}" id="forgot-password-form" method="post">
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
                <div class="buttons is-centered">
                    <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
