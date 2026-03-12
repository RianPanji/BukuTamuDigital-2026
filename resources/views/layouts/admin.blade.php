@php
    $role = auth()->user()?->role;
@endphp

@if($role === 'super_admin')
    @include('layouts.admin.superadmin')
@else
    @include('layouts.admin.petugas')
@endif
