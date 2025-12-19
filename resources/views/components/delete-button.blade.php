<form action="{{ $route }}" class="is-inline-block" method="post">
    @csrf
    @method('delete')
    <button
        class="button is-danger{{ $isSmall === true ? ' is-small' : '' }}"
        data-confirm="true"
        type="submit"
    >{{ $text }}</button>
</form>
<div class="modal">
    <div class="modal-background"></div>
    <div class="modal-card">
        <header class="modal-card-head">
            <p class="modal-card-title">{{ __('apply_changes') }}</p>
        </header>
        <section class="modal-card-body">{{ __('are_you_sure_you_want_to_delete_this_item') }}</section>
        <footer class="modal-card-foot">
            <div class="buttons">
                <button class="button" data-dismiss="true" type="button">{{ __('cancel') }}</button>
                <button class="button is-success" data-submit="true" type="button">{{ __('confirm') }}</button>
            </div>
        </footer>
    </div>
</div>