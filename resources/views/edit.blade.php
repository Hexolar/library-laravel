<x-layout title="Rediģēt izsniegumu">
    <h1>Rediģēt izsniegumu #{{ $loan->id }}</h1>
    <a href="/loans">Atpakaļ uz sarakstu</a>

    <form method="POST" action="/loans/{{ $loan->id }}">
        @csrf
        @method('PUT')
        <div>
            <label>Grāmata:</label>
            <input type="text" name="title" id="title" list="books" value="{{ old('title', $loan->book->title) }}" autocomplete="off">
            <datalist id="books">
                @foreach ($books as $book)
                    <option value="{{ $book->title }}" data-category="{{ $book->category_id }}"></option>
                @endforeach
            </datalist>
        </div>

        <div>
            <label>Kategorija:</label>
            <select id="category" disabled>
                <option value="">-</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Lasītājs:</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $loan->customer->name) }}">
        </div>

        <div>
            <label>Darbinieks:</label>
            <select name="employee_id">
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected(old('employee_id', $loan->employee_id) == $employee->id)>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Izsniegta:</label>
            <input type="date" name="loaned_at" value="{{ old('loaned_at', $loan->loaned_at->format('Y-m-d')) }}">
        </div>

        <div>
            <label>Atgriezta:</label>
            <input type="date" name="returned_at" value="{{ old('returned_at', $loan->returned_at?->format('Y-m-d')) }}">
        </div>
        @foreach ($errors->all() as $error)
            <p style="color: red;">{{ $error }}</p>
        @endforeach

        <button type="submit">Saglabāt</button>
    </form>
    <script>
        const title = document.getElementById('title');
        const category = document.getElementById('category');

        function updateCategory() {
            const option = [...document.querySelectorAll('#books option')]
                .find(o => o.value === title.value);
            category.value = option ? option.dataset.category : '';
        }

        title.addEventListener('input', updateCategory);
        updateCategory();
    </script>
</x-layout>