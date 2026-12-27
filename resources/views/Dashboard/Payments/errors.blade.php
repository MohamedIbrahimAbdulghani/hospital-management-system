{{-- Validation errors with a close button --}}
@if($errors->any())
    <style>
        .rv-errors { display: flex; align-items: flex-start; gap: 12px; padding: 14px 18px; border-radius: 10px; }
        .rv-errors > i { margin-top: 3px; font-size: 18px; }
        .rv-errors ul { flex: 1; margin: 0; padding: 0; list-style: none; }
        .rv-errors .close { position: static; float: none; margin: 0; padding: 0; line-height: 1; color: inherit; opacity: .7; }
        .rv-errors .close:hover { opacity: 1; }
    </style>

    <div class="alert alert-danger rv-errors fade show" role="alert">
        <i class="fa fa-exclamation-circle"></i>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="{{ trans('payments.close') }}">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
