<script src="{{ asset('admin_assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('admin_assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/peity/jquery.peity.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('admin_assets/js/app.js') }}"></script>
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



<script>
    let editorEnabled = true;
    $(document).ready(function() {
        $('#description').summernote({
            height: 200
        });
    });
    function toggleEditor() {
        if (editorEnabled) {
            $('#description').summernote('destroy');
            document.getElementById('toggleEditorBtn').textContent = 'Enable Editor';
            editorEnabled = false;
        } else {
            // Enable Summernote editor again
            $('#description').summernote({
                height: 200
            });
            document.getElementById('toggleEditorBtn').textContent = 'Disable Editor';
            editorEnabled = true;
        }
    }
</script>
<script>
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
           }
       });
    }
</script>

<script type="text/javascript">
 document.addEventListener('DOMContentLoaded', function () {
    const darkModeButton = document.getElementById('darkModeButton');
    const moonIcon = document.getElementById('moonIcon');
    const userName = document.querySelector('.user-name');
    let isDarkMode = localStorage.getItem('darkMode') === 'enabled';
    updateStyles(isDarkMode);
    darkModeButton.addEventListener('click', function () {
        isDarkMode = !isDarkMode;
        const newMode = isDarkMode ? 'enabled' : 'disabled';
        localStorage.setItem('darkMode', newMode);
        updateStyles(isDarkMode);
    });
    function updateStyles(enableDarkMode) {
        moonIcon.src = enableDarkMode 
        ? '{{asset('default/moon_dark.png')}}' 
        : '{{asset('default/moon_light.png')}}';
        document.documentElement.classList.toggle('dark-theme', enableDarkMode);
        userName.textContent = enableDarkMode ? 'Dark' : 'Light';
    }
});
</script>


<script type="text/javascript">
    $('#updateSetting').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $(document).find("span.text-danger").remove();
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.settings.update') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message);
            },
            error: function(response) {
            if (response.responseJSON && response.responseJSON.errors) {
                $.each(response.responseJSON.errors, function(field_name, error) {
                    $('[name="' + field_name + '"]').after('<span class="text-danger">' + error + '</span>');
                });
            } else {
                 toastr.error(response.error || 'Failed to update');
            }
        }

       });
    });
</script>


<script>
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
                url: "{{ route('admin.ckeditor.upload') }}",
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(url) {
                    editor.summernote('insertImage', url);
                },
                error: function() {
                    alert('Error uploading image');
                }
            });
        }
        function deleteImage(imageSrc, editor) {
            var filename = imageSrc.substring(imageSrc.lastIndexOf('/') + 1);
            $.ajax({
                url: "{{ route('admin.ckeditor.delete') }}",
                method: 'POST',
                data: { filename: filename, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    console.log(response.message);
                    var $editable = editor.summernote('getLayoutInfo').editable[0];
                    $(`img[src="${imageSrc}"]`, $editable).remove();
                },
                error: function() {
                    alert('Error deleting image');
                }
            });
        }
    });
</script>



<script>
$(document).ready(function() {
    $('#mailForm').on('submit', function(e) {
        e.preventDefault();
        $('.text-danger').remove();
        const formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{ route('admin.customers.send-offer') }}",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                toastr.success(response.message);
                 $('#mailForm')[0].reset();
                 setTimeout(() => {
                        window.location.href = '{{ route("admin.dashboard") }}';
                  }, 1000);
            },
            error: function(response) {
                const errors = response.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function(field, error) {
                        $('[name="' + field + '"]').after('<span class="text-danger">' + error + '</span>');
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


                    