<x-backend.form.input
    name="project_name"
    label="Project Name"
    placeholder="Write Project Name"
    wire:model="projectName"
/>

<x-backend.form.slug
    name="slug"
    label="Slug"
    for="project_name"
    placeholder="Auto-generated slug"
    readonly
    wire:model="slug"
/>
