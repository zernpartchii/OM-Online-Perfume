@extends('layouts.admin')

@section('title', 'Feedback')

@php
    $sort = $filters['sort'] ?? 'newest';
    $chips = !empty($filters['q']) ? ['“' . $filters['q'] . '”' => 'q'] : [];
@endphp

@section('content')
    <x-admin.page-header title="Customer feedback" :description="number_format($total) . ' ' . Str::plural('message', $total) . ' received through the contact page.'"
        :breadcrumbs="['Customers' => route('users'), 'Feedback' => null]" />

    <section class="card">
        <form class="toolbar" method="GET" action="{{ route('users') }}" role="search">
            @isset($filters['per_page'])<input type="hidden" name="per_page" value="{{ $filters['per_page'] }}">@endisset
            <x-admin.search-field :value="$filters['q'] ?? ''" placeholder="Name, email, phone or message" label="Search feedback" />
            <label class="sr-only" for="f-sort">Sort by</label>
            <select id="f-sort" name="sort" class="select" data-autosubmit>
                @foreach (['newest' => 'Newest first', 'oldest' => 'Oldest first', 'name' => 'Name A–Z'] as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Search</button>
        </form>

        <x-admin.active-filters :chips="$chips" />

        @if ($messages->isEmpty())
            <x-admin.empty :icon="$chips ? 'bi-search' : 'bi-chat-left-text'" :title="$chips ? 'No messages match' : 'No feedback yet'">
                {{ $chips ? 'Try a different search term.' : 'Messages customers send from the contact page will appear here.' }}
                <x-slot:action>@if ($chips)<a href="{{ route('users') }}" class="btn">Clear search</a>@endif</x-slot:action>
            </x-admin.empty>
        @else
            <div class="table-wrap">
                <table class="table responsive">
                    <thead>
                        <tr>
                            <x-admin.th-sort label="From" asc="name" desc="name" :current="$sort" default="asc" />
                            <th scope="col">Message</th>
                            <th scope="col">Attachment</th>
                            <x-admin.th-sort label="Received" asc="oldest" desc="newest" :current="$sort" />
                            <th scope="col" class="actions"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            @php $image = $message->image ? \App\Models\Item::assetUrl($message->image) : ''; @endphp
                            <tr>
                                <td class="cell-primary">
                                    <div class="cell-main">
                                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                                        <div style="min-width:0">
                                            <span class="cell-title">{{ $message->name }}</span>
                                            <span class="cell-sub">{{ $message->email }}{{ $message->phone ? ' · ' . $message->phone : '' }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Message"><span class="clamp-2">{{ $message->comment }}</span></td>
                                <td data-label="Attachment">
                                    @if ($image)
                                        <img src="{{ $image }}" alt="Attachment from {{ $message->name }}" class="cell-thumb" loading="lazy">
                                    @else
                                        <span class="muted small">None</span>
                                    @endif
                                </td>
                                <td data-label="Received" class="nowrap small" title="{{ $message->created_at }}">{{ $message->created_at?->format('M j, Y') ?? '—' }}</td>
                                <td class="actions">
                                    <div class="actions-inner">
                                        <button type="button" class="btn btn-sm" data-modal-open="#message-modal"
                                            data-name="{{ $message->name }}" data-email="{{ $message->email }}" data-phone="{{ $message->phone }}"
                                            data-date="{{ $message->created_at?->format('F j, Y \a\t g:i A') }}" data-comment="{{ $message->comment }}"
                                            data-image="{{ $image }}" data-delete="{{ route('deleteMessage', $message->id) }}">
                                            <i class="bi bi-eye" aria-hidden="true"></i> View
                                        </button>
                                        <form action="{{ route('deleteMessage', $message->id) }}" method="POST"
                                            data-confirm="The message from {{ $message->name }} will be permanently deleted." data-confirm-title="Delete this message?"
                                            data-confirm-variant="danger" data-confirm-button="Delete message">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-danger-ghost" title="Delete message">
                                                <i class="bi bi-trash3" aria-hidden="true"></i><span class="sr-only">Delete message from {{ $message->name }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <x-admin.pagination :paginator="$messages" noun="message" />
    </section>
@endsection

@push('modals')
    <div class="modal" id="message-modal" role="dialog" aria-modal="true" aria-labelledby="message-modal-title" aria-hidden="true">
        <div class="modal-dialog lg">
            <div class="modal-header">
                <div>
                    <h2 class="modal-title" id="message-modal-title">Message from <span data-field="name"></span></h2>
                    <p class="modal-desc" data-field="date"></p>
                </div>
                <button type="button" class="icon-btn" data-modal-close><i class="bi bi-x-lg" aria-hidden="true"></i><span class="sr-only">Close</span></button>
            </div>
            <div class="modal-body">
                <dl class="dl" style="margin-bottom:14px">
                    <dt>Email</dt><dd><a data-field="email" data-prefix="mailto:" data-text class="card-link" href="#"></a></dd>
                    <dt>Phone</dt><dd data-field="phone"></dd>
                </dl>
                <div class="message-body" data-field="comment"></div>
                <div class="attachment" data-field-wrap hidden>
                    <img data-field="image" alt="Attachment">
                </div>
            </div>
            <div class="modal-footer">
                <form method="POST" data-field="delete" action="#" style="margin-right:auto"
                    data-confirm="This message will be permanently deleted." data-confirm-title="Delete this message?" data-confirm-variant="danger" data-confirm-button="Delete message">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-ghost"><i class="bi bi-trash3" aria-hidden="true"></i> Delete</button>
                </form>
                <button type="button" class="btn" data-modal-close>Close</button>
                <a data-field="email" data-prefix="mailto:" href="#" class="btn btn-primary"><i class="bi bi-reply" aria-hidden="true"></i> Reply by email</a>
            </div>
        </div>
    </div>
@endpush
