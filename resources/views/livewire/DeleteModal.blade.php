<div class="modal fade" id="delete{{ $my_parent->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    {{ trans('Parent_trans.Delete_parent')  . ' ' .$my_parent->Name_Father }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{ trans('Parent_trans.Delete_warning') }}
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-dismiss="modal">{{ trans('My_Classes_trans.Close') }}</button>
                    <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $my_parent->id }})"
                        data-dismiss="modal" title="{{ trans('Parent_trans.Delete_warning') }}"><i class="fa fa-trash fa-2x"></i></button>

                </div>
            </div>
        </div>
    </div>
</div>
