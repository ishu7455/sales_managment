<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Region</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Sold At</th>
            </tr>
        </thead>
        <tbody id="salesTableBody">
    @forelse($sales as $sale)
        @include('sales.partials.item_table_row', ['sale' => $sale])
    @empty
        <tr id="noSalesRow">
            <td colspan="6" class="text-center">No sales found.</td>
        </tr>
    @endforelse
</tbody>

    </table>
</div>