@extends('layouts.app')

@section('title', 'Laneboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Laneboard</h1>
        <p>Laneboard is a one-person kanban: backlog, doing, and done, with a limit on doing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Lanes</a>
        </div>
        <ul><li><strong>Card</strong> — stored on each Personal Kanban record.</li><li><strong>Lane</strong> — stored on each Personal Kanban record.</li><li><strong>Within doing limit</strong> — stored on each Personal Kanban record.</li><li><strong>Why pulled</strong> — stored on each Personal Kanban record.</li></ul>
    </div>
</section>
@endsection
