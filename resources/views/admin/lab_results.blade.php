{{-- resources/views/admin/lab_results.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Lab Results</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .container {
            margin: 20px;
            max-width: 100%;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        @media (min-width: 1600px) {
            .container { max-width: 100%; }
        }
        h2 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .form-section {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fafafa;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        table th {
            background: #2a5826;
            color: white;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-upload {
            background: #6fa93a;
            color: white;
        }
        .btn-download {
            background: #2a5826;
            color: white;
        }
        .btn-delete {
            background: #cb1f29;
            color: white;
        }
        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Lab Results</h2>

        {{-- Flash Messages will be handled by the script at the end of the body --}}

        {{-- Upload Lab Result --}}
        <div class="form-section">
            <form action="{{ route('admin.lab_results.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label>Test Name</label><br>
                    <input type="text" name="test_name" class="form-control" required>
                </div>
                <div>
                    <label>Test Date</label><br>
                    <input type="date" name="test_date" class="form-control" required>
                </div>
                <div>
                    <label>Upload PDF Result</label><br>
                    <input type="file" name="result_file" class="form-control" accept="application/pdf" required>
                </div>
                <br>
                <button type="submit" class="btn btn-upload">Upload Result</button>
            </form>
        </div>

        {{-- List of Lab Results --}}
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Test Name</th>
                    <th>Test Date</th>
                    <th>File</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lab_results as $result)
                    <tr>
                        <td>{{ $result->id }}</td>
                        <td>{{ $result->test_name }}</td>
                        <td>{{ $result->test_date }}</td>
                        <td>
                            <a href="{{ asset($result->file_path) }}" target="_blank" class="btn btn-download">Download</a>
                        </td>
                        <td>{{ $result->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.lab_results.destroy', $result->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;">No lab results uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
  <!-- Logout Modal (Dashboard style) -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border: none; border-radius: 20px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; padding: 30px; text-align: center; display: block;">
          <div style="margin-bottom: 15px;"><i class="fa-solid fa-right-from-bracket" style="font-size: 3rem; opacity: 0.9;"></i></div>
          <h5 class="modal-title" id="logoutModalLabel" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Confirm Logout</h5>
        </div>
        <div class="modal-body" style="padding: 35px 30px; text-align: center;">
          <p style="font-size: 1.05rem; color: #6b7280; margin: 0; line-height: 1.6;">Are you sure you want to log out?</p>
        </div>
        <div class="modal-footer" style="border: none; padding: 20px 30px 30px; gap: 12px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;"><i class="fa-solid fa-xmark"></i> Cancel</button>
          <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Upload Failed',
                text: '{{ session('error') }}',
            });
        @endif
    });
</script>
</body>
</html>
