<table>
    <thead><tr><th>Product</th><th>Qty</th><th>Total</th>@if ($editable)<th></th>@endif</tr></thead>
    <tbody>
    @foreach ($lines as $line)
        <tr>
            <td>{{ $line->product->name }}</td><td>{{ $line->quantity }}</td><td>{{ App\Support\Money::format($line->total) }}</td>
            @if ($editable)<td><form method="post" action="{{ route('cart.remove', $line->product) }}">@csrf @method('delete')<button class="link" aria-label="Remove {{ $line->product->name }}">Remove</button></form></td>@endif
        </tr>
    @endforeach
    </tbody>
</table>
<p class="total">Total: {{ App\Support\Money::format($lines->sum('total')) }}</p>
