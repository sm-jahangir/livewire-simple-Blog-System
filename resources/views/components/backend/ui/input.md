<x-backend.form.input
    name="project_name"
    :floating="true"
    label="Project Name"
    placeholder="Write Project Name"
    help-text="This is a help text."
    icon="ri-user-line"
    iconPosition="left"
    wire:model="projectName" />

<x-backend.form.input
    type="number"
    name="phone"
    :floating="true"
    label="Phone"
    placeholder="Enter Phone Number"
    help-text="This is a help text."
    icon="ri-phone-line"
    iconPosition="left"
    wire:model="phone" />

<x-backend.form.input
    type="email"
    name="email"
    :floating="true"
    label="Email"
    placeholder="Enter Email"
    help-text="This is a help text."
    wire:model="email" />

