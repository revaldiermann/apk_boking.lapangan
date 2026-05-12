<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-danger shadow-lg">
        <div class="card-header bg-danger text-white">
          <h4 class="mb-0">Tolak Booking</h4>
        </div>
        <div class="card-body">
          <form method="post" action="<?= site_url('booking/process_reject/' . $booking->id) ?>">
            <div class="mb-3">
              <label for="alasan_ditolak" class="form-label">Alasan Penolakan</label>
              <textarea name="alasan_ditolak" class="form-control" rows="4" required></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
              <a href="<?= site_url('booking/approval') ?>" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-danger">Tolak Booking</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
