@extends('layout')

@section('content')
<div class="row">
    <h2 style="margin-bottom: 0;">Pilih terapis</h2>
</div>

<div class="grid">
@foreach($list as $u)
    <a class="folder" href="{{ route('admin.folder', $u) }}">
        <div class="folder-icon">📁</div>
        <b style="font-size: 0.98rem; overflow-wrap: anywhere;">{{ $u->name }}</b>
        <span class="tag">{{ $u->treatments_count }} format</span>
    </a>
@endforeach
</div>

@if($list->isEmpty())
<div class="card" style="text-align: center; padding: 24px 16px;">
    Belum ada terapis. <a href="{{ route('admin.accounts') }}" style="color: var(--primary); font-weight: 700;">Buat akunnya dulu</a>.
</div>
@endif
@endsection