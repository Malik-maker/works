<!-- resources/views/components/transactions-table.blade.php -->
<div class="table-responsive mb-4">
  <table class="table table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>Date</th>
        <th>Description</th>
        <th class="text-end">Amount</th>
        <th class="text-end">Currency</th>
      </tr>
    </thead>
    <tbody>
      @foreach($transactions as $tx)
        <tr>
          <td>{{ $tx->created_at->format('M d, Y') }}</td>
          <td>{{ $tx->description }}</td>
          <td class="text-end">{{ $tx->amount }}</td>
          <td class="text-end">{{ $tx->currency }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
