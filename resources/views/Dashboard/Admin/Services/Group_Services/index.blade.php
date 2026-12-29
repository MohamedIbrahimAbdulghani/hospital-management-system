{{-- Delete popup styles --}}
<style>
    [x-cloak] { display: none !important; }
    .gs-overlay { position: fixed; inset: 0; z-index: 1050; display: flex; align-items: flex-start; justify-content: center; padding: 60px 16px; background: rgba(0, 0, 0, .45); }
    .gs-modal { width: 100%; max-width: 420px; padding: 28px 24px; background: #fff; border-top: 5px solid #ee335e; border-radius: 12px; box-shadow: 0 15px 40px rgba(0, 0, 0, .25); text-align: center; }
    .gs-icon { width: 64px; height: 64px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #fdebef; color: #ee335e; font-size: 26px; }
    .gs-title { color: #ee335e; font-weight: 700; }
    .gs-name { font-weight: 700; color: #031b4e; }
    .gs-modal .btn { min-width: 110px; margin: 0 4px; }
    /* Slide down animation */
    .gs-slide { transition: transform .3s ease, opacity .3s ease; }
    .gs-up { transform: translateY(-100px); opacity: 0; }
    .gs-down { transform: translateY(0); opacity: 1; }
</style>



    <div class="pr-1 mb-3 mb-xl-0">
        <button class="btn btn-primary pull-right" wire:click="show_form_add" type="button"> {{ trans('group_service.add_group_services') }}</button>
    </div> <br>
{{-- Groups table --}}
<div wire:ignore wire:key="groups-table-{{ $groups->count() }}" x-data x-init="setTimeout(() => $($refs.table).DataTable({ language: { searchPlaceholder: 'Search...', sSearch: '', lengthMenu: '_MENU_' } }))">

    <div class="table-responsive">
        <table x-ref="table" class="table text-md-nowrap" id="groups_table" data-page-length="50" style="text-align: center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ trans('group_service.group_name') }}</th>
                    <th>{{ trans('group_service.total_with_tax') }}</th>
                    <th>{{ trans('group_service.notes') }}</th>
                    <th>{{ trans('group_service.Processes') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groups as $group)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $group->name }}</td>
                        <td>{{ number_format($group->total_with_tax, 2) }}</td>
                        <td>{{ $group->notes }}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" wire:click="edit({{ $group->id }})">
                                <i class="fa fa-edit"></i>
                            </button>
                            {{-- Open the delete popup --}}
                            <button type="button" class="btn btn-danger btn-sm"
                                    x-on:click="$dispatch('confirm-delete', { id: @js($group->id), name: @js($group->name) })">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Delete confirmation popup --}}
<div x-data="{ open: false, id: null, name: '' }"
     x-on:confirm-delete.window="open = true; id = $event.detail.id; name = $event.detail.name"
     x-on:keydown.escape.window="open = false">

    {{-- Dark background --}}
    <div class="gs-overlay" x-show="open" x-cloak x-transition.opacity.duration.300ms x-on:click.self="open = false">

        {{-- Popup box --}}
        <div class="gs-modal" x-show="open"
             x-transition:enter="gs-slide" x-transition:enter-start="gs-up" x-transition:enter-end="gs-down"
             x-transition:leave="gs-slide" x-transition:leave-start="gs-down" x-transition:leave-end="gs-up">

            <div class="gs-icon"><i class="fa fa-trash"></i></div>
            <h5 class="gs-title">{{ trans('group_service.delete_title') }}</h5>
            <p class="mb-1 text-muted">{{ trans('group_service.delete_confirm') }}</p>
            <p class="gs-name" x-text="name"></p>

            {{-- Cancel --}}
            <button type="button" class="btn btn-light" x-on:click="open = false">
                {{ trans('group_service.cancel') }}
            </button>

            {{-- Delete then close --}}
            <button type="button" class="btn btn-danger" wire:loading.attr="disabled" wire:target="delete"
                    x-on:click="$wire.delete(id).then(() => open = false)">
                {{ trans('group_service.delete') }}
            </button>
        </div>
    </div>
</div>
