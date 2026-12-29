{{-- Receipt delete popup, same design as invoices --}}
@once
    <style>
        .del-modal .modal-dialog { width: 420px; max-width: calc(100% - 32px); margin: 60px auto; }
        .del-modal .del-box { padding: 28px 24px; text-align: center; white-space: normal; background: #fff; border: 0; border-top: 4px solid #ee335e; border-radius: 12px; box-shadow: 0 15px 40px rgba(0, 0, 0, .2); }
        .del-modal.show { animation: del-fade .25s ease-out; }
        .del-modal.show .del-box { animation: del-drop .35s ease-out; }
        @@keyframes del-fade { from { opacity: 0; } to { opacity: 1; } }
        @@keyframes del-drop { from { opacity: 0; transform: translateY(-80px); } to { opacity: 1; transform: translateY(0); } }
        .del-icon { display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; margin: 0 auto 16px; font-size: 28px; color: #ee335e; background: #fdebef; border-radius: 50%; }
        .del-title { margin-bottom: 8px; font-size: 18px; font-weight: 700; color: #ee335e; }
        .del-text { margin-bottom: 4px; color: #7987a1; }
        .del-name { display: block; margin-bottom: 18px; color: #031b4e; }
        .del-actions { display: flex; justify-content: center; gap: 12px; }
        .del-actions .btn { min-width: 110px; padding: 8px 16px; }
    </style>
@endonce

<div class="modal fade del-modal" id="delete{{ $receipt->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content del-box">
            <div class="del-icon"><i class="fa fa-trash"></i></div>
            <div class="del-title">{{ trans('invoices.confirm_title') }}</div>
            <p class="del-text">{{ trans('invoices.confirm_delete') }}</p>
            <strong class="del-name">{{ $receipt->patients?->name ?? trans('receipts.unknown_patient') }} - {{ number_format($receipt->amount, 2) }}</strong>

            <form action="{{ route('admin.receipts.destroy', $receipt->id) }}" method="post" class="del-actions">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-light" data-dismiss="modal">{{ trans('invoices.cancel') }}</button>
                <button type="submit" class="btn btn-danger">{{ trans('invoices.delete') }}</button>
            </form>
        </div>
    </div>
</div>
