
{{-- Example 1: Basic select without icon --}}
<x-backend.form.select
    name="language"
    label="Programming Language"
    :options="['php' => 'PHP', 'laravel' => 'Laravel', 'alpinejs' => 'Alpine.js']"
    placeholder="Choose language"
/>

{{-- Example 2: Multiple select with SlimSelect + icon --}}
<x-backend.form.select
    name="tags"
    label="Project Tags"
    id="project-tags"
    :options="['php' => 'PHP', 'laravel' => 'Laravel', 'alpinejs' => 'Alpine.js', 'tailwind' => 'Tailwind']"
    multiple
    icon="ri-building-line"
    size="lg"
    placeholder="Select project tags"
/>

{{-- Example 3: With validation error --}}
<x-backend.form.select
    name="city"
    label="Town/City"
    id="slimSelect2"
    :options="['ny' => 'New York', 'ca' => 'California']"
    icon="ri-building-line"
    required
/>




public function create()
{
    $tags = [
        'php' => 'PHP',
        'laravel' => 'Laravel',
        'alpinejs' => 'Alpine.js',
        'tailwind' => 'Tailwind'
    ];

    return view('projects.create', compact('tags'));
}

<x-backend.form.select
    name="project_tags"
    label="Slim Select Value"
    :options="$tags"
    multiple
    placeholder="Select project tags"
/>
Inside the component:

@foreach($options as $val => $text)
    <option value="{{ $val }}">{{ $text }}</option>
@endforeach



public function create()
{
    $tags = Tag::pluck('name', 'id'); // returns [id => name]
    return view('projects.create', compact('tags'));
}
<x-backend.form.select
    name="tag_ids"
    label="Choose Tags"
    :options="$tags"
    multiple
/>
Example 3: If collection is not associative

If you pass a simple collection like Tag::all(), then in the component you need:

@foreach($options as $option)
    <option value="{{ $option->id }}">{{ $option->name }}</option>
@endforeach




