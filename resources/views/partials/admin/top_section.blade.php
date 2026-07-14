
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-2 row-cols-xl-4">
    <!-- Total Product -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Product</p>
                        <h4 class="my-1">{{ $totalProduct }}</h4>
                        <p class="mb-0 font-13 {{ $totalProductLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-box-seam"></i> {{ $totalProductLastWeek }} from last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-purple text-white ms-auto">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Category -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Category</p>
                        <h4 class="my-1">{{ $totalCategory }}</h4>
                        <p class="mb-0 font-13 {{ $totalCategoryLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-tags"></i> {{ $totalCategoryLastWeek }} from last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-success text-white ms-auto">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Brand -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Brand</p>
                        <h4 class="my-1">{{ $totalBrand }}</h4>
                        <p class="mb-0 font-13 {{ $totalBrandLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-bookmark-star"></i> {{ $totalBrandLastWeek }} from last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-danger text-white ms-auto">
                        <i class="bi bi-bookmark-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Customer -->
    <div class="col mb-2">
        <div class="card radius-10">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 text-secondary">Total Customer</p>
                        <h4 class="my-1">{{ $totalCustomer }}</h4>
                        <p class="mb-0 font-13 {{ $totalCustomerLastWeek > 0 ? 'text-success' : 'text-danger' }}">
                            <i class="bi bi-people"></i> {{ $totalCustomerLastWeek }} from last week
                        </p>
                    </div>
                    <div class="widget-icon-large bg-gradient-info text-white ms-auto">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
