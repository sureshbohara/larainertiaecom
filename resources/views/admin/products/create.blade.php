@extends('layouts.app')

@section('title', 'Products')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Product'" :subTitle="isset($product) ? 'Update Products' : 'Create Products'" :breadcrumbItems="['Dashboard', 'Products']" />

    <div class="card mb-1">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-1">
            <h6 class="mb-0 text-light">{{ isset($product) ? __('Update Product') : __('Create Product') }}</h6>
            <a class="mb-0 btn btn-light" href="{{ route('admin.products.index') }}">
                <i class="bi bi-table"></i> View All Data
            </a>
        </div>
        
        <div class="card-body w-100 bg-light p-2">
           @include('admin.products.form')
       </div>
   </div>
</main>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        let faqIndex = $('.faqsConfiguration').length;
        $('.addFaqs').on('click', function () {
            let faqHtml = `
            <div class="row faqsConfiguration mb-2">
                <div class="col-12 mb-2">
                    <input type="text" name="faqs[${faqIndex}][question]" class="form-control" placeholder="Question?">
                </div>
                <div class="col-12 mb-2">
                    <textarea name="faqs[${faqIndex}][answer]" class="form-control" placeholder="Answer"></textarea>
                </div>
                <div class="col-2 mb-2">
                    <button type="button" class="btn btn-danger btn-sm removeFaqs"><i class="bi bi-trash"></i></button>
                </div>
            </div>`;
            $('.faqsDisplay').append(faqHtml);
            faqIndex++;
        });
        $(document).on('click', '.removeFaqs', function () {
            $(this).closest('.faqsConfiguration').remove();
        });
        $('#type').on('change', function () {
            $('#simpleFields').toggle(this.value === 'simple');
        });
    });
</script>


<script>
    $(document).ready(function () {
        let specIndex = $('.configKeyRow').length;

        $('.addBtn').on('click', function () {
            const newRow = `
                <div class="row mb-2 configKeyRow">
                    <div class="form-group col-md-5">
                        <input type="text" name="specifications[${specIndex}][label]" class="form-control" placeholder="Label (e.g., Color, Weight)"  required>
                    </div>
                    <div class="form-group col-md-5">
                        <input type="text" name="specifications[${specIndex}][value]" class="form-control" placeholder="Value (e.g., Red, 500g)" required>
                    </div>
                    <div class="form-group col-md-2">
                        <button type="button" class="btn btn-danger removeConfigKey" title="Remove Config">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            $('.groupKeyRow').append(newRow);
            specIndex++;
        });

        $(document).on('click', '.removeConfigKey', function () {
            $(this).closest('.configKeyRow').remove();
        });
    });
</script>




<script type="text/javascript">
    $(document).ready(function() {
        $('#productForm').on('submit', function(e) {
            e.preventDefault();
            $('.text-danger').remove(); 
            let formData = new FormData(this);
            let url = $(this).attr('action');
            $.ajax({
                type: 'POST',
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    toastr.success(response.message);
                    setTimeout(() => {
                        window.location.href = '{{ route("admin.products.index") }}';
                    }, 1000);
                },
                error: function(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(field, errors) {
                            $('[name="' + field + '"]').after('<span class="text-danger">' + errors.join(', ') + '</span>');
                        });
                        toastr.error('Please correct the form errors.');
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Failed to process the request');
                    }
                }
            });
        });
    });
</script>



<script type="text/javascript">
  $(document).on('click', '.delete-gallery-image', function () {
    if (!confirm('Are you sure you want to delete this image?')) return;
    const imageName = $(this).data('image');
    const productId = $(this).data('product-id');
    const button = this;
    $.ajax({
      type: 'POST',
      url: '/admin/products/' + productId + '/delete-gallery',
      data: {
        image: imageName,
        _token: "{{ csrf_token() }}"
    },
    success: function (response) {
        if (response.status === 200 || response.message === 'Image deleted successfully') {
          toastr.success(response.message);
          $(button).closest('.gallery-image').remove();
      } else {
          toastr.error(response.message);
      }
  },
  error: function () {
    toastr.error('An error occurred while deleting the image.');
}
});
});
</script>
@endpush