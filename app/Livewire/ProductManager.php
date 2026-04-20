<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductManager extends Component
{
    public $search = '';
    public $name, $category, $stock, $price, $product_id;
    public $isOpen = false;

    protected $rules = [
        'name' => 'required|min:3',
        'category' => 'required',
        'stock' => 'required|integer|min:1',
        'price' => 'required|numeric|min:1',
    ];

    public function render()
    {
        $products = Product::where('name', 'like', '%' . $this->search . '%')
            ->latest()
            ->get();

        return view('livewire.product-manager', compact('products'))
            ->layout('layouts.app');
    }

    public function create()
    {
        $this->resetInput();
        $this->isOpen = true;
    }

    public function store()
    {
        $this->validate();

        Product::updateOrCreate(
            ['id' => $this->product_id],
            [
                'name' => $this->name,
                'category' => $this->category,
                'stock' => $this->stock,
                'price' => $this->price,
            ]
        );

        session()->flash('message', 'Product saved successfully.');

        $this->closeModal();
        $this->resetInput();
    }

    public function edit($id)
    {
        $p = Product::findOrFail($id);

        $this->product_id = $id;
        $this->name = $p->name;
        $this->category = $p->category;
        $this->stock = $p->stock;
        $this->price = $p->price;

        $this->isOpen = true;
    }

    public function delete($id)
    {
        Product::find($id)->delete();
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInput()
    {
        $this->name = '';
        $this->category = '';
        $this->stock = '';
        $this->price = '';
        $this->product_id = null;
    }
}