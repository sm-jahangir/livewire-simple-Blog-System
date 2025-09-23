{{-- Default vertical --}}
<x-backend.form.switch
    name="status"
    label="User Status"
    :checked="true"
    help-text="Enable or disable this user."
/>

{{-- Inline modern style --}}
<x-backend.form.switch
    name="notifications"
    label="Notifications"
    :checked="false"
    inline="true"
    on-text="On"
    off-text="Off"
/>

<!-- For Form Submit -->
 <form id="toggle-form-{{ $tag->id }}" action="{{ route('app.tag.toggle-status', $tag->id) }}" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
</form>
<x-backend.form.switch
    name="is_active"
    :checked="$tag->is_active"
    inline="true"
    containerClass="mb-0"
    onChange="document.getElementById('toggle-form-{{ $tag->id }}').submit();"
/>
