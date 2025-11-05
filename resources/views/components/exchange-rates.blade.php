<!-- resources/views/components/exchange-rates.blade.php -->
<div class="card mb-4">
  <div class="card-header">Exchange Rates</div>
  <ul class="list-group list-group-flush">
    @foreach($rates as $code => $rate)
      <li class="list-group-item d-flex justify-content-between">
        <span>{{ $code }}</span>
        <span>{{ $rate }}</span>
      </li>
    @endforeach
  </ul>
</div>
