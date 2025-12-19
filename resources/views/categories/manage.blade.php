@php
    use App\Helpers\Guard;
    use App\Helpers\I18n;
@endphp
@extends('layouts.master')

@section('content')
    <section id="content">
        <header class="mb-3">
            <h4 class="title is-4">{{ __('manage_categories') }}</h4>
        </header>
        <div class="table-container">
            <form action="{{ route('categories.update-all') }}" id="manage-categories-form" method="post">
                @csrf
                <table class="table is-fullwidth">
                    <thead>
                        <tr>
                            <th class="has-text-right">{{ __('id') }}</th>
                            <th class="has-text-right">{{ __('title') }}</th>
                            <th class="has-text-right">{{ __('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ I18n::formatPersianNumber($category->id) }}</td>
                                <td><input
                                    class="input"
                                    type="text"
                                    value="{{ old('title_' . $category->id, $category->title ?? '') ?? '' }}"
                                    {!! Guard::writeHtmlAttributes($rules, 'title', $category->id) !!}
                                ></td>
                                <td>
                                    <button
                                        class="button is-danger"
                                        data-tr-remove="true"
                                        type="button"
                                    >{{ __('delete') }}</button>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="buttons is-centered">
                    <button class="button is-success" data-tr-add="true" type="button">{{ __('add_new') }}</button>
                    <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
