<x-layouts.app>
    <main class="min-h-screen p-6">
        <form action="{{ route('sales.update', $tickets->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-4 max-w-lg bg-black p-6 rounded-lg text-white">
                <label>Type</label>
                <select class="bg-white rounded-lg text-black" name="type">
                    <option value="periodic_maintenance" @selected($tickets->type == 'periodic_maintenance')>Periodic maintenance</option>
                    <option value="breakdown" @selected($tickets->type == 'breakdown')>Breakdown</option>
                </select>




                <label>Description</label>
                <textarea class="bg-white rounded-md text-black" name="description">{{ $tickets->description }}</textarea>
                <label>Priority</label>
                <select class="bg-white rounded-md text-black" name="priority">
                    <option value="low" @selected($tickets->priority == 'low')>Low</option>
                    <option value="normal" @selected($tickets->priority == 'normal')>Normal</option>
                    <option value="high" @selected($tickets->priority == 'high')>High</option>
                </select>

                <label>Scheduled at</label>
                <input class="bg-white rounded-md text-black" type="datetime-local" name="scheduled_at"
                    value="{{ $tickets->scheduled_at }}">


                <label>Status</label>
                <select class="bg-white rounded-md text-black" name="status">
                    <option value="new" @selected($tickets->status == 'new')>New</option>
                    <option value="scheduled" @selected($tickets->status == 'scheduled')>Scheduled</option>
                    <option value="completed" @selected($tickets->status == 'completed')>Completed</option>
                </select>
                @if ($errors->any())
                    <ul class="text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <button type="submit">Submit</button>
            </div>
        </form>
    </main>
</x-layouts.app>
