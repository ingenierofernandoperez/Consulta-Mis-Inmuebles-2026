<!DOCTYPE html>
<html>
<head>
    <title>Carnets de Usuarios</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom/carnet.css') }}">
</head>
<body class="background-image">
@foreach ($users as $user)
    <table style="height:80%;">
        <tr>
            <td>
                <div class="fullname">{{ ucfirst($user->name) }}&nbsp;{{ strtoupper($user->last_name) }}</div>
                <div class="job">{{ strtoupper($user->position->name) }}</div>
                <div class="type">{{ $user->typedocument->prefix }}</div>
                <div class="document">{{ $user->document }}</div>
                <div class="gs">G.S.</div>
                <div class="blood">{{ $user->blood->prefix }}</div>
                @if ($user->photo != NULL)
                    <img src="{{ url('images/users/photos/'.$user->photo) }}" />
                @else
                    <img src="{{ url('images/users/photos/photo_default.jpg') }}" />
                @endif
            </td>
        </tr>
    </table>
@endforeach
</body>
</html>
