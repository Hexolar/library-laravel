<x-layout title="Rediģēt izsniegumu">
    <div class="toolbar">
        <a href="/loans" class="pill-btn">Atpakaļ uz sarakstu</a>
    </div>

    <form method="POST" action="/loans/{{ $loan->id }}" class="form-card">
        @csrf
        @method('PUT')
        <div class="form-row">
            <label>Grāmata:</label>
            <input type="text" name="title" id="title" list="books" value="{{ old('title', $loan->book->title) }}" autocomplete="off">
            <datalist id="books">
                @foreach ($books as $book)
                    <option value="{{ $book->title }}" data-category="{{ $book->category_id }}"></option>
                @endforeach
            </datalist>
        </div>

        <div class="form-row">
            <label>Kategorija:</label>
            <select id="category" disabled>
                <option value="">-</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <label>Lasītājs:</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $loan->customer->name) }}">
        </div>

        <div class="form-row">
            <label>Darbinieks:</label>
            <select name="employee_id">
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected(old('employee_id', $loan->employee_id) == $employee->id)>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <label>Izsniegta:</label>
            <input type="date" name="loaned_at" value="{{ old('loaned_at', $loan->loaned_at->format('Y-m-d')) }}">
        </div>

        <div class="form-row">
            <label>Atgriezta:</label>
            <input type="date" name="returned_at" value="{{ old('returned_at', $loan->returned_at?->format('Y-m-d')) }}">
        </div>
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        <div class="form-actions">
            <button type="submit" class="pill-btn">Saglabāt</button>
        </div>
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