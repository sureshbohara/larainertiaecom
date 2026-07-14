// resources/js/product-form.js
import $ from 'jquery';
import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

// CSRF Setup
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

document.addEventListener('DOMContentLoaded', () => {
    let variantIndex = document.querySelectorAll('.variant-row').length;
    let faqIndex = document.querySelectorAll('.faqsConfiguration').length;
    let previewUrls = [];

    // Toggle Variants
    const toggleVariants = () => {
        const type = document.getElementById('type').value;
        document.getElementById('simple-fields').style.display = type === 'simple' ? 'block' : 'none';
        document.getElementById('variants-section').style.display = type === 'variable' ? 'block' : 'none';
    };

    document.getElementById('type').addEventListener('change', toggleVariants);

    // Add Variant Row
    window.addVariantRow = () => {
        const container = document.getElementById('variants-container');
        const row = document.createElement('div');
        row.className = 'variant-row mb-3 border p-3';
        row.innerHTML = `
            <div class="row">
                <div class="col-6 mb-3">
                    <label for="variant_sku_${variantIndex}">Variant SKU</label>
                    <input type="text" name="variants[${variantIndex}][sku]" id="variant_sku_${variantIndex}" class="form-control" required placeholder="e.g., SKU-RED-S">
                    <div id="variant_sku_${variantIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-6 mb-3">
                    <label for="variant_price_${variantIndex}">Variant Price</label>
                    <input type="number" step="0.01" name="variants[${variantIndex}][sales_price]" id="variant_price_${variantIndex}" class="form-control" required placeholder="e.g., 19.99" min="0">
                    <div id="variant_price_${variantIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-6 mb-3">
                    <label for="variant_stock_${variantIndex}">Variant Stock</label>
                    <input type="number" name="variants[${variantIndex}][stock]" id="variant_stock_${variantIndex}" class="form-control" required placeholder="e.g., 50" min="0">
                    <div id="variant_stock_${variantIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-12 mb-3">
                    <label for="variant_attributes_${variantIndex}">Variant Attributes</label>
                    <select name="variants[${variantIndex}][attribute_term_ids][]" id="variant_attributes_${variantIndex}" multiple class="form-select" required>
                        ${document.querySelector('#variants-container select')?.innerHTML || ''}
                    </select>
                    <div id="variant_attributes_${variantIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-12">
                    <button type="button" class="btn btn-danger btn-sm remove-variant">Remove Variant</button>
                    <input type="hidden" name="variants[${variantIndex}][index]" value="${variantIndex}">
                </div>
            </div>
        `;
        container.appendChild(row);
        variantIndex++;
    };

    // Remove Variant
    document.getElementById('variants-container').addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-variant')) {
            e.target.closest('.variant-row').remove();
        }
    });

    // Image Preview
    document.getElementById('image').addEventListener('change', (event) => {
        const file = event.target.files[0];
        if (!file) return;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (!allowedTypes.includes(file.type)) {
            toastr.error('Only JPEG, PNG, or GIF images are allowed.');
            event.target.value = '';
            return;
        }
        if (file.size > maxSize) {
            toastr.error('Image size must not exceed 5MB.');
            event.target.value = '';
            return;
        }
        previewUrls.forEach(url => URL.revokeObjectURL(url));
        previewUrls = [URL.createObjectURL(file)];
        document.querySelector('.preview').src = previewUrls[0];
    });

    // Gallery Preview
    document.getElementById('gallery').addEventListener('change', (event) => {
        const galleryPreviews = document.getElementById('galleryPreviews');
        galleryPreviews.innerHTML = '';
        previewUrls.forEach(url => URL.revokeObjectURL(url));
        previewUrls = [];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        Array.from(event.target.files).forEach(file => {
            if (!allowedTypes.includes(file.type)) {
                toastr.error(`File ${file.name} is not a valid image.`);
                return;
            }
            if (file.size > maxSize) {
                toastr.error(`File ${file.name} exceeds 5MB.`);
                return;
            }
            const url = URL.createObjectURL(file);
            previewUrls.push(url);
            const img = document.createElement('img');
            img.src = url;
            img.width = 100;
            img.style.margin = '5px';
            galleryPreviews.appendChild(img);
        });
    });

    // Add FAQ
    document.querySelector('.addFaqs').addEventListener('click', () => {
        const faqsDisplay = document.querySelector('.faqsDisplay');
        faqIndex++;
        const faqHTML = `
            <div class="row faqsConfiguration mb-2">
                <div class="col-12 mb-3">
                    <label for="faq_label_${faqIndex}">FAQ Question</label>
                    <input type="text" name="faqs[${faqIndex}][label]" id="faq_label_${faqIndex}" class="form-control" placeholder="FAQs Question">
                    <div id="faq_label_${faqIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-12 mb-3">
                    <label for="faq_detail_${faqIndex}">FAQ Answer</label>
                    <textarea class="form-control" name="faqs[${faqIndex}][detail]" id="faq_detail_${faqIndex}" placeholder="FAQs Answer"></textarea>
                    <div id="faq_detail_${faqIndex}-error" class="text-danger" role="alert"></div>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-danger btn-sm removeFaqs"><i class="bi bi-trash"></i> Remove</button>
                </div>
            </div>
        `;
        faqsDisplay.insertAdjacentHTML('beforeend', faqHTML);
    });

    // Remove FAQ
    document.querySelector('.faqsDisplay').addEventListener('click', (e) => {
        if (e.target.classList.contains('removeFaqs') || e.target.closest('.removeFaqs')) {
            e.target.closest('.faqsConfiguration').remove();
        }
    });

    // Category Hierarchy
    document.querySelectorAll('.sub-category, .sub-sub-category').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (this.checked) {
                const parentId = this.dataset.parent;
                if (parentId) {
                    document.getElementById(`category-${parentId}`).checked = true;
                }
            }
        });
    });

    document.querySelectorAll('.main-category').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            if (!this.checked) {
                document.querySelectorAll(`.sub-category[data-parent="${this.value}"], .sub-sub-category[data-parent="${this.value}"]`).forEach(sub => {
                    sub.checked = false;
                });
            }
        });
    });

    // Form Submission
    $('#productForm').on('submit', function (e) {
        e.preventDefault();
        $('.text-danger').empty();
        const form = this;
        const formData = new FormData(form);
        const url = form.dataset.productId ? form.dataset.updateUrl : form.dataset.createUrl;

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            success: response => {
                toastr.success(response.message || 'Product saved successfully!');
            },
            error: response => {
                if (response.responseJSON?.errors) {
                    $.each(response.responseJSON.errors, (field, errors) => {
                        const fieldName = field.includes('.') ? `[name="${field.replace(/\./g, '][')}"]` : `[name="${field}"]`;
                        const inputEl = $(fieldName);
                        if (inputEl.length) {
                            inputEl.first().after(`<span class="text-danger">${errors[0]}</span>`);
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