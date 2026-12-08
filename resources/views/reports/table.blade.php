@extends('layouts.app')
@section('title', $title)

@section('content')
<div class="card">
    <p class="muted">PeopleSphere · generated {{ now()->format('M d, Y h:i A') }} by {{ auth()->user()->name }} · {{ count($rows) }} record(s)</p>

    <div class="table-wrap">
        <table>
            <thead><tr>@foreach ($headings as $h) <th>{{ $h }}</th> @endforeach</tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>@foreach ($row as $cell) <td>{{ $cell }}</td> @endforeach</tr>
            @empty
                <tr><td colspan="{{ count($headings) }}" class="muted" style="text-align:center">No data for the selected filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="actions no-print">
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-light">Export CSV</a>
        <a href="{{ route('reports.index') }}">← Back to reports</a>
    </div>
</div>
@endsection