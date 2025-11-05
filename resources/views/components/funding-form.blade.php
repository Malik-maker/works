<!-- resources/views/components/funding-form.blade.php -->
<div class="card mb-4">
  <div class="card-header">Fund Account</div>
  <div class="card-body">
    <form action="{{ route('fund.submit') }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="method" class="form-label">Method</label>
        <select id="method" name="method" class="form-select">
          <option value="bank">Bank Transfer</option>
          <option value="card">Credit Card</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="amount" class="form-label">Amount</label>
        <input id="amount" name="amount" type="number" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary w-100">Fund Account</button>
    </form>
  </div>
</div>
