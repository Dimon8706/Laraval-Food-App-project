@extends('layout')

@section('content')
<h2>{{ __('site.roles.title') }}</h2>

<div class="card card-wide">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('site.roles.role') }}</th>
                    <th>{{ __('site.roles.permissions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td><strong>{{ $role->name }}</strong></td>
                        <td>
                            @foreach($role->permissions as $permission)
                                <span class="badge">{{ $permission->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<h2>{{ __('site.roles.users_title') }}</h2>

<div class="card card-wide">
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('site.roles.name') }}</th>
                    <th>{{ __('site.roles.email') }}</th>
                    <th>{{ __('site.roles.role') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge">{{ $role->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
