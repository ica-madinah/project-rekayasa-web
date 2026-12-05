<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Project</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #e5b900;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 19px;
            color: #222;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .info {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #f2c500;
            color: #222;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .number {
            text-align: center;
        }

        .photo {
            width: 65px;
            height: 50px;
            object-fit: cover;
        }

        .status {
            text-align: center;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN DATA PROJECT</h2>
        <p>ADMIN PANEL UNPAM SI</p>
    </div>

    <div class="info">
        <strong>Total Project:</strong> {{ $projects->count() }} Data
        <br>
        <strong>Tanggal Cetak:</strong> {{ date('d-m-Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="13%">Image</th>
                <th width="17%">Title</th>
                <th width="17%">Teknologi</th>
                <th width="29%">Description</th>
                <th width="12%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($projects as $index => $project)
                <tr>
                    <td class="number">{{ $index + 1 }}</td>

                    <td class="number">
                        @php
                            $imagePath = null;

                            if ($project->image) {
                                $imagePath = str_starts_with($project->image, 'projects/')
                                    ? storage_path('app/public/' . $project->image)
                                    : public_path('img/' . $project->image);
                            }
                        @endphp

                        @if ($imagePath && file_exists($imagePath))
                            <img src="{{ $imagePath }}" class="photo">
                        @else
                            Tidak ada foto
                        @endif
                    </td>

                    <td>{{ $project->title }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td>{{ $project->description }}</td>
                    <td class="status">{{ ucfirst($project->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="number">
                        Belum ada data project.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis melalui Admin Panel UNPAM SI.
    </div>

</body>
</html>