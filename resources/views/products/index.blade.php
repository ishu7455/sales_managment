@extends('layouts.app')

@section('content')
<div class="card p-3 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Products</h5>

        <div class="d-flex align-items-center gap-2">
            {{-- Category Filter --}}
            <select id="categoryFilter" class="form-select form-select-sm">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>

            @if(auth()->user()->role === 'admin')
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#productModal">
                    <i class="fa fa-plus me-1"></i> Add
                </button>
            @endif
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price (₹)</th>
                </tr>
            </thead>
            <tbody id="productListContainer">
                @foreach($products as $product)
                    @include('products.row', [
                        'product' => $product,
                        'iteration' => ($products->currentPage() - 1) * $products->perPage() + $loop->iteration
                    ])
                @endforeach

            </tbody>
        </table>
    </div>

    <div class="text-center mt-3">
        <button id="loadMoreBtn" class="btn btn-outline-primary btn-sm">Load more</button>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="productForm" class="modal-content p-3">
            @csrf
            <div class="modal-header">
                <h6 class="modal-title">Add Product</h6>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input name="name" class="form-control mb-2" placeholder="Product name" required>
                <select name="category_id" class="form-select mb-2" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
                <input name="price" type="number" step="0.01" class="form-control" placeholder="Price" required>
            </div>
            <div class="modal-footer p-0 pt-2 border-0">
                <button type="submit" class="btn btn-success btn-sm w-100">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
var page = 2;

$('#loadMoreBtn').on('click', function(){
    let category = $('#categoryFilter').val();
    $.get('/products', { page: page, category: category }, function(html){
        if($.trim(html) === ''){
            $('#loadMoreBtn').prop('disabled', true).text('No more');
            return;
        }
        $('#productListContainer').append(html);
        page++;
    });
});

$('#productForm').on('submit', function(e){
    e.preventDefault();
    $.post('/products/ajax-create', $(this).serialize())
        .done(function(res){
            if(res.success){
                $('#productModal').modal('hide');
                alert('Product added');
                location.reload();
            }
        })
        .fail(function(xhr){
            alert('Error: '+(xhr.responseJSON?.message || 'Validation error'));
        });
});

$(document).on('click', '.editable-price', function(){
    let span = $(this);
    let id = span.data('id');
    let current = span.text();
    let input = $('<input type="number" step="0.01" class="form-control form-control-sm" style="width:100px;">').val(current);
    span.replaceWith(input);
    input.focus();

    input.on('blur keypress', function(e){
        if(e.type === 'blur' || (e.type === 'keypress' && e.which === 13)){
            let newPrice = input.val();
            $.post('/products/ajax-update-price', { 
                _token: '{{ csrf_token() }}', 
                id: id, 
                price: newPrice 
            }, function(res){
                if(res.success){
                    input.replaceWith('<span class="editable-price" data-id="'+id+'">'+parseFloat(newPrice).toFixed(2)+'</span>');
                } else {
                    alert('Error updating price');
                    input.replaceWith('<span class="editable-price" data-id="'+id+'">'+current+'</span>');
                }
            });
        }
    });
});

$('#categoryFilter').on('change', function(){
    let category = $(this).val();
    page = 2;
    $.get('/products', { category: category }, function(html){
        $('#productListContainer').html(html);
        $('#loadMoreBtn').prop('disabled', false).text('Load more');
    });
});
</script>
@endsection
