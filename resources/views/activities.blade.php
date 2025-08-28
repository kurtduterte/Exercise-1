<h2>My Activities</h2>
<ul>@foreach ($activities as $activity)
  <li>
        @if ($activity === 'Swimming')
            <b>{{ $activity }}</b>
        @else
            {{ $activity }}
        @endif
    </li>
@endforeach</ul>