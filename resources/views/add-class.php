<section class="add-class-section">
    <h2>Add New Class</h2>
    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="{{ route('class.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Class Title" required>
        <textarea name="description" placeholder="Class Description" required></textarea>
        <input type="text" name="time" placeholder="Time (e.g., 6:00 PM - 7:00 PM)" required>
        <input type="text" name="days" placeholder="Days (e.g., Monday, Wednesday)" required>
        <button type="submit">Add Class</button>
    </form>
</section>
