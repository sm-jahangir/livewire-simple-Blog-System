<div>
    <h2>{{ $count }}</h2>
    <div class="d-flex">
        <button wire:click="decrement" class="btn btn-primary">-</button>
        <input style="width: 20%;" type="number" wire:model="count" class="form-control">
        <button wire:click="increment" class="btn btn-primary">+</button>
    </div>

</div>
