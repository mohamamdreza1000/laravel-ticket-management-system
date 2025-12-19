@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('create_a_new_ticket') }}</h4>
            </header>
            @include('tickets._form', ['action' => route('tickets.store'), 'isEdit' => false,])
        </div>
    </section>
@endsection
