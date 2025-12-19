@php
    use App\Helpers\I18n;
@endphp
@extends('layouts.master')

@section('content')
    <section id="content">
        <header class="mb-3">
            <h4 class="title is-4">{{ __('list_of_users') }}</h4>
        </header>
        @if ($users->count() > 0)
            <div class="table-container">
                <table class="table is-fullwidth">
                    <thead>
                        <tr>
                            <th class="has-text-right">{{ __('id') }}</th>
                            <th class="has-text-right">{{ __('email_address') }}</th>
                            <th class="has-text-right">{{ __('full_name') }}</th>
                            <th class="has-text-right">{{ __('status') }}</th>
                            <th class="has-text-right">{{ __('registered_date') }}</th>
                            <th class="has-text-right">{{ __('tickets_count') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr{!! $user->email_verified_at === null ? ' class="is-info"' : '' !!}>
                                <td>{{ I18n::formatPersianNumber($user->id) }}</td>
                                <td>{{ $user->email }}</td>
                                <td><x-user-link :user="$user" /></td>
                                <td>{{ boolval($user->is_admin) === true ? __('administrator') : __('user') }}</td>
                                <td>{{ I18n::formatHumanDate($user->created_at) }}</td>
                                <td>{{ I18n::formatPersianNumber($user->tickets()->count()) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <small>{{ __('nonwhite_items_in_the_table_have_not_yet_verified_their_email') }}</small>
            </div>
            <x-pagination :paginator="$users" />
        @else
            {{ __('no_item_has_been_found') }}
        @endif
    </section>
@endsection
