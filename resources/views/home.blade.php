<x-layout title="Bibliotēka">

    <h1>Sveicināti bibliotēkā</h1>

        @foreach ($employees as $employee)
        <div>
            <strong>{{ $employee->name }}</strong>
            <span>Status: {{ $employee->status }}</span>

            <form method="POST" action="/employees/{{ $employee->id }}/login">
                @csrf
                <button type="submit">Log in</button>
            </form>

            <form method="POST" action="/employees/{{ $employee->id }}/status">
                @csrf
                <select name="status" onchange="this.form.submit()">
                    <option value="available" @selected($employee->status === 'available')>Available</option>
                    <option value="unavailable" @selected($employee->status === 'unavailable')>Unavailable</option>
                </select>
            </form>
        </div>
    @endforeach

</x-layout>