<x-layouts.app>
    <main class="min-h-screen p-6">
        <form action="{{ route('sales.store') }}" method="POST" class="flex flex-col gap-4 max-w-lg">
            @csrf

              <div class="flex flex-col gap-4 max-w-lg bg-black p-6 rounded-lg justify-center text-white">
            <label>type</label>
            <select class="bg-white rounded-md text-black" name="type">
                <option value="periodic_maintenance">Periodic maintenance</option>
                <option value="breakdown">Breakdown</option>
            </select>

            <label>Description </label>
            <textarea class="bg-white rounded-md  text-black" name="description">{{ old('description') }}</textarea>

            <label>Priority </label>
            <select class="bg-white rounded-md  text-black" name="priority">
                <option value="low">Low</option>
                <option value="normal">Normal</option>
                <option value="high">High</option>
            </select>


            <label>Scheduled at </label>
            <input class="bg-white rounded-md  text-black" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}">

            <label>status </label>
            <select class="bg-white rounded-md  text-black" name="status">
                <option value="new">New</option>
                <option value="scheduled">Scheduled</option>
                <option value="completed">Completed</option>
            </select>

            @if ($errors->any())
                <ul class="text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <button  type="submit">Submit</button>
            </div>
        </form>
    </main>
</x-layouts.app>
