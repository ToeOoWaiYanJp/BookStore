<div class="container min-vh-100">
    <div class="row my-3 my-md-5 gap-3 gap-md-0">
        <div class="col-md-5">
            <div class="p-3 border border-2 border-secondary-subtle rounded bg-light">
                <h5>{{ $filter }} Notifications</h5>
                <p class="text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                <ul class="p-0 d-flex flex-column gap-3">
                    <li
                        class="list-unstyled px-1 py-2 rounded rounded-3 {{ $filter === 'All' ? 'bg-primary' : 'bg-dark-subtle' }}">
                        <a href="javascript:void(0)" wire:click.live.prevent="changeFilter('All')"
                            class="d-block ps-2 text-decoration-none {{ $filter === 'All' ? 'text-light' : 'text-secondary' }}">All</a>
                    </li>
                    <li
                        class="list-unstyled px-1 py-2 rounded rounded-3 {{ $filter === 'Unread' ? 'bg-primary' : 'bg-dark-subtle' }}">
                        <a href="javascript:void(0)" wire:click.live.prevent="changeFilter('Unread')"
                            class="d-block ps-2 text-decoration-none {{ $filter === 'Unread' ? 'text-light' : 'text-secondary' }}">Unread</a>
                    </li>
                    <li
                        class="list-unstyled px-1 py-2 rounded rounded-3 {{ $filter === 'Read' ? 'bg-primary' : 'bg-dark-subtle' }}">
                        <a href="javascript:void(0)" wire:click.live.prevent="changeFilter('Read')"
                            class="d-block ps-2 text-decoration-none {{ $filter === 'Read' ? 'text-light' : 'text-secondary' }}">Read</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-7">
            <div class="d-flex flex-column gap-3 position-relative vertical-scroll"
                style="overflow-y: scroll; max-height: 80vh; min-height: 80vh;">
                @if (count($filtered_notifications) > 0)
                    @foreach ($filtered_notifications as $notification)
                        @if ($notification['seen'])
                            <a href="{{ empty($notification->url) ? 'javascript:void(0)' : $notification->url }}"
                                class="shadow-sm p-4 rounded bg-light d-flex align-items-center gap-3 text-decoration-none text-dark">
                                <i class="fa-solid fa-circle-exclamation opacity-75 fs-4"></i>
                                <p class="mb-0">
                                    {{ $notification->message }}
                                </p>
                            </a>
                        @else
                            <a href="{{ empty($notification->url) ? 'javascript:void(0)' : $notification->url }}"
                                class="shadow-sm p-4 rounded bg-light d-flex align-items-center gap-3 border border-danger-subtle text-decoration-none text-dark">
                                <i class="fa-solid fa-circle-exclamation opacity-75 fs-4 text-danger"></i>
                                <p class="mb-0">
                                    {{ $notification->message }}
                                </p>
                            </a>
                        @endif
                    @endforeach
                @else
                    <div class="position-absolute top-50 start-50 text-dark" style="transform: translate(-50%,-50%)">
                        There are currently no new notifications.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
