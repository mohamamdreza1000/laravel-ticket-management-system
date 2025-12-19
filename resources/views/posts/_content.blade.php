@php
    use App\Helpers\Guard;
@endphp
<div class="field">
    <label class="label" for="content-input">{{ __('content') }}:</label>
    <div class="control">
        <textarea
            class="textarea"
            data-autoresize="true"
            {!! Guard::writeHtmlAttributes($rules, 'content') !!}
        >{{ old('content', $post->content ?? '') ?? '' }}</textarea>
    </div>
</div>
