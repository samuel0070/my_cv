
    @if ($profile->isEmpty())
    <p>No data found.</p>
@else
@foreach($profile as $profiles)
@if ($profiles->menu == 'resume')
{!! $profiles->content !!}
@endif
@endforeach

@endif