<!-- Example admin modals -->
<div class="modal fade" id="addLabResultModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="{{ route('admin.lab_results.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Upload Lab Result</h5>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="user_id">Patient</label>
            <select name="user_id" class="form-control" required>
              @foreach($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label for="test_name">Test Name</label>
            <input type="text" name="test_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="test_date">Test Date</label>
            <input type="date" name="test_date" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="file">Upload PDF</label>
            <input type="file" name="file" class="form-control" accept="application/pdf" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Upload</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
