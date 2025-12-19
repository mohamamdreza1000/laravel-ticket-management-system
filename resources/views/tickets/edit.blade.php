@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('edit_ticket') }}</h4>
            </header>
            @include('tickets._form', ['action' => route('tickets.update', $ticket), 'isEdit' => true,])
        </div>
    </section>
@endsection
