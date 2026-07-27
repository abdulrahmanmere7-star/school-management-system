{{-- @if ($currentStep != 1)
    <div style="display: none" class="row setup-content" id="step-1">
        @endif
        <div class="col-xs-12">
            <div class="col-md-12">
                <br>
                <div class="form-row">
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Email')}}</label>
                        <input type="email" wire:model="Email"  class="form-control">
                        @error('Email')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Password')}}</label>
                        <input type="password" wire:model="Password" class="form-control" >
                        @error('Password')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Name_Father')}}</label>
                        <input type="text" wire:model="Name_Father" class="form-control" >
                        @error('Name_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Name_Father_en')}}</label>
                        <input type="text" wire:model="Name_Father_en" class="form-control" >
                        @error('Name_Father_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-3">
                        <label for="title">{{trans('Parent_trans.Job_Father')}}</label>
                        <input type="text" wire:model="Job_Father" class="form-control">
                        @error('Job_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="title">{{trans('Parent_trans.Job_Father_en')}}</label>
                        <input type="text" wire:model="Job_Father_en" class="form-control">
                        @error('Job_Father_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="title">{{trans('Parent_trans.National_ID_Father')}}</label>
                        <input type="text" wire:model="National_ID_Father" class="form-control">
                        @error('National_ID_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Passport_ID_Father')}}</label>
                        <input type="text" wire:model="Passport_ID_Father" class="form-control">
                        @error('Passport_ID_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col">
                        <label for="title">{{trans('Parent_trans.Phone_Father')}}</label>
                        <input type="text" wire:model="Phone_Father" class="form-control">
                        @error('Phone_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                </div>


                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="inputCity">{{trans('Parent_trans.Nationality_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Nationality_Father_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Nationalities as $National)
                                <option value="{{$National->id}}">{{$National->Name}}</option>
                            @endforeach
                        </select>
                        @error('Nationality_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col">
                        <label for="inputState">{{trans('Parent_trans.Blood_Type_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Blood_Type_Father_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Type_Bloods as $Type_Blood)
                                <option value="{{$Type_Blood->id}}">{{$Type_Blood->Name}}</option>
                            @endforeach
                        </select>
                        @error('Blood_Type_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col">
                        <label for="inputZip">{{trans('Parent_trans.Religion_Father_id')}}</label>
                        <select class="custom-select my-1 mr-sm-2" wire:model="Religion_Father_id">
                            <option selected>{{trans('Parent_trans.Choose')}}...</option>
                            @foreach ($Religions as $Religion)
                                <option value="{{$Religion->id}}">{{$Religion->Name}}</option>
                            @endforeach
                        </select>
                        @error('Religion_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div class="form-group">
                    <label for="exampleFormControlTextarea1">{{trans('Parent_trans.Address_Father')}}</label>
                    <textarea class="form-control" wire:model="Address_Father" id="exampleFormControlTextarea1" rows="4"></textarea>
                    @error('Address_Father')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                @if ($updateMode)
                    <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="firstStepSubmit_edit"
                            type="button">{{trans('Parent_trans.Next')}}
                    </button>
                @else
                    <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="firstStepSubmit"
                            type="button">{{trans('Parent_trans.Next')}}
                    </button>
                @endif

            </div>
        </div>
    </div> --}}



<div class="{{ $currentStep != 1 ? 'd-none' : '' }}" id="step-1">
    <div class="col-xs-12">
        <div class="col-md-12">
            <br>
            <div class="form-row">
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Email') }}</label>
                    <input type="email" wire:model.live.blur="Email" class="form-control" value="{{ old('Email') }}">
                    @error('Email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Password') }}</label>
                    <input type="password" wire:model.live.blur="Password" class="form-control"
                        value="{{ old('Password') }}">
                    @error('Password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Name_Father') }}</label>
                    <input type="text" wire:model.live.blur="Name_Father" class="form-control"
                        value="{{ old('Name_Father') }}">
                    @error('Name_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Name_Father_en') }}</label>
                    <input type="text" wire:model.live.blur="Name_Father_en" class="form-control"
                        value="{{ old('Name_Father_en') }}">
                    @error('Name_Father_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="col-md-3">
                    <label for="title">{{ trans('Parent_trans.Job_Father') }}</label>
                    <input type="text" wire:model.live.blur="Job_Father" class="form-control"
                        value="{{ old('Job_Father') }}">
                    @error('Job_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <label for="title">{{ trans('Parent_trans.Job_Father_en') }}</label>
                    <input type="text" wire:model.live.blur="Job_Father_en" class="form-control"
                        value="{{ old('Job_Father_en') }}">
                    @error('Job_Father_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col">
                    <label for="title">{{ trans('Parent_trans.National_ID_Father') }}</label>
                    <input type="text" wire:model.live.blur="National_ID_Father" class="form-control"
                        value="{{ old('National_ID_Father') }}">
                    @error('National_ID_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Passport_ID_Father') }}</label>
                    <input type="text" wire:model.live.blur="Passport_ID_Father" class="form-control"
                        value="{{ old('Passport_ID_Father') }}">
                    @error('Passport_ID_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col">
                    <label for="title">{{ trans('Parent_trans.Phone_Father') }}</label>
                    <input type="text" wire:model.live.blur="Phone_Father" class="form-control"
                        value="{{ old('Phone_Father') }}">
                    @error('Phone_Father')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="inputCity">{{ trans('Parent_trans.Nationality_Father_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Nationality_Father_id"
                        name="Nationality_Father_id">
                        <option {{ old('Nationality_Father_id') ? '' : 'selected' }}>
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Nationalities as $National)
                            <option value="{{ $National->id }}"
                                {{ old('Nationality_Father_id') == $National->id ? 'selected' : '' }}>
                                {{ $National->Name }}</option>
                        @endforeach
                    </select>
                    @error('Nationality_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="inputState">{{ trans('Parent_trans.Blood_Type_Father_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Blood_Type_Father_id"
                        name="Blood_Type_Father_id">
                        <option value="" selected >
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Type_Bloods as $Type_Blood)
                            <option value="{{ $Type_Blood->id }}"
                                {{ old('Blood_Type_Father_id') == $Type_Blood->id ? 'selected' : '' }}>
                                {{ $Type_Blood->Name }}</option>
                        @endforeach
                    </select>
                    @error('Blood_Type_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group col">
                    <label for="inputZip">{{ trans('Parent_trans.Religion_Father_id') }}</label>
                    <select class="custom-select my-1 mr-sm-2" wire:model.live.blur="Religion_Father_id"
                        name="Religion_Father_id">
                        <option value="" selected >
                            {{ trans('Parent_trans.Choose') }}...</option>
                        @foreach ($Religions as $Religion)
                            <option value="{{ $Religion->id }}"
                                {{ old('Religion_Father_id') == $Religion->id ? 'selected' : '' }}>
                                {{ $Religion->Name }}</option>
                        @endforeach
                    </select>
                    @error('Religion_Father_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>


            <div class="form-group">
                <label for="exampleFormControlTextarea1">{{ trans('Parent_trans.Address_Father') }}</label>
                <textarea class="form-control" wire:model.live.blur="Address_Father" id="exampleFormControlTextarea1" rows="4">{{ old('Address_Father') }}</textarea>
                @error('Address_Father')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            @if ($updateMode)
                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="firstStepSubmit_edit"
                    type="button">{{ trans('Parent_trans.Next') }}
                </button>
            @else
                <button class="btn btn-success btn-sm nextBtn btn-lg pull-right" wire:click="firstStepSubmit"
                    type="button">{{ trans('Parent_trans.Next') }}
                </button>
            @endif
            <button class="btn btn-danger btn-sm nextBtn btn-lg pull-right " style="margin: 0 10px"
                wire:click="AddParentCancle" type="button">{{ trans('Parent_trans.back_to_table') }}
            </button>

        </div>
    </div>
</div>
