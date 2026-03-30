<!DOCTYPE html>
<html>
<head>
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Edit</h3>

<form method="POST" action="/update/{{ $subject->id }}">
    @csrf

    <input type="text" name="name" value="{{ $subject->name }}" class="form-control mb-2">

    <select name="grade_letter" class="form-control mb-2">
        <option {{ $subject->grade_letter=='A'?'selected':'' }}>A</option>
        <option {{ $subject->grade_letter=='B'?'selected':'' }}>B</option>
        <option {{ $subject->grade_letter=='C'?'selected':'' }}>C</option>
        <option {{ $subject->grade_letter=='D'?'selected':'' }}>D</option>
        <option {{ $subject->grade_letter=='F'?'selected':'' }}>F</option>
    </select>

    <input type="number" name="credit" value="{{ $subject->credit }}" class="form-control mb-2">

    <button class="btn btn-success">Update</button>
</form>

</body>
</html>