{{-- <button class="btn btn-success btn-sm btn-lg pull-right" wire:click="showAddForm" type="button">{{ trans('Parent_trans.add_parent') }}</button><br><br>
<div class="table-responsive">
    <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
           style="text-align: center">
        <thead>
        <tr class="table-success">
            <th>#</th>
            <th>{{ trans('Parent_trans.Email') }}</th>
            <th>{{ trans('Parent_trans.Name_Father') }}</th>
            <th>{{ trans('Parent_trans.National_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Passport_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Phone_Father') }}</th>
            <th>{{ trans('Parent_trans.Job_Father') }}</th>
            <th>{{ trans('Parent_trans.Processes') }}</th>
        </tr>
        </thead>
        <tbody>
        <?php $i = 0; ?>
        @foreach ($my_parents as $my_parent)
            <tr>
                <?php $i++; ?>
                <td>{{ $i }}</td>
                <td>{{ $my_parent->Email }}</td>
                <td>{{ $my_parent->Name_Father }}</td>
                <td>{{ $my_parent->National_ID_Father }}</td>
                <td>{{ $my_parent->Passport_ID_Father }}</td>
                <td>{{ $my_parent->Phone_Father }}</td>
                <td>{{ $my_parent->Job_Father }}</td>
                <td>
                    <button wire:click="edit({{ $my_parent->id }})" title="{{ trans('Grades_trans.Edit') }}"
                            class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                    <button type="button" class="btn btn-danger btn-sm" wire:click="delete({{ $my_parent->id }})" title="{{ trans('Grades_trans.Delete') }}"><i class="fa fa-trash"></i></button>
                </td>
            </tr>
        @endforeach
    </table>
</div> --}}


<button class="btn btn-success btn-sm btn-lg pull-right" wire:click="showAddForm" type="button">{{ trans('Parent_trans.add_parent') }}</button><br><br>
<div class="table-responsive">
    <table id="datatable" class="table  table-hover table-sm text-nowrap table-bordered p-0 text-nowrap" data-page-length="50"
           style="text-align: center">
        <thead>
        <tr class="table-success">
            <th>#</th>
            <th>{{ trans('Parent_trans.Email') }}</th>
            <th>{{ trans('Parent_trans.Name_Father') }}</th>
            <th>{{ trans('Parent_trans.National_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Passport_ID_Father') }}</th>
            <th>{{ trans('Parent_trans.Phone_Father') }}</th>
            <th>{{ trans('Parent_trans.Job_Father') }}</th>
            <th>{{ trans('Parent_trans.Nationality_Father_id') }}</th>
            <th>{{ trans('Parent_trans.Blood_Type_Father_id') }}</th>
            <th>{{ trans('Parent_trans.Religion_Father_id') }}</th>
            <th>{{ trans('Parent_trans.Address_Father') }}</th>
            <th>{{ trans('Parent_trans.Name_Mother') }}</th>
            <th>{{ trans('Parent_trans.National_ID_Mother') }}</th>
            <th>{{ trans('Parent_trans.Passport_ID_Mother') }}</th>
            <th>{{ trans('Parent_trans.Phone_Mother') }}</th>
            <th>{{ trans('Parent_trans.Job_Mother') }}</th>
            <th>{{ app()->getLocale() === 'ar' ? 'جنسية الأم' : 'Mother Nationality' }}</th>
            <th>{{ app()->getLocale() === 'ar' ? 'فصيلة دم الأم' : 'Mother Blood Type' }}</th>
            <th>{{ app()->getLocale() === 'ar' ? 'ديانة الأم' : 'Mother Religion' }}</th>
            <th>{{ trans('Parent_trans.Address_Mother') }}</th>
            <th>{{ trans('Parent_trans.Processes') }}</th>
        </tr>
        </thead>
        <tbody>
        <?php $i = 0; ?>
        @foreach ($my_parents as $my_parent)
            <tr>
                <?php $i++; ?>
                <td>{{ $i }}</td>
                <td>{{ $my_parent->email }}</td>
                <td>{{ $my_parent->Name_Father }}</td>
                <td>{{ $my_parent->National_ID_Father }}</td>
                <td>{{ $my_parent->National_ID_Father ?? '--'  }}</td>
                <td>{{ $my_parent->Phone_Father }}</td>
                <td>{{ $my_parent->Phone_Father }}</td>
                <td>{{ $my_parent->nationalityFather->Name ?? '--' }}</td>
                <td>{{ $my_parent->bloodTypeFather->Name ?? '--'  }}</td>
                <td>{{ $my_parent->religionFather->Name ?? '--' }}</td>
                <td>{{ $my_parent->Address_Father ?? '--' }}</td>
                <td>{{ $my_parent->Name_Mother }}</td>
                <td>{{ $my_parent->National_ID_Mother }}</td>
                <td>{{ $my_parent->Passport_ID_Mother ?? '--'  }}</td>
                <td>{{ $my_parent->Phone_Mother }}</td>
                <td>{{ $my_parent->Job_Mother ?? '--'  }}</td>
                <td>{{ $my_parent->nationalityMother->Name ?? '--'  }}</td>
                <td>{{ $my_parent->bloodTypeMother->Name ?? '--' }}</td>
                <td>{{ $my_parent->religionMother->Name ?? '--'  }}</td>
                <td>{{ $my_parent->Address_Mother ?? '--' }}</td>
                <td>
                    <button wire:click="edit({{ $my_parent->id }})" title="{{ trans('Grades_trans.Edit') }}"
                            class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                    <button type="submit" class="btn btn-danger btn-sm" data-toggle="modal" data-dismiss="modal"  data-target="#delete{{ $my_parent->id }}" title="{{ trans('Parent_trans.Delete_warning') }}"><i class="fa fa-trash  "></i></button>
                </td>
            </tr>
            @include('livewire.DeleteModal')
        @endforeach
    </table>
</div>
