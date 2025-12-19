@extends('layouts.master')

@section('content')
    <section id="content">
        <header class="mb-3">
            <h4 class="title is-4">{{
                isset($user) === true || isset($category) === true ?
                __('list_of_tickets_of') . ' ' . (isset($user) === true ? $user->full_name : $category->title) :
                __('list_of_tickets')
            }}</h4>
        </header>
        @include('tickets._table', ['isMinimal' => false,])
    </section>
@endsection
