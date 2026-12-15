<x-layout title="Sveicināti bibliotēkā">
    <div class="employee-grid">
        @foreach ($employees as $employee)
            <div class="employee-card">
                <img class="avatar" src="{{ asset('images/user.png') }}" alt="">
                <strong class="employee-name">{{ $employee->name }}</strong>

                <form method="POST" action="/employees/{{ $employee->id }}/login">
                    @csrf
                    <button type="submit" class="pill-btn">Log in</button>
                </form>

                <span class="status-label">Status:</span>
                <span class="status-value">{{ $employee->status }}</span>

                <form method="POST" action="/employees/{{ $employee->id }}/status">
                    @csrf
                    <select name="status" class="pill-select" onchange="this.form.submit()">
                        <option value="available" @selected($employee->status === 'available')>Available</option>
                        <option value="unavailable" @selected($employee->status === 'unavailable')>Unavailable</option>
                    </select>
                </form>
            </div>
        @endforeach
    </div>
</x-layout>