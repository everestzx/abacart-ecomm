@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Backup Storage</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Backups</div></li>
            </ul>
        </div>

        @if (Session::has('success'))
            <p class="alert alert-success">{{ Session::get('success') }}</p>
        @endif
        @if (Session::has('error'))
            <p class="alert alert-danger">{{ Session::get('error') }}</p>
        @endif

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap mb-20">
                <div>
                    <h5 style="font-weight:800; margin-bottom:6px;">System Backup Files</h5>
                    <p style="font-size:13px; color:#64748b; margin:0;">Creates a ZIP snapshot of database records and uploaded files.</p>
                </div>
                <form action="{{ route('admin.backups.create') }}" method="POST">
                    @csrf
                    <button type="submit" class="tf-button style-1 w208">Create Backup</button>
                </form>
            </div>

            <div class="wg-table table-all-user">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($backups as $backup)
                                <tr>
                                    <td><strong>{{ $backup['name'] }}</strong></td>
                                    <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                                    <td>{{ $backup['created_at']->format('M d Y h:i A') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('admin.backups.download', $backup['name']) }}" class="btn btn-sm btn-dark">Download</a>
                                            <form action="{{ route('admin.backups.delete', $backup['name']) }}" method="POST" onsubmit="return confirm('Delete this backup file?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center" style="padding:30px; color:#64748b;">No backup files created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
