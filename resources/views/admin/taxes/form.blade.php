<form id="taxForm" enctype="multipart/form-data">
    @csrf
    <x-input-field 
        type="text" 
        name="name" 
        label="Tax Name" 
        cols="col-12 mb-3"
        placeholder="Enter Tax Name"
        required
        :error="$errors->first('name')"
    />

    <x-input-field 
        type="textarea" 
        name="description" 
        label="Description" 
        cols="col-12 mb-3"
        placeholder="Enter Description"
        required
        :error="$errors->first('description')"
    />

    <x-input-field 
        type="number" 
        name="rate" 
        label="Rate" 
        cols="col-12 mb-3"
        placeholder="Enter Rate"
        step="0.01"
        min="0"
        required
        :error="$errors->first('rate')"
    />

    <x-input-field 
        type="text" 
        name="region" 
        label="Region" 
        cols="col-12 mb-3"
        placeholder="Enter Region"
        required
        :error="$errors->first('region')"
    />

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary w-100">
            Create & Save Tax
        </button>
    </div>
</form>