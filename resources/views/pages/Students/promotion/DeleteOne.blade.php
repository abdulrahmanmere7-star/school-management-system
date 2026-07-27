<!-- Deleted inFormation Student -->
<div class="modal fade" id="DeleteOne{{ $promotion->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">{{ trans('Students_trans.undo_all') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('roll_back_one') }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <input type="hidden" name="promotion_id" value="{{ $promotion->id ?? '' }}">

                    <h5 style="font-family: 'Cairo', sans-serif;">{{ trans('Students_trans.undo_all_confirmation') }}</h5>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('Students_trans.Close') }}</button>
                        <button class="btn btn-danger">{{ trans('Students_trans.undo_all') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
