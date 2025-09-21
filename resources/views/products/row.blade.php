<tr>
    <td>{{ $iteration }}</td>
    <td>{{ $product->name }}</td>
    <td>{{ $product->category->name ?? '-' }}</td>
    <td>
        @if(auth()->user()->role === 'admin')
            <span class="editable-price" data-id="{{ $product->id }}">{{ number_format($product->price, 2) }}</span>
        @else
            {{ number_format($product->price, 2) }}
        @endif
    </td>
</tr>
