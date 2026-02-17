@extends('layouts.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="row">

        {{-- ================= INVENTORY LIST (LEFT) ================= --}}
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4 border-0 rounded-lg animate__animated animate__fadeInLeft">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Inventory List</h5>
                    <span class="badge badge-info">{{ $inventories->count() }} Items</span>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle table-striped">
                        <thead class="thead-dark text-center">
                            <tr>
                                <th>#</th>
                                <th>Color</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Final Price</th>
                                <th>Qty</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($inventories as $inventory)
                            <tr class="text-center align-middle">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $inventory->color->color_name ?? '-' }}</td>
                                <td>{{ $inventory->size->size_name ?? '-' }}</td>
                                <td>৳{{ $inventory->price }}</td>
                                <td class="text-primary fw-bold">৳{{ $inventory->final_price }}</td>
                                <td>{{ $inventory->quantity }}</td>
                                <td>
                                    <span class="badge badge-{{ $inventory->quantity > 0 ? 'success' : 'danger' }} px-3 py-2 animate__animated animate__pulse animate__infinite">
                                        {{ $inventory->stock_status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No inventory found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ================= ADD INVENTORY FORM (RIGHT) ================= --}}
        <div class="col-lg-5">
            <div class="card inventory-card shadow border-0 rounded-lg animate__animated animate__fadeInRight">
                <div class="card-header bg-primary text-white d-flex align-items-center">
                    <i class="fas fa-boxes mr-2"></i>
                    <h5 class="mb-0">Add Inventory</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventory.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $products->id }}">

                        {{-- Product --}}
                        <div class="form-group mb-3">
                            <label>Product</label>
                            <input type="text" class="form-control" value="{{ $products->product_name }}" readonly>
                        </div>

                        <div class="row">
                            {{-- Color --}}
                            <div class="col-md-6 form-group mb-3">
                                <label>Color</label>
                                <select name="color_id" class="form-control">
                                    <option value="">Select Color</option>
                                    @foreach($colors as $color)
                                        <option value="{{ $color->id }}">{{ $color->color_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Size --}}
                            <div class="col-md-6 form-group mb-3">
                                <label>Size</label>
                                <select name="size_id" class="form-control">
                                    <option value="">Select Size</option>
                                    @foreach($sizes as $size)
                                        <option value="{{ $size->id }}">{{ $size->size_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="form-group mb-3">
                            <label>Price</label>
                            <input type="number" name="price" id="price" class="form-control" placeholder="Enter price">
                        </div>

                        <div class="row">
                            {{-- Discount Type --}}
                            <div class="col-md-6 form-group mb-3">
                                <label>Discount Type</label>
                                <select name="discount_type" id="discount_type" class="form-control">
                                    <option value="">None</option>
                                    <option value="percentage">%</option>
                                    <option value="fixed">৳</option>
                                </select>
                            </div>

                            {{-- Discount --}}
                            <div class="col-md-6 form-group mb-3">
                                <label>Discount</label>
                                <input type="number" name="discount" id="discount" class="form-control" placeholder="Enter discount">
                            </div>
                        </div>

                        {{-- Final Price --}}
                        <div class="form-group mb-3">
                            <label>Final Price</label>
                            <input type="number" name="final_price" id="final_price" class="form-control" readonly>
                        </div>

                        {{-- Quantity --}}
                        <div class="form-group mb-3">
                            <label>Quantity</label>
                            <input type="number" name="quantity" class="form-control" min="0" value="0" required>
                        </div>

                        <button class="btn btn-primary btn-block btn-lg shadow animate__animated animate__pulse animate__infinite">
                            <i class="fas fa-save"></i> Save Inventory
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ================= ANIMATION & STYLING ================= --}}



@endsection

@section('script')
    <script>
    function calculatePrice() {
        let price = parseFloat(document.getElementById('price').value) || 0;
        let discountType = document.getElementById('discount_type').value;
        let discount = parseFloat(document.getElementById('discount').value) || 0;
        let finalPrice = price;

        if (discountType === 'percentage') {
            finalPrice = price - (price * discount / 100);
        }

        if (discountType === 'fixed') {
            finalPrice = price - discount;
        }

        if (finalPrice < 0) finalPrice = 0;

        document.getElementById('final_price').value = finalPrice.toFixed(2);
    }

    document.getElementById('price').addEventListener('keyup', calculatePrice);
    document.getElementById('discount').addEventListener('keyup', calculatePrice);
    document.getElementById('discount_type').addEventListener('change', calculatePrice);
</script>

@endsection

@section('style')
   
@endsection