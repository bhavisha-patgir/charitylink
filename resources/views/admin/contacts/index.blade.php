@extends('layouts.admin')

@section('page_title', 'Contact Messages')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>Date</th>
                        <th>User</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($messages->count() > 0)
                    @foreach($messages as $message)
                    <tr class="{{ $message->status === 'new' ? 'fw-bold bg-light-info' : '' }}">
                        <td>{{ $message->created_at->format('d M, Y') }}<br><small class="text-muted">{{ $message->created_at->format('H:i') }}</small></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span>{{ $message->full_name }}</span>
                                <small class="text-muted">{{ $message->email }}</small>
                                <span class="badge w-auto bg-secondary bg-opacity-10 text-secondary" style="width: fit-content;">{{ $message->user_type }}</span>
                            </div>
                        </td>
                        <td>{{ $message->subject }}</td>
                        <td>
                            <button type="button" class="btn btn-link p-0 text-decoration-none text-dark text-start" data-bs-toggle="modal" data-bs-target="#msgModal{{ $message->id }}">
                                {{ Str::limit($message->message, 50) }}
                            </button>
                            
                            <!-- Message Modal -->
                            <div class="modal fade" id="msgModal{{ $message->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ $message->subject }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body fw-normal">
                                            <p>{{ $message->message }}</p>
                                            <hr>
                                            <small class="text-muted">From: {{ $message->full_name }} ({{ $message->email }})</small><br>
                                            <small class="text-muted">Phone: {{ $message->phone ?? 'N/A' }}</small>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-primary">
                                                <i class="fas fa-reply me-1"></i> Reply via Email
                                            </a>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($message->status === 'pending')
                                <span class="badge bg-danger">New</span>
                            @else
                                <span class="badge bg-success">Replied</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.contacts.toggle', $message->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if($message->status === 'pending')
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Replied">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Mark as New">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    @endif
                                </form>

                                <form action="{{ route('admin.contacts.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Message">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No messages found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection
