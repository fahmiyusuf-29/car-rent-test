@extends(auth()->user()->role === 'pelanggan' ? 'layout.template-pelanggan' : 'layout.template')
@section('title', 'My Profile - Rent Car')

@section('content')
    @livewire('ProfileComponent')
@endsection
