<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Datapemesanan extends Component
{
    public $orders = [];

    public function mount()
    {
        $this->orders = Order::with(['user', 'items.product'])->latest()->get();
    }

    public function setujui($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'disetujui']);


        $this->orders = Order::with(['user', 'items.product'])->latest()->get();
        $this->dispatch('success', 'Pesanan berhasil disetujui');
    }

    public function tolak($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status'=>'ditolak']);

        $this->orders = Order::with(['user', 'items.product'])->latest()->get();
        $this->dispatch('success', 'Pesanan berhasil ditolak');
    }

    public function render()
    {
        return view('livewire.admin.datapemesanan');
    }
}
