@php
    use App\Helpers\I18n;
    use App\Models\Category;
@endphp
@if ($tickets->count() > 0)
    <div class="table-container">
        <table class="table is-fullwidth">
            <thead>
                <tr>
                    @if ($isMinimal === false)
                        <th class="has-text-right">{{ __('id') }}</th>
                    @endif
                    <th class="has-text-right">{{ __('title') }}</th>
                    @if (isset($category) == false)
                        <th class="has-text-right">{{ __('category') }}</th>
                    @endif
                    @if ($isMinimal === false && isset($user) == false)
                        <th class="has-text-right">{{ __('user') }}</th>
                    @endif
                    <th class="has-text-right">{{ __('status') }}</th>
                    <th class="has-text-right">{{ __('updated_at') }}</th>
                    @if ($isMinimal === false)
                        <th class="has-text-right">{{ __('posts_count') }}</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($tickets as $ticket)
                    <tr>
                        @if ($isMinimal === false)
                            <td>{{ I18n::formatPersianNumber($ticket->id) }}</td>
                        @endif
                        <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                        @if (isset($category) == false)
                            <td>{!!
                                auth()->guard()->user()->can('view', Category::class) ?
                                    '<a href="' . route('categories.show', $ticket->category) . '">' .
                                        $ticket->category->title .
                                        '</a>' :
                                    $ticket->category->title
                            !!}</td>
                        @endif
                        @if ($isMinimal === false && isset($user) == false)
                            <td><x-user-link :user="$ticket->user" /></td>
                        @endif
                        <td>{{ __('status_' . $ticket->status) }}</td>
                        <td>{{ I18n::formatHumanDate($ticket->updated_at) }}</td>
                        @if ($isMinimal === false)
                            <td>{{ I18n::formatPersianNumber($ticket->posts()->count()) }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$tickets" />
@else
    {{ __('no_item_has_been_found') }}
@endif