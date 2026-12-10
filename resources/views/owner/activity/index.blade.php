@extends('layouts.owner')

@section('title', 'Activity History – U.N.O')
@section('page-title', 'Owner Activity History')

@section('content')
@if ($logs->isEmpty())
    <x-empty-state lucide="clock" title="No activity yet" message="Your account actions will appear here." />
@else
    <div class="uno-card overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0 small">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="text-uno-muted">{{ $log->created_at->format('d M Y, H:i') }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $logs->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
