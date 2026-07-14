<form id="pageForm" method="POST" enctype="multipart/form-data" data-page-id="{{ $page->id ?? '' }}">
    @csrf
    @if(isset($page))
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
                            label="Page Title" 
                            :value="old('name', isset($page) ? $page->name : '')"  
                            cols="col-12"
                            required
                            placeholder="e.g., About Us, Contact Page"
                        />


                        <x-input-field 
                            type="textarea" 
                            name="description" 
                            label="Page Long Description" 
                            placeholder="e.g., Detailed content for the page" 
                            value="{{ old('description', isset($page) ? $page->description : '') }}" 
                            rows="5" 
                            extraClass="editor"
                            cols="col-12"
                        />

                         <div class="col-12 featureDisplay">
                            @if(isset($page) && !empty($page->feature_list) && is_array($page->feature_list))
                                @foreach($page->feature_list as $feature)
                                    <div class="row featureItem mb-2">
                                        <div class="col-10">
                                            <input type="text" name="feature_list[]" class="form-control" value="{{ $feature }}" placeholder="Feature List">
                                        </div>
                                        <div class="col-2">
                                            <button type="button" class="btn btn-danger removeFeature"><i class="bi bi-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="col-12">
                            <label class="form-label">
                                <span class="btn btn-custom addFeatures" style="cursor: pointer;"><i class="bi bi-plus-circle"></i> Add Feature</span>
                            </label>
                        </div>



                        <div class="col-12 faqsDisplay">
                            @if(isset($page) && !empty($page->faqs) && is_array($page->faqs))
                                @foreach($page->faqs as $index => $faq)
                                    <div class="row faqsConfiguration mb-2">
                                        <div class="col-12 mb-3">
                                            <input type="text" name="faqs[{{$index}}][label]" class="form-control" value="{{ $faq['label'] ?? '' }}" placeholder="FAQs Question">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <textarea class="form-control" name="faqs[{{$index}}][detail]" placeholder="FAQs Answer">{{ $faq['detail'] ?? '' }}</textarea>
                                        </div>
                                        <div class="col-2">
                                            <button type="button" class="btn btn-danger btn-sm removeFaqs"><i class="bi bi-trash"></i> Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="col-12 mt-3">
                            <label class="form-label">
                                <span class="btn btn-custom addFaqs" style="cursor: pointer;"><i class="bi bi-plus-circle"></i> Add FAQ</span>
                            </label>
                        </div>

                        <div class="col-12">
                            <h5>SEO Settings</h5>
                        </div>

                        <x-input-field 
                            type="text" 
                            name="meta_keywords" 
                            label="Meta Keywords" 
                            :value="old('meta_keywords', isset($page) ? $page->meta_keywords : '')"  
                            cols="col-12"
                            required
                            placeholder="e.g., page, content, SEO, keywords"
                        />

                        <x-input-field 
                            type="textarea" 
                            name="meta_description" 
                            label="Meta Description" 
                            :value="old('meta_description', isset($page) ? $page->meta_description : '')"  
                            cols="col-12"
                            rows="3" 
                            placeholder="e.g., Short SEO description for search engines"
                            required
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
                            label="Page Short Description" 
                            placeholder="e.g., Brief overview of the page content" 
                            value="{{ old('excerpt', isset($page) ? $page->excerpt : '') }}" 
                            rows="3" 
                            cols="col-12"
                            required
                        />
                       

                        <x-input-field 
                            type="select" 
                            name="display_on" 
                            label="Display On" 
                            :options="[
                                'default' => 'Default',
                                'header' => 'Header',
                                'footer' => 'Footer',
                                'both' => 'Both',
                            ]" 
                            value="{{ old('display_on', isset($page) ? $page->display_on : '') }}" 
                            extraClass="form-select" 
                            cols="col-md-12"
                            required
                            placeholder="Select display location"
                        />

                        <x-input-field 
                            type="select" 
                            name="status" 
                            label="Status" 
                            :options="[
                                '1' => 'Active',
                                '0' => 'In Active',
                            ]" 
                            value="{{ old('status', isset($page) ? $page->status : '') }}" 
                            extraClass="form-select" 
                            cols="col-md-12"
                            required
                            placeholder="Select page status"
                        />

                        <x-input-field 
                            type="text" 
                            name="order_level" 
                            label="Order Level" 
                            :value="old('order_level', isset($page) ? $page->order_level : '')"  
                            cols="col-12"
                            required
                            placeholder="e.g., 1, 2, 3 (for menu sorting)"
                        />

                        <x-input-field 
                            type="file" 
                            name="image" 
                            label="Page Image" 
                            cols="col-md-12"
                            accept="image/*"
                            placeholder="Select page image file"
                        />

                        <div class="col-md-12 mt-3">
                            <img src="{{ isset($page) && $page->image_url ? $page->image_url : asset('default/noimage.png') }}" alt="Profile" class="img-fluid rounded preview" style="max-width: 150px;">
                        </div>

                        <x-input-field 
                            type="select" 
                            name="template" 
                            label="Page Template" 
                            :options="[
                                'default' => 'Default Page',
                                'custom' => 'Custom Page',
                                'landing' => 'Landing Page',
                            ]" 
                            value="{{ old('template', isset($page) ? $page->template : '') }}" 
                            extraClass="form-select" 
                            cols="col-md-12"
                            required
                            placeholder="Select page template"
                        />

                        <div class="col-md-12 mt-3">
                            <button type="submit" class="btn btn-primary">{{ isset($page) ? 'Save & Update' : 'Create & Save' }} Page</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>