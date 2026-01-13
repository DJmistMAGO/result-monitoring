<!DOCTYPE html>
<html>
<head>
    <title>Result Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

    <div class="container">
        <h2 class="mb-4 text-center">Election Result Monitoring for Sorsogon 2nd District</h2>

        <div class="row mb-3">
            <div class="col-md-3">
                <select id="filterMunicipality" class="form-select">
                    <option value="">All Municipalities</option>
                    @foreach($municipalities as $municipality)
                        <option value="{{ $municipality->id }}">{{ $municipality->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select id="filterBarangay" class="form-select">
                    <option value="">All Barangays</option>
                    @foreach($barangays as $barangay)
                        <option value="{{ $barangay->id }}">{{ $barangay->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select id="filterPosition" class="form-select">
                    <option value="">All Positions</option>
                    @foreach($positions as $position)
                        <option value="{{ $position->id }}">{{ $position->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select id="filterCandidate" class="form-select">
                    <option value="">All Candidates</option>
                    @foreach($candidates as $candidate)
                        <option value="{{ $candidate->id }}">{{ $candidate->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <a href="{{ route('results.import') }}">Upload csv</a>

        <!-- DataTable -->
        <table id="resultsTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Municipality</th>
                    <th>Barangay</th>
                    <th>Position</th>
                    <th>Candidate</th>
                    <th>Votes</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // from controller: municipality_id => { barangay_id: name }
        const barangayData = {!! $barangayData->toJson() !!};

        // DataTable with AJAX source (create route that returns JSON)
        const table = $('#resultsTable').DataTable({
            ajax: {
                url: "{{ route('results.fetch') }}", // make sure this route returns JSON array of results
                dataSrc: ''
            },
            columns: [
                { data: 'municipality.name' },
                { data: 'barangay.name' },
                { data: 'position.name' },
                { data: 'candidate.name' },
                { data: 'votes' },
            ]
        });

        // Filter selects
        const $filterMunicipality = $('#filterMunicipality');
        const $filterBarangay = $('#filterBarangay');
        const $filterPosition = $('#filterPosition');
        const $filterCandidate = $('#filterCandidate');

        // When municipality changes, update barangay options
        $filterMunicipality.on('change', function() {
            const mid = $(this).val();

            // reset barangay select
            $filterBarangay.empty().append('<option value="">All Barangays</option>');

            if (mid && barangayData[mid]) {
                const brgyMap = barangayData[mid];
                // brgyMap is an object where key is id and value is name
                Object.entries(brgyMap).forEach(([id, name]) => {
                    $filterBarangay.append(`<option value="${id}">${name}</option>`);
                });
            }

            applyFilters();
        });

        // Other filters
        $filterBarangay.on('change', applyFilters);
        $filterPosition.on('change', applyFilters);
        $filterCandidate.on('change', applyFilters);

        function applyFilters() {
            // Build search values — we'll use DataTables column search.
            // Municipality is column 0, Barangay 1, Position 2, Candidate 3
            const m = $filterMunicipality.val();
            const b = $filterBarangay.val();
            const p = $filterPosition.val();
            const c = $filterCandidate.val();

            // Note: we will search by ID if the AJAX includes the nested objects.
            // Use regex to match exact ID inside the field (DataTables default searches are on rendered text,
            // so if your ajax returns names only this will search names).
            // For simplicity, we search by visible text (names). If you want ID-based filtering, return stringified IDs in a hidden column.

            // Reset all searches
            table.columns().search('');

            // If filter uses names, we need the names — find selected option text
            if (m) {
                const mText = $filterMunicipality.find('option:selected').text();
                table.column(0).search('^' + escapeRegex(mText) + '$', true, false);
            }

            if (b) {
                const bText = $filterBarangay.find('option:selected').text();
                table.column(1).search('^' + escapeRegex(bText) + '$', true, false);
            }

            if (p) {
                const pText = $filterPosition.find('option:selected').text();
                table.column(2).search('^' + escapeRegex(pText) + '$', true, false);
            }

            if (c) {
                const cText = $filterCandidate.find('option:selected').text();
                table.column(3).search('^' + escapeRegex(cText) + '$', true, false);
            }

            table.draw();
        }

        // helper for regex escaping
        function escapeRegex(text) {
            return text.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
        }
    </script>
</body>
</html>
