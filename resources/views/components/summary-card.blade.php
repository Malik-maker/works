<!-- resources/views/components/summary-card.blade.php -->
@props(['title','value','icon'])
<div class="col-md-4 mb-3">
  <div class="card h-100">
    <div class="card-body d-flex align-items-center">
      <div class="me-3 fs-2">{!! $icon !!}</div>
      <div>
        <h6 class="card-subtitle text-muted">{{ $title }}</h6>
        <h5 class="card-title">{{ $value }}</h5>
      </div>
    </div>
  </div>
</div>
