<ul>
    @foreach($products as $product)
    <li>
        {{ $loop->iteration }}. {{ $product }}
        @if ($loop->first) (First) @endif
        @if ($loop->last) (Last) @endif
        <span>{{ $loop->remaining }} items left</span>
    </li>
     @endforeach       
</ul>