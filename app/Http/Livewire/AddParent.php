<?php

namespace App\Http\Livewire;

use App\Models\Grade;
use App\Models\My_Parent;
use App\Models\Nationalitie;
use App\Models\ParentAttachment;
use App\Models\Religion;
use App\Models\Type_Blood;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class AddParent extends Component
{
    use WithFileUploads;

    // public $successMessage = '';

    // public $catchError,$updateMode = false,$photos,$show_table = true,$Parent_id;

    // public $currentStep = 1,

    //     // Father_INPUTS
    //     $Email, $Password,
    //     $Name_Father, $Name_Father_en,
    //     $National_ID_Father, $Passport_ID_Father,
    //     $Phone_Father, $Job_Father, $Job_Father_en,
    //     $Nationality_Father_id, $Blood_Type_Father_id,
    //     $Address_Father, $Religion_Father_id,

    //     // Mother_INPUTS
    //     $Name_Mother, $Name_Mother_en,
    //     $National_ID_Mother, $Passport_ID_Mother,
    //     $Phone_Mother, $Job_Mother, $Job_Mother_en,
    //     $Nationality_Mother_id, $Blood_Type_Mother_id,
    //     $Address_Mother, $Religion_Mother_id;


    // public function updated($propertyName)
    // {
    //     $this->validateOnly($propertyName, [
    //         'Email' => 'required|email',
    //         'National_ID_Father' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
    //         'Passport_ID_Father' => 'min:10|max:10',
    //         'Phone_Father' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
    //         'National_ID_Mother' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
    //         'Passport_ID_Mother' => 'min:10|max:10',
    //         'Phone_Mother' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10'
    //     ]);
    // }


    // public function render()
    // {
    //     return view('livewire.add-parent', [
    //         'Nationalities' => Nationalitie::all(),
    //         'Type_Bloods' => Type_Blood::all(),
    //         'Religions' => Religion::all(),
    //         'my_parents' => My_Parent::all(),
    //     ]);

    // }

    // public function showformadd(){
    //     $this->show_table = false;
    // }



    // //firstStepSubmit
    // public function firstStepSubmit()
    // {
    //    $this->validate([
    //         'Email' => 'required|unique:my__parents,Email,'.$this->id,
    //         'Password' => 'required',
    //         'Name_Father' => 'required',
    //         'Name_Father_en' => 'required',
    //         'Job_Father' => 'required',
    //         'Job_Father_en' => 'required',
    //         'National_ID_Father' => 'required|unique:my__parents,National_ID_Father,' . $this->id,
    //         'Passport_ID_Father' => 'required|unique:my__parents,Passport_ID_Father,' . $this->id,
    //         'Phone_Father' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
    //         'Nationality_Father_id' => 'required',
    //         'Blood_Type_Father_id' => 'required',
    //         'Religion_Father_id' => 'required',
    //         'Address_Father' => 'required',
    //     ]);

    //     $this->currentStep = 2;
    // }

    // //secondStepSubmit
    // public function secondStepSubmit()
    // {

    //     $this->validate([
    //         'Name_Mother' => 'required',
    //         'Name_Mother_en' => 'required',
    //         'National_ID_Mother' => 'required|unique:my__parents,National_ID_Mother,' . $this->id,
    //         'Passport_ID_Mother' => 'required|unique:my__parents,Passport_ID_Mother,' . $this->id,
    //         'Phone_Mother' => 'required',
    //         'Job_Mother' => 'required',
    //         'Job_Mother_en' => 'required',
    //         'Nationality_Mother_id' => 'required',
    //         'Blood_Type_Mother_id' => 'required',
    //         'Religion_Mother_id' => 'required',
    //         'Address_Mother' => 'required',
    //     ]);

    //     $this->currentStep = 3;
    // }

    // public function submitForm(){

    //     try {
    //         $My_Parent = new My_Parent();
    //         // Father_INPUTS
    //         $My_Parent->Email = $this->Email;
    //         $My_Parent->Password = Hash::make($this->Password);
    //         $My_Parent->Name_Father = ['en' => $this->Name_Father_en, 'ar' => $this->Name_Father];
    //         $My_Parent->National_ID_Father = $this->National_ID_Father;
    //         $My_Parent->Passport_ID_Father = $this->Passport_ID_Father;
    //         $My_Parent->Phone_Father = $this->Phone_Father;
    //         $My_Parent->Job_Father = ['en' => $this->Job_Father_en, 'ar' => $this->Job_Father];
    //         $My_Parent->Passport_ID_Father = $this->Passport_ID_Father;
    //         $My_Parent->Nationality_Father_id = $this->Nationality_Father_id;
    //         $My_Parent->Blood_Type_Father_id = $this->Blood_Type_Father_id;
    //         $My_Parent->Religion_Father_id = $this->Religion_Father_id;
    //         $My_Parent->Address_Father = $this->Address_Father;

    //         // Mother_INPUTS
    //         $My_Parent->Name_Mother = ['en' => $this->Name_Mother_en, 'ar' => $this->Name_Mother];
    //         $My_Parent->National_ID_Mother = $this->National_ID_Mother;
    //         $My_Parent->Passport_ID_Mother = $this->Passport_ID_Mother;
    //         $My_Parent->Phone_Mother = $this->Phone_Mother;
    //         $My_Parent->Job_Mother = ['en' => $this->Job_Mother_en, 'ar' => $this->Job_Mother];
    //         $My_Parent->Passport_ID_Mother = $this->Passport_ID_Mother;
    //         $My_Parent->Nationality_Mother_id = $this->Nationality_Mother_id;
    //         $My_Parent->Blood_Type_Mother_id = $this->Blood_Type_Mother_id;
    //         $My_Parent->Religion_Mother_id = $this->Religion_Mother_id;
    //         $My_Parent->Address_Mother = $this->Address_Mother;
    //         $My_Parent->save();

    //         if (!empty($this->photos)){
    //             foreach ($this->photos as $photo) {
    //                 $photo->storeAs($this->National_ID_Father, $photo->getClientOriginalName(), $disk = 'parent_attachments');
    //                 ParentAttachment::create([
    //                     'file_name' => $photo->getClientOriginalName(),
    //                     'parent_id' => My_Parent::latest()->first()->id,
    //                 ]);
    //             }
    //         }
    //         $this->successMessage = trans('messages.success');
    //         $this->clearForm();
    //         $this->currentStep = 1;
    //     }

    //     catch (\Exception $e) {
    //         $this->catchError = $e->getMessage();
    //     };

    // }


    // public function edit($id)
    // {
    //     $this->show_table = false;
    //     $this->updateMode = true;
    //     $My_Parent = My_Parent::where('id',$id)->first();
    //     $this->Parent_id = $id;
    //     $this->Email = $My_Parent->Email;
    //     $this->Password = $My_Parent->Password;
    //     $this->Name_Father = $My_Parent->getTranslation('Name_Father', 'ar');
    //     $this->Name_Father_en = $My_Parent->getTranslation('Name_Father', 'en');
    //     $this->Job_Father = $My_Parent->getTranslation('Job_Father', 'ar');;
    //     $this->Job_Father_en = $My_Parent->getTranslation('Job_Father', 'en');
    //     $this->National_ID_Father =$My_Parent->National_ID_Father;
    //     $this->Passport_ID_Father = $My_Parent->Passport_ID_Father;
    //     $this->Phone_Father = $My_Parent->Phone_Father;
    //     $this->Nationality_Father_id = $My_Parent->Nationality_Father_id;
    //     $this->Blood_Type_Father_id = $My_Parent->Blood_Type_Father_id;
    //     $this->Address_Father =$My_Parent->Address_Father;
    //     $this->Religion_Father_id =$My_Parent->Religion_Father_id;

    //     $this->Name_Mother = $My_Parent->getTranslation('Name_Mother', 'ar');
    //     $this->Name_Mother_en = $My_Parent->getTranslation('Name_Father', 'en');
    //     $this->Job_Mother = $My_Parent->getTranslation('Job_Mother', 'ar');;
    //     $this->Job_Mother_en = $My_Parent->getTranslation('Job_Mother', 'en');
    //     $this->National_ID_Mother =$My_Parent->National_ID_Mother;
    //     $this->Passport_ID_Mother = $My_Parent->Passport_ID_Mother;
    //     $this->Phone_Mother = $My_Parent->Phone_Mother;
    //     $this->Nationality_Mother_id = $My_Parent->Nationality_Mother_id;
    //     $this->Blood_Type_Mother_id = $My_Parent->Blood_Type_Mother_id;
    //     $this->Address_Mother =$My_Parent->Address_Mother;
    //     $this->Religion_Mother_id =$My_Parent->Religion_Mother_id;
    // }

    // //firstStepSubmit
    // public function firstStepSubmit_edit()
    // {
    //     $this->updateMode = true;
    //     $this->currentStep = 2;

    // }

    // //secondStepSubmit_edit
    // public function secondStepSubmit_edit()
    // {
    //     $this->updateMode = true;
    //     $this->currentStep = 3;

    // }

    // public function submitForm_edit(){

    //     if ($this->Parent_id){
    //         $parent = My_Parent::find($this->Parent_id);
    //         $parent->update([
    //             'Passport_ID_Father' => $this->Passport_ID_Father,
    //             'National_ID_Father' => $this->National_ID_Father,
    //         ]);

    //     }

    //     return redirect()->to('/add_parent');
    // }

    // public function delete($id){
    //     My_Parent::findOrFail($id)->delete();
    //     return redirect()->to('/add_parent');
    // }


    // //clearForm
    // public function clearForm()
    // {
    //     $this->Email = '';
    //     $this->Password = '';
    //     $this->Name_Father = '';
    //     $this->Job_Father = '';
    //     $this->Job_Father_en = '';
    //     $this->Name_Father_en = '';
    //     $this->National_ID_Father ='';
    //     $this->Passport_ID_Father = '';
    //     $this->Phone_Father = '';
    //     $this->Nationality_Father_id = '';
    //     $this->Blood_Type_Father_id = '';
    //     $this->Address_Father ='';
    //     $this->Religion_Father_id ='';

    //     $this->Name_Mother = '';
    //     $this->Job_Mother = '';
    //     $this->Job_Mother_en = '';
    //     $this->Name_Mother_en = '';
    //     $this->National_ID_Mother ='';
    //     $this->Passport_ID_Mother = '';
    //     $this->Phone_Mother = '';
    //     $this->Nationality_Mother_id = '';
    //     $this->Blood_Type_Mother_id = '';
    //     $this->Address_Mother ='';
    //     $this->Religion_Mother_id ='';

    // }


    // //back
    // public function back($step)
    // {
    //     $this->currentStep = $step;
    // }


    public $successMessage = '';
    public $guardian_id;
    public $catchError,
        $updateMode = false,
        $show_table = true,
        $Parent_id;

    public $currentStep = 1,
        // Father_INPUTS
        $Email,
        $Password,
        $Name_Father,
        $Name_Father_en,
        $National_ID_Father,
        $Passport_ID_Father,
        $Phone_Father,
        $Job_Father,
        $Job_Father_en,
        $Nationality_Father_id,
        $Blood_Type_Father_id,
        $Address_Father,
        $Religion_Father_id,
        // Mother_INPUTS
        $Name_Mother,
        $Name_Mother_en,
        $National_ID_Mother,
        $Passport_ID_Mother,
        $Phone_Mother,
        $Job_Mother,
        $Job_Mother_en,
        $Nationality_Mother_id,
        $Blood_Type_Mother_id,
        $Address_Mother,
        $Religion_Mother_id;

    protected function rulesForCurrentStep()
    {
        if ($this->currentStep == 1)
            return
                [
                    'Email' => 'nullable|required_with:Password|email|unique:my_parents,email,' . $this->guardian_id .'|unique:users,email,' . $this->guardian_id,
                    'Password' => 'nullable|required_with:Email',
                    'Name_Father' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
                    'Name_Father_en' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'Job_Father' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
                    'Job_Father_en' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                    'National_ID_Father' => ['required', 'regex:/^[0-9]+$/', 'unique:my_parents,National_ID_Father,' . $this->guardian_id],
                    'Passport_ID_Father' => ['nullable', 'regex:/^[0-9]+$/', 'unique:my_parents,Passport_ID_Father,' . $this->guardian_id],
                    'Phone_Father' => ['required', 'regex:/^[0-9+]+$/', 'min:10'],
                    'Nationality_Father_id' => 'required',
                    'Blood_Type_Father_id' => '',
                    'Religion_Father_id' => '',
                    'Address_Father' => 'required',
                ];
        else if ($this->currentStep == 2)
            return [
                'Name_Mother' => ['required', 'regex:/^[\p{Arabic}\s]+$/u'],
                'Name_Mother_en' => ['required', 'regex:/^[A-Za-z\s]+$/'],
                'National_ID_Mother' => ['required', 'regex:/^[0-9]+$/', 'unique:my_parents,National_ID_Mother,' . $this->guardian_id],
                'Passport_ID_Mother' => ['nullable', 'regex:/^[0-9]+$/', 'unique:my_parents,Passport_ID_Mother,' . $this->guardian_id],
                'Phone_Mother' => ['required', 'regex:/^[0-9+]+$/' , 'min:10' ],
                'Job_Mother' => ['nullable', 'regex:/^[\p{Arabic}\s]+$/u', 'required_with:Job_Mother_en'],
                'Job_Mother_en' => ['nullable', 'regex:/^[A-Za-z\s]+$/', 'required_with:Job_Mother'],
                'Nationality_Mother_id' => 'required',
                'Blood_Type_Mother_id' => '',
                'Religion_Mother_id' => '',
                'Address_Mother' => '',
            ];

        else return [];
    }

    protected function getFieldLabel(string $field): string
    {
        return trans('add_parent_validation.' . $field);
    }

    protected function attributesForCurrentStep(): array
    {
        $attributes = [];

        foreach (array_keys($this->rulesForCurrentStep()) as $field) {
            $attributes[$field] = $this->getFieldLabel($field);
        }

        return $attributes;
    }

    protected function messagesForCurrentStep()
    {
        if ($this->currentStep == 1)
            return
                [
                    'Email.email' => trans('validation.email', ['attribute' => $this->getFieldLabel('Email')]),
                    'Email.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Email')]),
                    'Email.unique' => trans('validation.unique', ['attribute' => $this->getFieldLabel('Email')]),
                    'Password.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Password')]),
                    'Name_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Name_Father')]),
                    'Name_Father.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Name_Father')]),
                    'Name_Father_en.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Name_Father_en')]),
                    'Name_Father_en.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Name_Father_en')]),
                    'Job_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Job_Father')]),
                    'Job_Father.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Job_Father')]),
                    'Job_Father_en.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Job_Father_en')]),
                    'Job_Father_en.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Job_Father_en')]),
                    'National_ID_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('National_ID_Father')]),
                    'National_ID_Father.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('National_ID_Father')]),
                    'National_ID_Father.unique' => trans('validation.unique', ['attribute' => $this->getFieldLabel('National_ID_Father')]),
                    'Passport_ID_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Passport_ID_Father')]),
                    'Passport_ID_Father.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Passport_ID_Father')]),
                    'Passport_ID_Father.unique' => trans('validation.unique', ['attribute' => $this->getFieldLabel('Passport_ID_Father')]),
                    'Phone_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Phone_Father')]),
                    'Phone_Father.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Phone_Father')]),
                    'Phone_Father.min' => trans('validation.min.string', ['attribute' => $this->getFieldLabel('Phone_Father'), 'min' => 10]),
                    'Nationality_Father_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Nationality_Father_id')]),
                    'Blood_Type_Father_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Blood_Type_Father_id')]),
                    'Religion_Father_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Religion_Father_id')]),
                    'Address_Father.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Address_Father')]),
                ];

        else if ($this->currentStep == 2)
            return [
                'Name_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Name_Mother')]),
                'Name_Mother.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Name_Mother')]),
                'Name_Mother_en.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Name_Mother_en')]),
                'Name_Mother_en.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Name_Mother_en')]),
                'National_ID_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('National_ID_Mother')]),
                'National_ID_Mother.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('National_ID_Mother')]),
                'National_ID_Mother.unique' => trans('validation.unique', ['attribute' => $this->getFieldLabel('National_ID_Mother')]),
                'Passport_ID_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Passport_ID_Mother')]),
                'Passport_ID_Mother.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Passport_ID_Mother')]),
                'Passport_ID_Mother.unique' => trans('validation.unique', ['attribute' => $this->getFieldLabel('Passport_ID_Mother')]),
                'Phone_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Phone_Mother')]),
                'Phone_Mother.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Phone_Mother')]),
                'Job_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Job_Mother')]),
                'Job_Mother.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Job_Mother')]),
                'Job_Mother_en.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Job_Mother_en')]),
                'Job_Mother_en.regex' => trans('validation.regex', ['attribute' => $this->getFieldLabel('Job_Mother_en')]),
                'Nationality_Mother_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Nationality_Mother_id')]),
                'Blood_Type_Mother_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Blood_Type_Mother_id')]),
                'Religion_Mother_id.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Religion_Mother_id')]),
                'Address_Mother.required' => trans('validation.required', ['attribute' => $this->getFieldLabel('Address_Mother')]),
            ];

        else return [];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->rulesForCurrentStep(), $this->messagesForCurrentStep(), $this->attributesForCurrentStep());
    }

    public function render()
    {
        return view('livewire.add-parent', [
            'Nationalities' =>  Nationalitie::all(),
            'Type_Bloods' => Type_Blood::all(),
            'Religions' => Religion::all(),
            'my_parents' => My_Parent::all(),
        ]);
    }

    //firstStepSubmit
    public function firstStepSubmit()
    {
        $this->validate($this->rulesForCurrentStep(), $this->messagesForCurrentStep(), $this->attributesForCurrentStep());

        $this->currentStep = 2;
    }

    //secondStepSubmit
    public function secondStepSubmit()
    {
        $this->validate($this->rulesForCurrentStep(), $this->messagesForCurrentStep(), $this->attributesForCurrentStep());

        $this->currentStep = 3;
    }

    public function submitForm()
    {
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $this->Name_Father_en,
                'email' => $this->Email,
                'password' => Hash::make($this->Password),
            ]);
            $Guardian = new My_Parent();
            // Father_INPUTS
            $Guardian->email = $this->Email ?: null;
            $Guardian->password = Hash::make($this->Password) ?: null;
            $Guardian->Name_Father = ['en' => $this->Name_Father_en, 'ar' => $this->Name_Father];
            $Guardian->National_ID_Father = $this->National_ID_Father;
            $Guardian->Passport_ID_Father = $this->Passport_ID_Father ?: null;
            $Guardian->Phone_Father = $this->Phone_Father;
            $Guardian->Job_Father = ['en' => $this->Job_Father_en, 'ar' => $this->Job_Father];
            $Guardian->Nationality_Father_id = $this->Nationality_Father_id ?: null;
            $Guardian->Blood_Type_Father_id = $this->Blood_Type_Father_id ?: null;
            $Guardian->Religion_Father_id = $this->Religion_Father_id ?: null;
            $Guardian->Address_Father = $this->Address_Father ?: null;

            // Mother_INPUTS
            $Guardian->Name_Mother = ['en' => $this->Name_Mother_en, 'ar' => $this->Name_Mother];
            $Guardian->National_ID_Mother = $this->National_ID_Mother;
            $Guardian->Passport_ID_Mother = $this->Passport_ID_Mother ?: null;
            $Guardian->Phone_Mother = $this->Phone_Mother;
            $Guardian->Job_Mother =
                blank($this->Job_Mother) && blank($this->Job_Mother_en)
                ? null
                : [
                    'ar' => $this->Job_Mother,
                    'en' => $this->Job_Mother_en,
                ];

            $Guardian->Passport_ID_Mother = $this->Passport_ID_Mother ?: null;
            $Guardian->Nationality_Mother_id = $this->Nationality_Mother_id;
            $Guardian->Blood_Type_Mother_id = $this->Blood_Type_Mother_id ?: null;
            $Guardian->Religion_Mother_id = $this->Religion_Mother_id ?: null;
            $Guardian->Address_Mother = $this->Address_Mother ?: null;

            $Guardian->save();
            DB::commit(); // insert data

            $this->successMessage = trans('messages.success');
            $this->clearForm();
            $this->currentStep = 1;
        } catch (\Exception $e) {
            DB::rollback();

            $this->catchError = $e->getMessage();
        }
        $this->show_table = true;
    }

    //clearForm
    public function clearForm()
    {
        $this->Email = '';
        $this->Password = '';
        $this->Name_Father = '';
        $this->Job_Father = '';
        $this->Job_Father_en = '';
        $this->Name_Father_en = '';
        $this->National_ID_Father = '';
        $this->Passport_ID_Father = '';
        $this->Phone_Father = '';
        $this->Nationality_Father_id = '';
        $this->Blood_Type_Father_id = '';
        $this->Address_Father = '';
        $this->Religion_Father_id = '';

        $this->Name_Mother = '';
        $this->Job_Mother = '';
        $this->Job_Mother_en = '';
        $this->Name_Mother_en = '';
        $this->National_ID_Mother = '';
        $this->Passport_ID_Mother = '';
        $this->Phone_Mother = '';
        $this->Nationality_Mother_id = '';
        $this->Blood_Type_Mother_id = '';
        $this->Address_Mother = '';
        $this->Religion_Mother_id = '';
    }

    //back
    public function back($step)
    {
        $this->currentStep = $step;
    }

    public function showAddForm()
    {
        // $this->clearForm();

        $this->show_table = false;
    }
    public function AddParentCancle()
    {
        $this->show_table = true;
    }
    public function edit($id)
    {
        $this->guardian_id = $id;
        $this->show_table = false;
        $this->updateMode = true;
        $My_Parent = My_Parent::where('id', $id)->first();
        $this->Parent_id = $id;
        $this->Email = $My_Parent->email ?: null;
        $this->Password = $My_Parent->password ?: null;
        $this->Name_Father = $My_Parent->getTranslation('Name_Father', 'ar');
        $this->Name_Father_en = $My_Parent->getTranslation('Name_Father', 'en');
        $this->Job_Father = $My_Parent->getTranslation('Job_Father', 'ar');
        $this->Job_Father_en = $My_Parent->getTranslation('Job_Father', 'en');
        $this->National_ID_Father = $My_Parent->National_ID_Father;
        $this->Passport_ID_Father = $My_Parent->Passport_ID_Father ?: null;
        $this->Phone_Father = $My_Parent->Phone_Father;
        $this->Nationality_Father_id = $My_Parent->Nationality_Father_id;
        $this->Blood_Type_Father_id = $My_Parent->Blood_Type_Father_id ?: null;
        $this->Address_Father = $My_Parent->Address_Father ?: null;
        $this->Religion_Father_id = $My_Parent->Religion_Father_id ?: null;

        $this->Name_Mother = $My_Parent->getTranslation('Name_Mother', 'ar');
        $this->Name_Mother_en = $My_Parent->getTranslation('Name_Mother', 'en');
        if ($My_Parent->Job_Mother != null) {
            $this->Job_Mother = $My_Parent->getTranslation('Job_Mother', 'ar');
            $this->Job_Mother_en = $My_Parent->getTranslation('Job_Mother', 'en');
        }

        $this->National_ID_Mother = $My_Parent->National_ID_Mother;
        $this->Passport_ID_Mother = $My_Parent->Passport_ID_Mother ?: null;
        $this->Phone_Mother = $My_Parent->Phone_Mother;
        $this->Nationality_Mother_id = $My_Parent->Nationality_Mother_id;
        $this->Blood_Type_Mother_id = $My_Parent->Blood_Type_Mother_id ?: null;
        $this->Address_Mother = $My_Parent->Address_Mother ?: null;
        $this->Religion_Mother_id = $My_Parent->Religion_Mother_id ?: null;
    }
    //firstStepSubmit
    public function firstStepSubmit_edit()
    {
        $this->validate($this->rulesForCurrentStep(), $this->messagesForCurrentStep(), $this->attributesForCurrentStep());
        $this->currentStep = 2;
    }

    //secondStepSubmit_edit
    public function secondStepSubmit_edit()
    {
        $this->validate($this->rulesForCurrentStep(), $this->messagesForCurrentStep(), $this->attributesForCurrentStep());

        $this->currentStep = 3;
    }

    public function submitForm_edit()
    {
        if ($this->Parent_id) {
            try {
                $parent = My_Parent::find($this->Parent_id);
                $parent->update([
                    'email' => $this->Email ?: null,
                    'password' => $this->Password ? Hash::make($this->Password) : $parent->Password,
                    'Name_Father' => ['en' => $this->Name_Father_en, 'ar' => $this->Name_Father],
                    'National_ID_Father' => $this->National_ID_Father,
                    'Passport_ID_Father' => $this->Passport_ID_Father ?: null,
                    'Phone_Father' => $this->Phone_Father,
                    'Job_Father' => ['en' => $this->Job_Father_en, 'ar' => $this->Job_Father],
                    'Nationality_Father_id' => $this->Nationality_Father_id,
                    'Blood_Type_Father_id' => $this->Blood_Type_Father_id ?: null,
                    'Religion_Father_id' => $this->Religion_Father_id ?: null,
                    'Address_Father' => $this->Address_Father ?: null,
                    'Name_Mother' => ['en' => $this->Name_Mother_en, 'ar' => $this->Name_Mother],
                    'National_ID_Mother' => $this->National_ID_Mother,
                    'Passport_ID_Mother' => $this->Passport_ID_Mother ?: null,
                    'Phone_Mother' => $this->Phone_Mother,
                    'Job_Mother' =>
                    blank($this->Job_Mother) && blank($this->Job_Mother_en)
                        ? null
                        : [
                            'ar' => $this->Job_Mother,
                            'en' => $this->Job_Mother_en,
                        ],
                    'Nationality_Mother_id' => $this->Nationality_Mother_id,
                    'Blood_Type_Mother_id' => $this->Blood_Type_Mother_id ?: null,
                    'Religion_Mother_id' => $this->Religion_Mother_id ?: null,
                    'Address_Mother' => $this->Address_Mother ?: null,
                ]);
                $this->successMessage = trans('messages.Update');
                $this->clearForm();
            } catch (\Exception $e) {
                $this->catchError = $e->getMessage();
            }
            $this->show_table = true;
            $this->currentStep = 1;
        }
    }

    public function delete($id)
    {
        My_Parent::findOrFail($id)->delete();
        $this->successMessage = trans('messages.Delete');
        $this->show_table = true;
        $this->currentStep = 1;
    }

    public function clearCurrentMessages()
    {
        $this->successMessage = '';
        $this->catchError = '';
    }
}
