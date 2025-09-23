<x-backend.form.textarea
    name="notesRich"
    label="Order Notes"
    placeholder="Write your notes..."
    style="min-height: 900px;"
    :rich="true"
    wire:model="description"
/>
<x-backend.form.textarea
    name="notesRich"
    label="Order Notes"
    placeholder="Write your notes..."
    :rich="true"
    height="900"
    wire:model="description"
/>

🟢 Example 3 – Support Both height and style
<x-backend.form.textarea
    name="notesRich"
    label="Order Notes"
    placeholder="Write your notes..."
    :rich="true"
    height="900"
    style="max-height: 1200px;"
    wire:model="description"
/>
