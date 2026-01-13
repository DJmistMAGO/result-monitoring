<!DOCTYPE html>
<html>
<head>
    <title>Result Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

    <div class="container">
        <img src="" alt="">
        <h2 class="mb-4 text-center">Election Result Monitoring for Sorsogon 2nd District</h2>


        <button class="btn btn-md bg-success m-5">
            <a href="{{ route('results.index') }}" class="text-white">Go Back</a>
        </button>

        <form action="{{ route('results.upload') }}" method="POST" enctype="multipart/form-data" class="mb-4">
            @csrf
            <div class="input-group">
                <input type="file" name="file" class="form-control" required>
                <button class="btn btn-success" type="submit">Upload</button>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif


    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

</body>
</html>
