<div>
    <h2>{{ $count }}</h2>
    <div class="d-flex">
        <button wire:click="decrement" class="btn btn-primary">Decrement</button>
        <input type="number" wire:model="count" class="form-control">
        <button wire:click="increment" class="btn btn-primary">Increment</button>
    </div>

</div>
