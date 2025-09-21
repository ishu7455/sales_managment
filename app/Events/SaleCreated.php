<?php
namespace App\Events;

use App\Models\Sale;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class SaleCreated implements ShouldBroadcast
{
    use SerializesModels;

    public $sale;

    public function __construct(Sale $sale)
    {
        $this->sale = $sale->load('product','region');
    }

    public function broadcastOn()
    {
        return new Channel('sales');
    }

    public function broadcastAs()
    {
        return 'SaleCreated';
    }

    public function broadcastWith()
    {
        return [
            'html' => view('sales.partials.item_table_row', [
                'sale' => $this->sale->load('product','region')
            ])->render()
        ];
    }

}

