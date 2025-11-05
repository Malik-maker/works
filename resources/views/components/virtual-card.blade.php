<!-- resources/views/components/virtual-card.blade.php -->
<div class="card mb-4">
  <div class="card-header">Your Virtual Card</div>
  <div class="card-body text-center">
    @if($card)
      <div class="border rounded p-3 mb-3 bg-secondary text-white">
        <div class="fs-5">{{ $card->number }}</div>
        <div class="d-flex justify-content-between mt-2">
          <small>Exp: {{ $card->expires }}</small>
          <small>CVV: {{ $card->cvv }}</small>
        </div>
      </div>
    @else
      <p>No card yet.</p>
      <a href="{{ route('card.create') }}" class="btn btn-success">Create Card</a>
    @endif
  </div>
</div>
