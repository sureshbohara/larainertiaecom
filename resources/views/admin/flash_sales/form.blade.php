<div class="col-12 col-lg-6 mb-2">
    <div class="card shadow-none  border">
        <form id="updateSetting">@csrf
            <div class="card-body row">
                <div class="col-md-12 col-12 mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="flash_sales_title" class="form-control" value="{{ $setting->flash_sales_title ?? '' }}" placeholder="Title" required>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="flash_sales_start_date" value="{{ $setting->flash_sales_start_date?->format('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="flash_sales_end_date" value="{{ $setting->flash_sales_end_date?->format('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-md-12 col-12 mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select id="status" name="is_flash" class="form-select" required>
                        <option value="1" {{ isset($setting->is_flash) && $setting->is_flash ? 'selected' : '' }}>Public</option>
                        <option value="0" {{ isset($setting->is_flash) && !$setting->is_flash ? 'selected' : '' }}>Private</option>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>