@extends('layouts.app')

@section('title', 'Branches')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Branches</h1>
        <p>Branches lists a branch, the city, the manager, and whether it is open.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Branches</a>
        </div>
        <ul><li><strong>Branch</strong> — stored on each Multi Branch Manager record.</li><li><strong>City</strong> — stored on each Multi Branch Manager record.</li><li><strong>Manager</strong> — stored on each Multi Branch Manager record.</li><li><strong>Open</strong> — stored on each Multi Branch Manager record.</li></ul>
    </div>
</section>
@endsection
