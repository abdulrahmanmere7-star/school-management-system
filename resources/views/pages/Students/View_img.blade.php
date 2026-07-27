<div class="modal fade" id="View_img{{$Student->getTranslation('name', 'en')}}{{ $attachment}}" tabindex="-1" aria-labelledby="ViewImageLabel{{$attachment->id}}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="ViewImageLabel{{$attachment->id}}">{{ trans('Students_trans.View_image') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                {{-- {{   dd('attachments/students/' . $Student->getTranslation('name', 'en') . '/' . rawurlencode($attachment->filename))   }} --}}
                <img src="{{ asset('attachments/students/' . $Student->getTranslation('name', 'en') . '/' . rawurlencode($attachment->filename)) }}" alt="{{ $attachment->fileName }}" class="img-fluid" style="max-height: 70vh; width: auto;" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ trans('Students_trans.Close') }}</button>
            </div>
        </div>
    </div>
</div>
