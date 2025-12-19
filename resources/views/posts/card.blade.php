@php
    use App\Helpers\I18n;
@endphp
<article class="box" id="post-{{ $postItem->id }}">
    <div class="media">
        <div class="media-content">
            <div class="content">
                <header>
                    <strong class="pl-1"><x-user-link :user="$postItem->user" /></strong>{!!
                        boolval($postItem->user->is_admin) === true ?
                        '<small class="pl-1"> - ' . __('administrator') . ' - </small>' :
                        ''
                    !!}<small>{{ I18n::formatHumanDate($postItem->updated_at) }}</small>{!!
                        $postItem->updated_at->notEqualTo($postItem->created_at) ?
                        '<small class="pr-1 has-text-danger">' . __('edited') . '</small>' :
                        ''
                    !!}
                </header>
                <p class="has-text-justified">{!! nl2br(e($postItem->content)) !!}</p>
                @canany(['update', 'delete',], $postItem)
                    <footer>
                        <div class="buttons">
                            @can('update', $postItem)
                                <a
                                    class="button is-small is-warning"
                                    href="{{ route('posts.edit', $postItem) }}"
                                >{{ __('edit') }}</a>
                            @endcan
                            @can('delete', $postItem)
                                <x-delete-button
                                    route="{{ route('posts.destroy', $postItem) }}"
                                    text="{{ __('delete') }}"
                                />
                            @endcan
                        </div>
                    </footer>
                @endcanany
            </div>
        </div>
    </div>
</article>
