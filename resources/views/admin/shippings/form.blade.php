<form id="shippingForm" enctype="multipart/form-data">
    @csrf
    <x-input-field 
        type="text" 
        name="name" 
        label="Shipping Name" 
        cols="col-12 mb-3"
        placeholder="Enter Shipping Name"
        required
    />

    

    <x-input-field 
        type="textarea" 
        name="description" 
        label="Description" 
        cols="col-12 mb-3"
        placeholder="Enter Description"
        required
    />

    <x-input-field 
        type="number" 
        name="price" 
        label="Price" 
        cols="col-12 mb-3"
        placeholder="Enter Price"
        step="0.01"
        min="0"
        required
    />

    <x-input-field 
        type="text" 
        name="region" 
        label="Region" 
        cols="col-12 mb-3"
        placeholder="Enter Region"
        required
    />

    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary w-100">
            Create & Save Shipping
        </button>
    </div>
</form>