@if ($errors->any() === true || session('success') !== null || session('warning') !== null )
    <section class="container mb-3 px-3" id="alert">
        <div class="message is-{{
            $errors->any() === true ?
                'danger' :
                (session('success') !== null ? 'success' : 'warning')
        }}">
            <div class="message-body is-flex is-align-items-center">
                @if ($errors->any() === true)
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{!! $error !!}</li>
                        @endforeach
                    </ul>
                @else
                    <span>{!! session('success') ?? session('warning') !!}</span>
                    @if (session('show_resend_form') !== null)
                        <form
                            id="verification-resend-form"
                            method="post"
                            class="is-inline-block mr-2"
                            action="{{ route('verify.resend') }}"
                        >
                            @csrf
                            <button
                                type="submit"
                                class="button is-small is-warning"
                            >{{ __('resend') }}</button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </section>
@endif
