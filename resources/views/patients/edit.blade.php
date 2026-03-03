<h2>Edit Pasien</h2>

<form action="{{ route('patients.update', $patient->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $patient->name }}">
    <br><br>
    <input type="email" name="email" value="{{ $patient->email }}">
    <br><br>

    @if($patient->photo)
        <img src="{{ asset($patient->photo) }}" width="150">
        <br><br>
    @endif

    <input type="file" name="photo">
    <br><br>

    <button type="submit">Update</button>
</form>