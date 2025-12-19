@php
    use App\Helpers\I18n;
    use App\Models\Post;
@endphp
@extends('layouts.master')

@section('content')
    <section class="columns is-justify-content-center" id="content">
        <div class="column is-9-tablet">
            <header class="mb-3">
                <h4 class="title is-4">{{ __('ticket_id') }}: {{ $ticket->id }}</h4>
                <h5 class="subtitle is-5 mb-0">{{ __('title') }}: {{ $ticket->title }}</h5>
                <h6 class="subtitle is-6 mb-0">{{ __('category') }}: {{ $ticket->category->title }}</h6>
                <h6
                    class="subtitle is-6 mb-0"
                >{{ __('date_created') }}: {{ I18n::formatPersianDate($ticket->created_at) }}</h6>
                <h6 class="subtitle is-6">{{ __('status') }}: {{ __('status_' . $ticket->status) }}</h6>
                @canany(['update', 'delete',], $ticket)
                    <div class="buttons is-right">
                        @can('update', $ticket)
                            <a
                                class="button is-info"
                                href="{{ route('tickets.edit', $ticket) }}"
                            >{{ __('edit_ticket') }}</a>
                        @endcan
                        @can('delete', $ticket)
                            <x-delete-button
                                route="{{ route('tickets.destroy', $ticket) }}"
                                text="{{ __('delete_ticket') }}"
                                :isSmall="false"
                            />
                        @endcan
                    </div>
                @endcanany
            </header>
            @php
                $posts = $ticket->posts()->orderBy('created_at', 'desc')->orderBy('id', 'desc')->paginate(10);
                $posts->setCollection($posts->getCollection()->reverse()->values());
            @endphp
            @if ($posts->count() > 0)
                @foreach ($posts as $postItem)
                    @include('posts.card')
                @endforeach
                <x-pagination :paginator="$posts" />
            @else
                {{ __('no_item_has_been_found') }}
            @endif
            @can('create', Post::class)
                <section class="box">
                    <header class="mb-3">
                        <h5 class="title is-5">{{ __('create_a_new_post') }}</h5>
                    </header>
                    <form action="{{ route('posts.store', $ticket) }}" id="new-post-form" method="post">
                        @csrf
                        @include('posts._content')
                        <div class="buttons is-centered">
                            <button class="button is-primary" type="submit">{{ __('submit') }}</button>
                        </div>
                    </form>
                </section>
            @endcan
        </div>
    </section>
@endsection
