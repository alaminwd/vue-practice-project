<table class="table table-bordered table-modern text-center">
    <thead>
        <tr>
            <th>#</th>
            <th>Preview</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Category</th>
            <th>Subcategory</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $key => $product)
            <tr>
                <td>{{ $key + 1 }}</td>

                <td>
                    @if($product->preview)
                        <img src="{{ asset($product->preview) }}"
                             class="product-img">
                    @else
                        —
                    @endif
                </td>

                <td>{{ $product->product_name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->category->category_name ?? '-' }}</td>
                <td>{{ $product->subcategory->subcategory ?? '-' }}</td>

                <td>
                    <button class="btn btn-primary btn-sm action-btn">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm action-btn">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No products found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $products->links() }}
</div>

<script>
    <script>
    function fetchProducts(page = 1) {
        let search  = $('#search').val();
        let perPage = $('#perPage').val();

        $.ajax({
            url: "{{ route('admin.product') }}?page=" + page,
            data: { search, perPage },
            success: function (data) {
                $('#productTable').html(data);
            }
        });
    }

    $('#search').on('keyup', function () {
        fetchProducts();
    });

    $('#perPage').on('change', function () {
        fetchProducts();
    });

    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        fetchProducts(page);
    });
</script>

</script>