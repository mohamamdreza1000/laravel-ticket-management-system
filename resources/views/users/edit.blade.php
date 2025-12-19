@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('edit_user') }}: {{ $user->full_name }}</h4>
            </header>
            <form action="{{ route('users.update', $user) }}" id="edit-user-form" method="post">
                @csrf
                @method('patch')
                <div class="field">
                    <label class="label" for="full-name-input">{{ __('full_name') }}:</label>
                    <div class="control">
                        <input
                            class="input"
                            type="text"
                            value="{{ old('full_name', $user->full_name ?? '') ?? '' }}"
                            {!! Guard::writeHtmlAttributes($rules, 'full_name') !!}
                        >
                    </div>
                </div>
                <div class="checkboxes">
                    <label class="checkbox"><input
                        type="checkbox"
                        value="1"
                        @checked(boolval(old('is_admin', $user->is_admin ?? '') ?? '') === true)
                        {!! Guard::writeHtmlAttributes($rules, 'is_admin') !!}
                    > {{ __('administrator') }}</label>
                </div>
                <div class="buttons is-centered">
                    <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
