@extends('layouts.app')
@section('title', 'Products Variants')
@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Products Manage'" :subTitle="'Products Variants'" :breadcrumbItems="['Dashboard', 'Products']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">Product: {{ $product->name }} , Price $.{{ $product->sales_price }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.products.index') }}">
                <i class="bi bi-table"></i> View All Products
            </a>
        </div>

        <div class="card-body w-100 bg-light p-3">
            <div class="alert alert-info mb-3">
                <i class="bi bi-info-circle"></i> 
                Enter SKU (this will be displayed as variant name), price, and stock. You can add multiple variants and remove them using the "Remove" button.
            </div>

            <form id="variantsUpdate" data-product-id="{{ $product->id }}">
                @csrf
                <div id="variants-wrapper">
                    @forelse($variants as $index => $variant)
                    <div class="variant-row mb-3 border p-2 row g-2 align-items-center">
                        <div class="col-md-3">
                            <input type="text" class="form-control" name="variants[{{ $index }}][sku]" value="{{ $variant->sku }}" placeholder="SKU / Variant Name" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" class="form-control" step="0.01" name="variants[{{ $index }}][price]" value="{{ $variant->price }}" placeholder="Price" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" class="form-control" name="variants[{{ $index }}][stock]" value="{{ $variant->stock }}" placeholder="Stock" required>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-danger remove-variant w-100">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="variant-row mb-3 border p-2 row g-2 align-items-center">
                        <div class="col-md-3">
                            <input type="text" class="form-control" name="variants[0][sku]" placeholder="SKU / Variant Name" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" class="form-control" step="0.01" name="variants[0][price]" placeholder="Price" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" class="form-control" name="variants[0][stock]" placeholder="Stock" required>
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-danger remove-variant w-100">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    @endforelse
                </div>

                <div class="mt-3 d-flex gap-2">
                    <button type="button" id="add-variant" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add Variant
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Variants
                    </button>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection

@push('scripts')
@push('scripts')
<script>
    let variantIndex = {{ max($variants->count(), 1) }};
    document.getElementById('add-variant').addEventListener('click', function() {
        const wrapper = document.getElementById('variants-wrapper');
        const newRow = document.createElement('div');
        newRow.classList.add('variant-row', 'mb-3', 'border', 'p-2', 'row', 'g-2', 'align-items-center');
        let html = `
            <div class="col-md-3"><input type="text" class="form-control" name="variants[${variantIndex}][sku]" placeholder="SKU / Variant Name" required></div>
            <div class="col-md-3"><input type="number" step="0.01" class="form-control" name="variants[${variantIndex}][price]" placeholder="Price" required></div>
            <div class="col-md-3"><input type="number" class="form-control" name="variants[${variantIndex}][stock]" placeholder="Stock" required></div>
        `;

        html += `<div class="col-md-3"><button type="button" class="btn btn-danger remove-variant w-100"><i class="bi bi-trash"></i> Remove</button></div>`;

        newRow.innerHTML = html;
        wrapper.appendChild(newRow);
        variantIndex++;
    });
    document.addEventListener('click', function(e){
        if(e.target && (e.target.classList.contains('remove-variant') || e.target.closest('.remove-variant'))){
            e.target.closest('.variant-row').remove();
        }
    });
    $(document).ready(function() {
        $('#variantsUpdate').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove();
            let productId = $(this).data('product-id');
            let formData = new FormData(this);
            let url = "{{ route('admin.products.attributes.variants.store', ':id') }}".replace(':id', productId);

            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.errors) {
                        $.each(response.responseJSON.errors, function(field, error) {
                            let inputName = field.split('.').reduce((acc, curr, index) => {
                                return index === 0 ? curr : acc + '[' + curr + ']';
                            }, '');
                            
                            let $input = $('[name="' + inputName + '"]');
                            if ($input.length) {
                                $input.after('<span class="text-danger">' + error + '</span>');
                            }
                        });
                        toastr.error('Please correct the form errors.');
                    } else {
                        toastr.error(response.responseJSON?.message || 'Failed to process the request');
                    }
                }
            });
        });
    });
</script>
@endpush
@endpush