<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://consultamisinmuebles.com/images/agencies/long_logo/901575056-8.png" class="logo" style="width: 100%; height:180px !important;" alt="{{ config('app.name') }}" title="{{ config('app.name') }}">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
