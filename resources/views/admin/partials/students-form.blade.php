<div class="form-card">
        <h3>Add student</h3>
        <form method="post" action="{{ route('admin.students.store') }}">
            @csrf
            <label>Full name<input name="name" value="{{ old('name') }}" required maxlength="120"></label>
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required></label>
            <label>Programme<select name="programme_id" required>
                <option value="">Select programme</option>
                @foreach($programmes as $programme)
                    <option value="{{ $programme->id }}" @selected(old('programme_id') == $programme->id)>{{ $programme->title }}</option>
                @endforeach
            </select></label>
            <label>Initial password (minimum 12 characters)<input name="password" type="password" minlength="12" maxlength="72" autocomplete="new-password" required></label>
            <label>Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required></label>
            <button class="btn btn-maroon" type="submit">Create student account</button>
        </form>
    </div>