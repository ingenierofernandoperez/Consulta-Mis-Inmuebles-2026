<!DOCTYPE html>
<html>
<head>
    <title>Carnet de {{ ucfirst($user->name) }}&nbsp;{{ strtoupper($user->last_name) }}</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom/carnet.css') }}">
    <style>
        body {
  font-family: 'Arial Narrow', Arial, sans-serif;
}
    </style>
</head>
<body class="background-image">
<div class="fullname" style="font-size: 35px;">{{ ucfirst($user->name) }}&nbsp;{{ strtoupper($user->last_name) }}</div>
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
</body>
</html>
