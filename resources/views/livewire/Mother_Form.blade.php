{{-- @if ($currentStep != 2)
    <div style="display: none" class="row setup-content" id="step-2">
        @endif
        <div class="col-xs-12">
            <div class="col-md-12">
                <br>

                <div class="form-row">
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Name_Mother')}}</label>
                        <input type="text" wire:model="Name_Mother" class="form-control">
                        @error('Name_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Name_Mother_en')}}</label>
                        <input type="text" wire:model="Name_Mother_en" class="form-control">
                        @error('Name_Mother_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-3">
                        <label for="title">{{trans('Parent_trans.Job_Mother')}}</label>
                        <input type="text" wire:model="Job_Mother" class="form-control">
                        @error('Job_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="title">{{trans('Parent_trans.Job_Mother_en')}}</label>
                        <input type="text" wire:model="Job_Mother_en" class="form-control">
                        @error('Job_Mother_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="title">{{trans('Parent_trans.National_ID_Mother')}}</label>
                        <input type="text" wire:model="National_ID_Mother" class="form-control">
                        @error('National_ID_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Passport_ID_Mother')}}</label>
                        <input type="text" wire:model="Passport_ID_Mother" class="form-control">
                        @error('Passport_ID_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Phone_Mother')}}</label>
                        <input type="text" wire:model="Phone_Mother" class="form-control">
                        @error('Phone_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>


                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="inputCity">{{trans('Parent_trans.Nationality_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Nationality_Mother_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Nationalities as $National)
                                <option value="{{$National->id}}">{{$National->Name}}</option>
                            @endforeach
                        </select>
                        @error('Nationality_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col">
                        <label for="inputState">{{trans('Parent_trans.Blood_Type_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Blood_Type_Mother_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Type_Bloods as $Type_Blood)
                                <option value="{{$Type_Blood->id}}">{{$Type_Blood->Name}}</option>
                            @endforeach
                        </select>
                        @error('Blood_Type_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col">
                        <label for="inputZip">{{trans('Parent_trans.Religion_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Religion_Mother_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Religions as $Religion)
                                <option value="{{$Religion->id}}">{{$Religion->Name}}</option>
                            @endforeach
                        </select>
                        @error('Religion_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="exampleFormControlTextarea1">{{trans('Parent_trans.Address_Mother')}}</label>
                    <textarea class="form-control" wire:model="Address_Mother" id="exampleFormControlTextarea1"
                              rows="4"></textarea>
                    @error('Address_Mother')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-danger btn-sm nextBtn btn-lg pull-right" type="button" wire:click="back(1)">
                    {{trans('Parent_trans.Back')}}
                </button>

                @if ($updateMode)
                    <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="secondStepSubmit_edit"
                            type="button">{{trans('Parent_trans.Next')}}
                    </button>
                @else
                    <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="button"
                            wire:click="secondStepSubmit">{{trans('Parent_trans.Next')}}</button>
                @endif

            </div>
        </div>
    </div>
 --}}


<div class="{{ $currentStep != 2 ? 'd-none' : '' }}" id="step-2">
    <div class="col-xs-12">
        <div class="col-md-12">
            <br>

            <div class="form-row">
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Name_Mother') }}</label>
                    <input type="text" wire:model.live.blur="Name_Mother" class="form-control"
                        value="{{ old('Name_Mother') }}">
                    @error('Name_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Name_Mother_en') }}</label>
                    <input type="text" wire:model.live.blur="Name_Mother_en" class="form-control"
                        value="{{ old('Name_Mother_en') }}">
                    @error('Name_Mother_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="col-md-3">
                    <label for="title">{{ trans('Parent_trans.Job_Mother') }}</label>
                    <input type="text" wire:model.live.blur="Job_Mother" class="form-control"
                        value="{{ old('Job_Mother') }}">
                    @error('Job_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="title">{{ trans('Parent_trans.Job_Mother_en') }}</label>
                    <input type="text" wire:model.live.blur="Job_Mother_en" class="form-control"
                        value="{{ old('Job_Mother_en') }}">
                    @error('Job_Mother_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col">
                    <label for="title">{{ trans('Parent_trans.National_ID_Mother') }}</label>
                    <input type="text" wire:model.live.blur="National_ID_Mother" class="form-control"
                        value="{{ old('National_ID_Mother') }}">
                    @error('National_ID_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Passport_ID_Mother') }}</label>
                    <input type="text" wire:model.live.blur="Passport_ID_Mother" class="form-control"
                        value="{{ old('Passport_ID_Mother') }}">
                    @error('Passport_ID_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Phone_Mother') }}</label>
                    <input type="text" wire:model.live.blur="Phone_Mother" class="form-control"
                        value="{{ old('Phone_Mother') }}">
                    @error('Phone_Mother')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="inputCity">{{ trans('Parent_trans.Nationality_Mother_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Nationality_Mother_id"
                        name="Nationality_Mother_id">
                        <option {{ old('Nationality_Mother_id') ? '' : 'selected' }}>
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Nationalities as $National)
                            <option value="{{ $National->id }}"
                                {{ old('Nationality_Mother_id') == $National->id ? 'selected' : '' }}>
                                {{ $National->Name }}</option>
                        @endforeach
                    </select>
                    @error('Nationality_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="inputState">{{ trans('Parent_trans.Blood_Type_Mother_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Blood_Type_Mother_id"
                        name="Blood_Type_Mother_id">
                        <option value="" selected >
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Type_Bloods as $Type_Blood)
                            <option value="{{ $Type_Blood->id }}"
                                {{ old('Blood_Type_Mother_id') == $Type_Blood->id ? 'selected' : '' }}>
                                {{ $Type_Blood->Name }}</option>
                        @endforeach
                    </select>
                    @error('Blood_Type_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="inputZip">{{ trans('Parent_trans.Religion_Mother_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Religion_Mother_id"
                        name="Religion_Mother_id">
                        <option value="" selected >
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Religions as $Religion)
                            <option value="{{ $Religion->id }}"
                                {{ old('Religion_Mother_id') == $Religion->id ? 'selected' : '' }}>
                                {{ $Religion->Name }}</option>
                        @endforeach
                    </select>
                    @error('Religion_Mother_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="exampleFormControlTextarea1">{{ trans('Parent_trans.Address_Mother') }}</label>
                <textarea class="form-control" wire:model.live.blur="Address_Mother" id="exampleFormControlTextarea1" rows="4">{{ old('Address_Mother') }}</textarea>
                @error('Address_Mother')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-danger btn-sm nextBtn btn-lg pull-right" type="button" wire:click="back(1)">
                {{ trans('Parent_trans.Back') }}
            </button>


            @if ($updateMode)
                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="secondStepSubmit_edit"
                    type="button">{{ trans('Parent_trans.Next') }}
                </button>
            @else
                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" type="button"
                    wire:click="secondStepSubmit">{{ trans('Parent_trans.Next') }}</button>
            @endif
            <button class="btn btn-danger btn-sm nextBtn btn-lg pull-right" style="margin: 0 10px"
                wire:click="AddParentCancle" type="button">{{ trans('Parent_trans.back_to_table') }}
            </button>

        </div>
    </div>

</div>
