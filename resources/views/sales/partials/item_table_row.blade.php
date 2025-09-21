<tr id="sale-{{ $sale->id }}">
    <td>{{ $sale->product->name ?? '-' }}</td>
    <td>{{ $sale->region->name ?? '-' }}</td>
    <td>{{ $sale->quantity }}</td>
    <td>₹{{ number_format($sale->unit_price, 2) }}</td>
    <td>₹{{ number_format($sale->total, 2) }}</td>
    <td>{{ $sale->sold_at }}</td>
</tr>
