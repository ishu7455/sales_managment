@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-3">
        <div class="card card-stat p-3 text-center">
            <h6>Total Revenue</h6>
            <h3 id="totalRevenue">₹0</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat p-3 text-center">
            <h6>Unique Products Sold</h6>
            <h3 id="uniqueProducts">0</h3>
        </div>
    </div>
   
    <div class="col-md-6">
        <div class="card p-3">
            <form id="filtersForm" class="row g-2">
                <div class="col-sm-4">
                    <label>From</label>
                    <input type="date" name="from" class="form-control">
                </div>
                <div class="col-sm-4">
                    <label>To</label>
                    <input type="date" name="to" class="form-control">
                </div>
                <div class="col-sm-4 d-flex">
                    <select name="region" class="form-select me-2">
                        <option value="">All Regions</option>
                        @foreach($regions as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card p-3">
            <canvas id="salesChart" height="400"></canvas>
        </div>
    </div>
</div>

<div class="row">
    <div class="{{ auth()->user()->role === 'admin' ? 'col-md-8' : 'col-md-12' }}">

        <div class="card p-3">
            <h5>Sales List</h5>
            <div id="salesListContainer">
              @include('sales.partials.list', ['sales' => \App\Models\Sale::with(['product','region'])->orderBy('sold_at','desc')->paginate(12)])
            </div>
            <div class="text-center my-3">
                <button id="loadMoreSalesBtn" class="btn btn-outline-primary">Load more</button>
            </div>
        </div>
    </div>
    
    @if(auth()->user()->role === 'admin')
    <div class="col-md-4">
        <div class="card p-3">
            <h5>Add Sale</h5>
            <form id="addSaleForm">
                <div class="mb-2">
                    <select name="product_id" id="productSelect" class="form-select" required>
                        <option value="">Select Product</option>
                        @foreach(\App\Models\Product::latest()->limit(50)->get() as $p)
                            <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-category="{{ $p->category_id }}">
                                {{ $p->name }} (₹{{ $p->price }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <select name="region_id" class="form-select" required>
                        <option value="">Select Region</option>
                        @foreach(\App\Models\Region::all() as $r)
                            <option value="{{ $r->id }}">{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <input type="number" name="quantity" class="form-control" value="1" min="1">
                </div>
                <div class="mb-2">
                    <input type="datetime-local" name="sold_at" class="form-control">
                </div>
                <button class="btn btn-primary" type="submit">Add Sale</button>
            </form>
        </div>
    </div>
</div>
@endif
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
$(function(){
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }});

    var ctx = document.getElementById('salesChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'line',
        data: { labels: [], datasets: [{ label: 'Revenue', data: [], fill: false, borderColor: 'rgb(75, 192, 192)', tension: 0.3 }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    function fetchSummary(){
        var params = $('#filtersForm').serialize();
        $.getJSON('/api/sales-summary?'+params, function(res){
            $('#totalRevenue').text('₹' + (res.total_revenue || 0));
            $('#uniqueProducts').text(res.unique_products || 0);
        });
    }

    function fetchChart(){
        var params = $('#filtersForm').serialize();
        $.getJSON('/api/sales-chart?'+params, function(res){
            chart.data.labels = res.labels;
            chart.data.datasets[0].data = res.data.map(Number);
            chart.update();
        });
    }

    $('#filtersForm input, #filtersForm select').on('change', function(){
        fetchSummary();
        fetchChart();
    });

    fetchSummary();
    fetchChart();

    var page = 2;
    $('#loadMoreSalesBtn').on('click', function(){
        $.get('/sales/load-more?page='+page, function(html){
            if($.trim(html) == '') {
                $('#loadMoreSalesBtn').prop('disabled', true).text('No more');
                return;
            }
            $('#salesListContainer .row').append($(html).find('.row').html() || html);
            page++;
        });
    });

    $('#addSaleForm').on('submit', function(e){
        e.preventDefault();
        $.post('/sales', $(this).serialize())
            .done(function(res){
                if(res.success){
                    alert('Sale added');
                    fetchSummary();
                    fetchChart();
                }
            })
            .fail(function(xhr){ alert('Error: '+xhr.responseJSON?.message); });
    });

   
    if (typeof Echo !== 'undefined') {
        Echo.channel('sales').listen('.SaleCreated', (e) => {
            fetchSummary();
            fetchChart();

            if (e.html) {
                $('#noSalesRow').remove();
                $('#salesListContainer tbody').prepend(e.html);

            }
        });
    }

});
</script>
@endsection
