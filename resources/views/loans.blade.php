<x-layout title="Izsniegumi">
    <h1>Izsniegumi</h1>

    <form method="POST" action="/logout">
        @csrf
        <input type="hidden" name="status" value="available">
        <button type="submit">Atpakaļ</button>
    </form>

    <a href="/loans/create">Pievienot izsniegumu</a>

    <form method="GET" action="/loans">
        <select name="category_id">
            <option value="">Visas kategorijas</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>

        <label>No: <input type="date" name="from" value="{{ old('from', request('from')) }}"></label>
        <label>Lidz: <input type="date" name="to" value="{{ old('to', request('to')) }}"></label>

        <select name="returned">
            <option value="">Visas</option>
            <option value="yes" @selected(request('returned') === 'yes')>Atgrieztas</option>
            <option value="no" @selected(request('returned') === 'no')>Neatgrieztas</option>
        </select>

        <button type="submit">Filtrēt</button>
        <a href="/loans">Notīrīt</a>
    </form>
    
    @error('to')
        <p style="color: red;">{{ $message }}</p>
    @enderror

    <table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>ID</th>
            <th>Grāmata</th>
            <th>Kategorija</th>
            <th>Lasītājs</th>
            <th>Darbinieks</th>
            <th>Izsniegta</th>
            <th>Atgriezta</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($loans as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->book->category->name }}</td>   
                <td>{{ $loan->customer->name }}</td>
                <td>{{ $loan->employee->name }}</td>
                <td>{{ $loan->loaned_at->format('d.m.Y') }}</td>
                <td>{{ $loan->returned_at?->format('d.m.Y') ?: '-' }}</td>
                <td>
                    <a href="/loans/{{ $loan->id }}/edit">Rediģēt</a>
                    <form method="POST" action="/loans/{{ $loan->id }}" style="display: inline;" onsubmit="return confirm('Dzēst šo izsniegumu?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Dzēst</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Nav atrasts neviens izsniegums pēc izvēlētajiem filtriem.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</x-layout>