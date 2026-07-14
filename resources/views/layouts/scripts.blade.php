<script>
    // Summernote Image Upload/Delete
    $(document).ready(function() {
        $('.editor').summernote({
            height: 200,
            callbacks: {
                onImageUpload: function(files) {
                    sendFile(files[0], $(this));
                },
                onMediaDelete: function(target) {
                    var imageSrc = $(target).attr('src');
                    deleteImage(imageSrc, $(this));
                }
            }
        });
        function sendFile(file, editor) {
            var formData = new FormData();
            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: "",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(url) {
                    editor.summernote('insertImage', url);
                },
                error: function() {
                    showToast('Error uploading image', 'error');
                }
            });
        }
        function deleteImage(imageSrc, editor) {
            var filename = imageSrc.substring(imageSrc.lastIndexOf('/') + 1);
            $.ajax({
                url: "",
                method: 'POST',
                data: { filename: filename, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    console.log(response.message);
                    var $editable = editor.summernote('getLayoutInfo').editable[0];
                    $(`img[src="${imageSrc}"]`, $editable).remove();
                },
                error: function() {
                    showToast('Error deleting image', 'error');
                }
            });
        }
    });

    // Toastify Notification
    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            stopOnFocus: true,
            style: {
                background: type === 'success' ? "#28a745" : "#dc3545"
            }
        }).showToast();
    }

    // Confirm Delete
    function confirmDelete(event, formId) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
                showToast("Deleted successfully", "success");
            }
        });
    }

    // Checkbox Master/Sub
    $(document).ready(function() {
        $('#master').on('click', function() {
            $('.sub_check').prop('checked', $(this).is(':checked'));
        });
        $('.sub_check').on('change', function() {
            $('#master').prop('checked', $('.sub_check:checked').length === $('.sub_check').length);
        });
    });

    // Profile Image Preview
    $('#profileImageInput').on('change', function() {
        document.querySelector('.preview').src = window.URL.createObjectURL(this.files[0]);
    });

   
</script>