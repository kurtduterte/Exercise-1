<p>Safe output: {{ $info }}</p>
<p>Raw output: {!! $info !!}</p>
@php
     $imgString = '<img src="www.facebook.com" alt="img">';
@endphp

<p>Safe output with img: {{ $imgString }}</p>
<p>Raw output with img: {!! $imgString !!}</p>