 <form id="productForm" method="POST" enctype="multipart/form-data" action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}">
    @csrf
    @if(isset($product))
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
                        id="name"
                        label="Product Name" 
                        :value="old('name', $product->name ?? '')"  
                        cols="col-8"
                        required
                        placeholder="e.g., iPhone 14 Pro Max"
                        />

                        <div class="col-4 mb-3">
                            <label for="type" class="form-label">Product Type</label>
                            <select class="form-control" id="type" name="type">
                                <option value="Travel Size" {{ old('type', $product->type ?? '') === 'Travel Size' ? 'selected' : '' }}>Travel Size</option>
                                <option value="Eau De Parfum" {{ old('type', $product->type ?? '') === 'Eau De Parfum' ? 'selected' : '' }}>Eau De Parfum</option>
                                <option value="Eau De Toilette" {{ old('type', $product->type ?? '') === 'Eau De Toilette' ? 'selected' : '' }}>Eau De Toilette</option>
                                <option value="Deodorant" {{ old('type', $product->type ?? '') === 'Deodorant' ? 'selected' : '' }}>Deodorant</option>
                                <option value="Pure Perfume" {{ old('type', $product->type ?? '') === 'Pure Perfume' ? 'selected' : '' }}>Pure Perfume</option>

                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <small class="form-text text-muted">Choose "Simple" for single items or "Variable" for products with variations like size or color.</small>
                        </div>

                        <!-- Simple product fields -->
                        <div class="col-12">
                            <div class="row">
                                <x-input-field 
                                type="text" 
                                name="previous_price" 
                                id="previous_price"
                                label="Old Price" 
                                :value="old('previous_price', $product->previous_price ?? '')"  
                                cols="col-4"
                                placeholder="e.g., 999.99"
                                />

                                <x-input-field 
                                type="text" 
                                name="sales_price" 
                                id="sales_price"
                                label="Sales Price" 
                                :value="old('sales_price', $product->sales_price ?? '')"  
                                cols="col-4"
                                placeholder="e.g., 799.99"
                                />

                                <x-input-field 
                                type="number" 
                                name="stock" 
                                id="stock"
                                label="Stock" 
                                :value="old('stock', $product->stock ?? 10)"  
                                cols="col-4"
                                placeholder="e.g., 10"
                                />
                            </div>
                        </div>



                        


                        <div class="mb-3 col-12">
                            <label for="description" class="form-label">Full Description</label><br>

                            <button type="button" id="toggleEditorBtn" class="btn btn-sm btn-primary" onclick="toggleEditor()">
                                Disable Editor
                            </button>

                            <small class="form-text text-muted mb-2">
                                Click the Disable Editor button to switch to plain textarea.
                            </small><hr>

                            <textarea 
                            id="description" 
                            name="description" 
                            class="form-control" 
                            placeholder="Enter detailed product information"
                            rows="5"
                            style="margin-top: 1rem;"
                            >{{ old('description', $product->description ?? '') }}</textarea>
                        </div>




                        <div class="col-12 groupKeyRow">
                            @php
                            $extraConfig = is_array(old('specifications', $product->specifications ?? []))
                            ? old('specifications', $product->specifications ?? [])
                            : (is_string($product->specifications) ? json_decode($product->specifications, true) ?? [] : []);
                            @endphp
                            @foreach($extraConfig as $index => $config)
                            <div class="row mb-2 configKeyRow">
                                <div class="form-group col-md-5">
                                    <input 
                                    type="text" 
                                    name="specifications[{{ $index }}][label]" 
                                    class="form-control" 
                                    value="{{ $config['label'] ?? '' }}" 
                                    placeholder="Label (e.g., Color, Weight)" 
                                    required>
                                </div>
                                <div class="form-group col-md-5">
                                    <input 
                                    type="text" 
                                    name="specifications[{{ $index }}][value]" 
                                    class="form-control" 
                                    value="{{ $config['value'] ?? '' }}" 
                                    placeholder="Value (e.g., Red, 500g)" 
                                    required>
                                </div>
                                <div class="form-group col-md-2">
                                    <button type="button" class="btn btn-danger removeConfigKey" title="Remove Specification">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="col-12 col-lg-12 mt-3">
                            <button type="button" class="btn btn-custom addBtn" style="cursor: pointer;">
                                <i class="bi bi-plus-circle"></i> Add Specification
                            </button>
                        </div>

                        <small class="text-muted mb-2 d-block">
                            Add product specifications such as features or technical details. Click "Add Specification" to add a new row.
                        </small>




                        <!-- FAQ Section -->
                        <div class="col-12 faqsDisplay">
                            @if(isset($product) && is_array($product->faqs) && count($product->faqs) > 0)
                            @foreach($product->faqs as $index => $faq)
                            <div class="row faqsConfiguration mb-2">
                                <div class="col-12 mb-3">
                                    <input 
                                    type="text" 
                                    name="faqs[{{ $index }}][question]" 
                                    class="form-control" 
                                    value="{{ old("faqs.$index.question", $faq['question'] ?? '') }}" 
                                    placeholder="e.g., What is the warranty period?"
                                    >
                                </div>
                                <div class="col-12 mb-3">
                                    <textarea 
                                    class="form-control" 
                                    name="faqs[{{ $index }}][answer]" 
                                    placeholder="e.g., The product comes with a 1-year warranty."
                                    >{{ old("faqs.$index.answer", $faq['answer'] ?? '') }}</textarea>
                                </div>
                                <div class="col-2">
                                    <button type="button" class="btn btn-danger btn-sm removeFaqs">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                            @endforeach                    
                            @endif
                        </div>

                        <div class="col-12 mt-3">
                            <label class="form-label">
                                <span class="btn btn-custom addFaqs" style="cursor: pointer;">
                                    <i class="bi bi-plus-circle"></i> Add FAQ
                                </span>
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            Add frequently asked questions for this product. Click "Add FAQ" to start.
                        </small>

                        <div class="col-12">
                            <h5>SEO Settings</h5>
                        </div>

                        <x-input-field 
                        type="text" 
                        name="meta_keywords" 
                        id="meta_keywords"
                        label="Meta Keywords" 
                        :value="old('meta_keywords', $product->meta_keywords ?? '')"  
                        cols="col-12"
                        placeholder="e.g., smartphone, mobile, iPhone"
                        />

                        <x-input-field 
                        type="textarea" 
                        name="meta_description" 
                        id="meta_description"
                        label="Meta Description" 
                        :value="old('meta_description', $product->meta_description ?? '')"  
                        cols="col-12"
                        rows="3" 
                        placeholder="e.g., Discover the latest iPhone with advanced features and sleek design."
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
                        type="textarea" 
                        name="excerpt" 
                        id="excerpt"
                        label="Short Description" 
                        placeholder="Enter a brief product overview" 
                        :value="old('excerpt', $product->excerpt ?? '')" 
                        rows="3" 
                        required
                        cols="col-12"
                        />

                        <x-input-field 
                        type="text" 
                        name="sku" 
                        id="sku"
                        label="SKU" 
                        :value="old('sku', $product->sku ?? $autoGenerateSku)"  
                        cols="col-12"
                        required
                        placeholder="e.g., PROD-123"
                        />



                        <div class="col-12 mb-3">
                            <label for="category_id" class="form-label">Categories</label>
                            <select class="form-control" id="category_id" name="category_id" required aria-label="Select product categories">
                                @foreach ($categories as $category)
                                <optgroup label="{{ $category->name }}">
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @foreach ($category->children as $child)
                                    <option value="{{ $child->id }}" {{ old('category_id', $product->category_id ?? '') == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;↳ {{ $child->name }}</option>
                                    @foreach ($child->children as $grandchild)
                                    <option value="{{ $grandchild->id }}" {{ old('category_id', $product->category_id ?? '') == $grandchild->id ? 'selected' : '' }}>&nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $grandchild->name }}</option>
                                    @endforeach
                                    @endforeach
                                </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Brand</label>
                            <select name="brand_id" class="form-control single-select" id="brand_id">
                                <option value="">Select a brand</option>
                                @foreach($brands as $data)
                                <option value="{{ $data->id }}" {{ old('brand_id', $product->brand_id ?? '') == $data->id ? 'selected' : '' }}>
                                    {{ $data->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Vendors</label>
                            <select name="admin_id" class="form-control single-select" id="admin_id">
                                <option value="">Select a vendors</option>
                                @foreach($vendors as $data)
                                <option value="{{ $data->id }}" {{ old('admin_id', $product->admin_id ?? '') == $data->id ? 'selected' : '' }}>
                                    {{ $data->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="col-12 mb-3">
                            <label for="gender" class="form-label"> Gender </label>
                            <select class="form-select" id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Women" {{ old('gender', $product->gender ?? '') === 'Women' ? 'selected' : '' }}>Women</option>
                                <option value="Men" {{ old('gender', $product->gender ?? '') === 'Men' ? 'selected' : '' }}>Men</option>
                                <option value="Unisex" {{ old('gender', $product->gender ?? '') === 'Unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                        </div>

                        <x-input-field 
                        type="file" 
                        name="image" 
                        id="image"
                        label="Product Image" 
                        cols="col-md-12"
                        accept="image/*"
                        />

                        <div class="col-md-12 mt-3">
                            <img src="{{ $product->image_url ?? asset('default/noimage.png') }}" 
                            alt="Product Image" 
                            class="img-fluid rounded preview" 
                            style="max-width: 150px;">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Product Image Gallery</label>
                            <input type="file" class="form-control" name="gallery[]" multiple id="gallery">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Gallery Previews</label><br>
                            @if (isset($product) && !empty($product->gallery_url))
                            @foreach($product->gallery_url as $index => $imageUrl)
                            <div class="gallery-image" style="position: relative; display: inline-block; margin-right: 10px;">
                                <img src="{{ $imageUrl }}" alt="Product Gallery Image" width="85px" height="85px" class="rounded">
                                @if ($imageUrl !== asset(config('app.default_image', 'default/noimage.png')))
                                <button type="button" 
                                class="btn btn-danger btn-sm delete-gallery-image" 
                                data-image="{{ $product->gallery[$index] ?? '' }}" 
                                data-product-id="{{ $product->id ?? '' }}" 
                                style="position: absolute; top: 0; right: 0; z-index: 1;">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
                        @endforeach
                        @else
                        <p>No gallery images available.</p>
                        @endif
                    </div>

                    <x-input-field 
                    type="url" 
                    name="video_link" 
                    id="video_link"
                    label="Product Video Link" 
                    :value="old('video_link', $product->video_link ?? '')"  
                    cols="col-12"
                    placeholder="e.g., https://youtube.com/watch?v=example"
                    />





                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary w-100">
                            {{ isset($product) ? 'Save & Update Product' : 'Create & Save Product' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>