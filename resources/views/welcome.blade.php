@extends('layouts.backend.app')

@section('content')
<div class="container">


    <livewire:blog />

    <br><br>
    <hr>
    <div class="row justify-content-between align-items-end">
        <div class="col-md-6">
            <h1>Livewire Counter</h1>
            <livewire:counter />
        </div>

        <div class="col-md-6">
            <h1>User Name</h1>
           <livewire:user />
        </div>

    </div>
</div>
@endsection
