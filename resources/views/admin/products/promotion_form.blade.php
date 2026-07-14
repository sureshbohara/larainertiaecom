<div class="col-12">
 <div class="alert alert-info small mb-3">
  <strong class="d-block mb-2">🛒 How to Set Up a "Buy X → Get Y Free" Promotion</strong>
  <p class="mb-2">Use this form to create a promotion where customers receive a free product after purchasing specific items.</p>
  
   <ol class="ps-3 mb-2">
      <li><strong>Buy Product(s):</strong> Select one or more products the customer must purchase.</li>
      <li><strong>Free Product(s):</strong> Select the product(s) to be given for free.</li>
      <li><strong>Buy Quantity:</strong> How many of the selected "buy" product(s) must be purchased.</li>
      <li><strong>Free Quantity:</strong> How many free product(s) the customer receives.</li>
      <li><strong>Start Date / End Date:</strong> When the promotion becomes active and ends.</li>
  </ol>

  <div class="bg-white border-start border-4 border-primary p-2 ps-3 rounded">
    <strong>Example:</strong> <em>Buy 2 Shampoos & Conditioners → Get 1 Conditioner Free</em>
  </div>
</div>


  <form id="productForm" action="{{ route('admin.products.free.promotion') }}" method="POST">
    @csrf
    <div class="row g-2">

      <div class="col-md-12 mb-3">
        <label><b>Buy Product(s)</b></label>
        <select name="product_id[]" id="buyProducts" class="form-control" multiple required>
          @foreach(App\Models\Product::active()->orderBy('id', 'desc')->get() as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-12 mb-3">
        <label><b>Free Product(s)</b></label>
        <select name="free_product_id[]" id="freeProduct" class="form-control" multiple required>
          @foreach(App\Models\Product::all() as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-2 mb-3">
        <label>Buy Quantity</label>
        <input type="number" name="buy_qty" class="form-control" min="1" value="1" required>
      </div>

      <div class="col-md-2 mb-3">
        <label>Free Quantity</label>
        <input type="number" name="free_qty" class="form-control" min="1" value="1" required>
      </div>

      <div class="col-md-3 mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" class="form-control">
      </div>

      <div class="col-md-3 mb-3">
        <label>End Date</label>
        <input type="date" name="end_date" class="form-control">
      </div>

      <div class="col-md-2 mb-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100">Add</button>
      </div>
    </div>
  </form>
</div>
