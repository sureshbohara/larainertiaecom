<form id="customerForm" method="POST" enctype="multipart/form-data" data-customer-id="{{ $customer->id ?? '' }}">@csrf
    @if(isset($customer))
    @method('PUT')
    @endif

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card border shadow-none h-100">
                <div class="card-body">
                    <div class="row">
                        <x-input-field 
                        type="text" 
                        name="name" 
                        label="Name" 
                        :value="old('name', isset($customer) ? $customer->name : '')"  
                        cols="col-12"
                        required
                        />
                        

                        <x-input-field 
                        type="email" 
                        name="email" 
                        label="Email" 
                        :value="old('email', isset($customer) ? $customer->email : '')" 
                        cols="col-12"
                        required
                        />
                        

                        <x-input-field 
                        type="text" 
                        name="password" 
                        label="Password" 
                        :value="''" 
                        cols="col-12"
                        :required="!isset($customer)"
                        />
                        @if(!isset($customer))
                        <small class="text-muted mb-1">Password must be at least 8 characters long.</small>
                        @endif
                        

                        <x-input-field 
                        type="text" 
                        name="address" 
                        label="Address" 
                        placeholder="Enter Address" 
                        :value="old('address', isset($customer) ? $customer->address : '')" 
                        cols="col-12"
                        required
                        />
                        

                        <x-input-field 
                        type="tel" 
                        name="mobile" 
                        label="Phone" 
                        placeholder="Enter Phone" 
                        :value="old('mobile', isset($customer) ? $customer->mobile : '')" 
                        cols="col-12"
                        required
                        />
                        

                        <x-input-field 
                        type="textarea" 
                        name="details" 
                        label="Description" 
                        placeholder="User Details" 
                        :value="old('details', isset($customer) ? $customer->details : '')" 
                        rows="5" 
                        cols="col-12"
                        />
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border shadow-none h-100">
                <div class="card-body">
                    <div class="row">
                        <x-input-field 
                        type="select" 
                        name="gender" 
                        label="Gender" 
                        :options="[
                        '' => 'Select Gender',
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other'
                        ]" 
                        :value="old('gender', isset($customer) ? $customer->gender : '')" 
                        extraClass="form-select" 
                        cols="col-md-12"
                        required
                        />
                        

                        <x-input-field 
                        type="file" 
                        name="image" 
                        label="Customer Image" 
                        cols="col-md-12"
                        accept="image/*"
                        placeholder="Choose an Image"
                        />

                        <div class="col-md-12 mt-3">
                            <img src="{{ isset($customer) && $customer->image_url ? $customer->image_url : asset('default/noimage.png') }}" alt="customer Image" class="img-fluid rounded preview" style="max-width: 150px;">
                        </div>

                        <x-input-field 
                        type="select" 
                        name="status" 
                        label="Status" 
                        :options="[
                        '1' => 'Active',
                        '0' => 'Inactive'
                        ]" 
                        :value="old('status', isset($customer) ? $customer->status : '1')" 
                        extraClass="form-select" 
                        cols="col-md-12"
                        required
                        />
                        

                        <div class="col-md-12 mt-3">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($customer) ? 'Save & Update' : 'Create & Save' }} Customer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>