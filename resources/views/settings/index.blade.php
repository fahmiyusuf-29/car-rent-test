@extends(auth()->user()->role === 'pelanggan' ? 'layout.template-pelanggan' : 'layout.template')
@section('title', 'Settings - Rent Car')

@section('content')
    @livewire('SettingsComponent')
@endsection
