<form method="get" action="{{ route('admin.products.index') }}" id="filterForm">
    <div class="card-header py-3">
        <div class="row align-items-center m-0">

          
            <div class="col-md-2 col-12 me-auto mb-md-0 mb-3">
                <select class="form-select" name="type" id="productType">
                    <option value="" {{ request('type') == '' ? 'selected' : '' }}>Show all</option>
                    <option value="Travel Size" {{ request('type') == 'Travel Size' ? 'selected' : '' }}>Travel Size</option>
                    <option value="Eau De Parfum" {{ request('type') == 'Eau De Parfum' ? 'selected' : '' }}>Eau De Parfum</option>
                    <option value="Eau De Toilette" {{ request('type') == 'Eau De Toilette' ? 'selected' : '' }}>Eau De Toilette</option>
                    <option value="Deodorant" {{ request('type') == 'Deodorant' ? 'selected' : '' }}>Deodorant</option>
                    <option value="Pure Perfume" {{ request('type') == 'Pure Perfume' ? 'selected' : '' }}>Pure Perfume</option>
                </select>
            </div>

          
            <div class="col-md-2 col-12 me-auto mb-md-0 mb-3">
                <select class="form-select" name="category_id" id="categoryId">
                    <option value="" {{ request('category_id') == '' ? 'selected' : '' }}>All Categories</option>
                    @foreach (\App\Models\Category::active()->select('id', 'name')->get() as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

         
            <div class="col-md-4 col-6">
                <input type="search" name="name" id="searchInput" class="form-control" value="{{ request('name') }}" placeholder="Search...">
            </div>

     
            <div class="col-md-2 col-6">
                <select class="form-select" name="status" id="statusSelect">
                    <option value="" {{ request('status') === '' ? 'selected' : '' }}>Show all</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Publish</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            
            
      

       
            <div class="col-md-1 col-6">
                <a href="{{ route('admin.products.index') }}" class="btn btn-custom">Reset</a>
            </div>

        </div>
    </div>
</form>
