@php
    use App\Helpers\Guard;
@endphp
<form action="{{ $action }}" id="{{ $isEdit === true ? 'edit' : 'new' }}-ticket-form" method="post">
    @csrf
    @if ($isEdit === true)
        @method('patch')
    @endif
    <div class="field">
        <label class="label" for="title-input">{{ __('title') }}:</label>
        <div class="control">
            <input
                autofocus
                class="input"
                type="text"
                value="{{ old('title', $ticket->title ?? '') ?? '' }}"
                {!! Guard::writeHtmlAttributes($rules, 'title') !!}
            >
        </div>
    </div>
    @if ($isEdit === true)
        <div class="field">
            <label class="label" for="status-input">{{ __('status') }}:</label>
            @foreach (explode(',', explode(':', $rules['status'][1])[1]) as $status)
                <label class="radio"><input
                    type="radio"
                    value="{{ $status }}"
                    @checked(strval(old('status', $ticket->status ?? '') ?? '') === $status)
                    {!! Guard::writeHtmlAttributes($rules, 'status') !!}
                > {{ __('status_' . $status) }}</label>
            @endforeach
        </div>
    @endif
    <div class="field">
        <label class="label" for="category-input">{{ __('category') }}:</label>
        <div class="control">
            <div class="select">
                <select{!! Guard::writeHtmlAttributes($rules, 'category_id') !!}>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(intval(old('category_id', $ticket->category->id ?? '') ?? '') === $category->id)
                        >{{ $category->title }}</title>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    @if ($isEdit === false)
        @include('posts._content')
    @endif
    <div class="buttons is-centered">
        <button class="button is-primary" type="submit">{{ __('submit') }}</button>
    </div>
</form>
