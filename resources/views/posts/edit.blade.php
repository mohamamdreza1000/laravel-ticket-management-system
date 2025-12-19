@php
    use App\Helpers\Guard;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('edit_post') }}</h4>
            </header>
            <form action="{{ route('posts.update', $post) }}" id="edit-post-form" method="post">
                @csrf
                @method('patch')
                @include('posts._content')
                <div class="buttons is-centered">
                    <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
