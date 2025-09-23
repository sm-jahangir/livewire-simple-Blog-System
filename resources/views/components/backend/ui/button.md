1️⃣ Submit Button (Primary)
<div class="d-grid gap-2">
    <x-backend.form.button
        type="submit"
        variant="primary"
        icon="material-symbols-outlined me-1"
        iconPosition="left"
    >
        Create Tag
    </x-backend.form.button>
</div>


2️⃣ Secondary Link Button
<div class="d-grid gap-2">
    <x-backend.form.button
        as="a"
        href="{{ route('app.tags.index') }}"
        variant="secondary"
        icon="material-symbols-outlined me-1"
        iconPosition="left"
    >
        Back to Tags
    </x-backend.form.button>
</div>

3️⃣ Large Danger Button with Right Icon
<x-backend.form.button
    type="button"
    variant="danger"
    size="lg"
    icon="ri-delete-bin-line"
    iconPosition="right"
>
    Delete Tag
</x-backend.form.button>


4️⃣ Loading State (Livewire)
<x-backend.form.button
    type="submit"
    variant="primary"
    wire:click="saveTag"
    :loading="true"
>
    Saving...
</x-backend.form.button>
