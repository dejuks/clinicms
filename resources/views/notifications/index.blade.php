<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>

                    My Notifications

                </h4>

            </div>

            <div class="card-body">

                @foreach($notifications as $notification)

                    <div class="border-bottom p-3">

                        <h6>

                            {{ $notification->title }}

                        </h6>

                        <p>

                            {{ $notification->message }}

                        </p>

                        <small>

                            {{ $notification->created_at->diffForHumans() }}

                        </small>

                    </div>

                @endforeach

            </div>

            <div class="card-footer">

                {{ $notifications->links() }}

            </div>

        </div>

    </div>

</x-layout>
